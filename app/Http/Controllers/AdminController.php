<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveContentRequest;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\Screenshot;
use App\Models\Technology;
use App\Services\PortfolioMedia;
use App\Support\ContentResources;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Throwable;

class AdminController extends Controller
{
    public function dashboard()
    {
        $counts = DB::table('portfolio_metrics')->selectRaw('event, SUM(total) as total')
            ->where('day', '>=', today()->subDays(29)->toDateString())->groupBy('event')->pluck('total', 'event');

        return Inertia::render('admin/Dashboard', [
            'stats' => [
                'Visitors' => (int) ($counts['visitor'] ?? 0),
                'Project views' => (int) ($counts['project'] ?? 0),
                'Resume downloads' => (int) ($counts['resume'] ?? 0),
                'Client inquiries' => Inquiry::where('created_at', '>=', today()->subDays(29))->count(),
            ],
        ]);
    }

    public function index(Request $request, string $resource)
    {
        [$label, $model, $display, , $singleton] = array_pad(ContentResources::get($resource), 5, false);
        if ($singleton) {
            return $this->editor($resource, $model::find(1));
        }

        $search = $request->string('q')->trim()->limit(100, '')->toString();
        $rows = $model::query()->when($search !== '', fn ($query) => $query->whereLike($display, '%'.$search.'%'))
            ->latest('id')->paginate(15, ['id', $display, 'updated_at'])->withQueryString();

        return Inertia::render('admin/Index', compact('label', 'resource', 'display', 'search', 'rows'));
    }

    public function create(string $resource)
    {
        abort_if(ContentResources::get($resource)[4] ?? false, 404);

        return $this->editor($resource);
    }

    public function edit(string $resource, int $record)
    {
        [, $model, , , $singleton] = array_pad(ContentResources::get($resource), 5, false);
        abort_if($singleton, 404);

        return $this->editor($resource, $model::findOrFail($record));
    }

    private function editor(string $resource, $record = null)
    {
        [$label, , , , $singleton] = array_pad(ContentResources::get($resource), 5, false);
        $data = $record?->toArray() ?? [];
        if ($record instanceof Project) {
            $data['technology_ids'] = $record->technologies()->pluck('technologies.id');
        }

        return Inertia::render('admin/Edit', [
            'resource' => $resource,
            'label' => $label,
            'singleton' => $singleton,
            'record' => $data,
            'fields' => ContentResources::fields($resource),
            'technologies' => $resource === 'projects' ? Technology::orderBy('name')->get(['id', 'name as label']) : [],
            'projects' => $resource === 'screenshots' ? Project::orderBy('title')->get(['id', 'title as label']) : [],
            'filePreview' => $record?->path ? route('admin.content.file', [$resource, $record]) : null,
        ]);
    }

    public function file(string $resource, int $record)
    {
        abort_unless(in_array($resource, ['screenshots', 'resumes'], true), 404);
        [, $model] = ContentResources::get($resource);
        $item = $model::findOrFail($record);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($item->path), 404);
        $headers = ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff'];

        return $resource === 'resumes'
            ? $disk->download($item->path, 'resume.pdf', $headers + ['Content-Type' => 'application/pdf'])
            : $disk->response($item->path, 'project-screenshot.webp', $headers + ['Content-Type' => 'image/webp']);
    }

    public function save(SaveContentRequest $request, PortfolioMedia $media, string $resource, ?int $record = null)
    {
        [, $model, , , $singleton] = array_pad(ContentResources::get($resource), 5, false);
        $values = $request->validated();
        $upload = $request->file('upload');
        $path = $upload ? $media->store($upload, $resource) : null;
        try {
            $oldPath = DB::transaction(function () use ($model, $record, $singleton, $values, $path) {
                $item = match (true) {
                    $singleton => $model::firstOrCreate(['id' => 1], Arr::except($values, ['upload', 'technology_ids'])),
                    $record !== null => $model::lockForUpdate()->findOrFail($record),
                    default => new $model,
                };

                $oldPath = $item->path;
                $item->fill(Arr::except($values, ['upload', 'technology_ids']));
                if ($path) {
                    $item->path = $path;
                }
                $item->save();

                if ($item instanceof Project) {
                    $item->technologies()->sync($values['technology_ids'] ?? []);
                }

                return $oldPath;
            }, 3);
        } catch (Throwable $exception) {
            $media->delete($path);
            throw $exception;
        }

        if ($path) {
            $media->delete($oldPath);
        }

        return to_route('admin.content.index', $resource)->with('success', 'Changes saved.');
    }

    public function destroy(PortfolioMedia $media, string $resource, int $record)
    {
        [, $model, , , $singleton] = array_pad(ContentResources::get($resource), 5, false);
        abort_if($singleton, 404);
        $paths = DB::transaction(function () use ($model, $record) {
            $item = $model::lockForUpdate()->findOrFail($record);
            $paths = $item->path ? [$item->path] : [];
            if ($item instanceof Project) {
                $screenshots = Screenshot::where('project_id', $item->id)->lockForUpdate()->get();
                $paths = $screenshots->pluck('path')->all();
                Screenshot::whereIn('id', $screenshots->modelKeys())->delete();
            }
            $item->delete();

            return $paths;
        }, 3);

        foreach ($paths as $path) {
            $media->delete($path);
        }

        return to_route('admin.content.index', $resource)->with('success', 'Record deleted.');
    }
}
