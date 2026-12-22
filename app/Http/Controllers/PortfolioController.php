<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\InquiryReceived;
use App\Models\Credential;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Resume;
use App\Models\Screenshot;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Technology;
use App\Services\GitHubRepositories;
use App\Services\PortfolioMetrics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Throwable;

class PortfolioController extends Controller
{
    private function page(string $component, string $title, string $description, array $props = [], array $structured = [])
    {
        app(PortfolioMetrics::class)->count(request(), 'visitor', oncePerDay: true);
        $settings = SiteSetting::find(1);
        $seo = [
            'title' => $title,
            'description' => $description,
            'canonical' => url()->current(),
            'indexable' => (bool) $settings?->indexable,
            'site' => $settings?->site_name ?? 'Aloe Gel Fernandez',
            'image' => asset('portfolio-social.png'),
        ];

        return Inertia::render($component, $props + ['seo' => $seo])
            ->withViewData(['seo' => $seo, 'structured' => $structured]);
    }

    public function home()
    {
        $profile = Profile::find(1);
        $settings = SiteSetting::find(1);
        $featured = Project::where('published', true)->where('featured', true)
            ->latest('id')->limit(3)->with(['technologies', 'screenshots'])->get()->map($this->projectCard(...));

        return $this->page('Home', $profile?->name ?? 'Aloe Gel Fernandez',
            $settings?->description ?? 'Full-Stack Software Developer', [
                'featured' => $featured,
                'technologies' => Technology::orderBy('id')->get(['id', 'name', 'group']),
            ], [
                '@context' => 'https://schema.org',
                '@type' => 'Person',
                'name' => $profile?->name ?? 'Aloe Gel Fernandez',
                'jobTitle' => $profile?->headline ?? 'Full-Stack Software Developer',
                'url' => route('home'),
            ]);
    }

    public function about()
    {
        return $this->page('About', 'About', 'Background, experience, education, and certifications.', [
            'credentials' => Credential::where('published', true)->orderByDesc('starts_on')->latest('id')->get(),
        ]);
    }

    public function projects(Request $request)
    {
        $filters = [
            'q' => $request->string('q')->trim()->limit(100, '')->toString(),
            'category' => $request->string('category')->limit(255, '')->toString(),
            'technology' => $request->string('technology')->limit(20, '')->toString(),
        ];
        $published = Project::query()->where('published', true);
        $results = (clone $published)
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $query->where(function ($fields) use ($filters) {
                    $term = '%'.$filters['q'].'%';
                    $fields->whereLike('title', $term)->orWhereLike('summary', $term);
                });
            })
            ->when($filters['category'] !== '', fn ($query) => $query->where('category', $filters['category']))
            ->when($filters['technology'] !== '', fn ($query) => $query->whereHas('technologies',
                fn ($technologies) => $technologies->whereKey(ctype_digit($filters['technology']) ? $filters['technology'] : 0)))
            ->with(['technologies', 'screenshots'])->latest('id')->paginate(9)->withQueryString()->through($this->projectCard(...));

        return $this->page('Projects', 'Projects', 'Explore projects by technology, category, or keyword.', [
            'projects' => $results,
            'filters' => $filters,
            'categories' => $published->orderBy('category')->distinct()->pluck('category'),
            'technologies' => Technology::orderBy('name')->get(['id', 'name', 'group']),
        ]);
    }

    public function project(Request $request, string $slug, PortfolioMetrics $metrics, GitHubRepositories $github)
    {
        $project = Project::where('slug', $slug)->where('published', true)
            ->with(['technologies', 'screenshots'])->firstOrFail();
        $metrics->count($request, 'project');

        return $this->page('Project', $project->title, $project->summary, [
            'project' => $this->projectCard($project) + $project->only(['problem', 'solution', 'responsibilities', 'results', 'live_url']),
            'screenshots' => $project->screenshots->map($this->screenshotData(...)),
            'hasRepository' => filled($project->github_repo),
            'repository' => Inertia::defer(fn () => $github->statistics($project->github_repo)),
        ], [
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            'name' => $project->title,
            'description' => $project->summary,
            'url' => route('projects.show', $project->slug),
        ]);
    }

    public function services()
    {
        return $this->page('Services', 'Services', 'Freelance software development and integration services.', [
            'services' => $this->publishedServices(),
        ]);
    }

    public function contact(Request $request)
    {
        return $this->page('Contact', 'Contact', 'Get in touch about a software development project.', [
            'services' => $this->publishedServices(),
            'budgets' => config('portfolio.budgets'),
            'selectedService' => $request->string('service')->limit(255, '')->toString(),
        ]);
    }

    public function send(ContactRequest $request)
    {
        $inquiry = Inquiry::create($request->safe()->except('website'));
        if ($recipient = config('portfolio.inquiry_recipient')) {
            try {
                Mail::to($recipient)->queue(new InquiryReceived($inquiry));
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return to_route('contact')->with('success', 'Your inquiry was sent. Thank you for getting in touch.');
    }

    public function blog()
    {
        abort_unless(SiteSetting::find(1)?->blog_enabled, 404);

        return $this->page('Blog', 'Writing', 'Technical notes on software development.', [
            'posts' => Post::where('published', true)->latest('id')->paginate(9, ['id', 'title', 'slug', 'excerpt']),
        ]);
    }

    public function post(string $slug)
    {
        abort_unless(SiteSetting::find(1)?->blog_enabled, 404);
        $post = Post::where('slug', $slug)->where('published', true)->firstOrFail();

        return $this->page('Post', $post->title, $post->excerpt, ['post' => $post], [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->excerpt,
            'dateModified' => $post->updated_at->toAtomString(),
            'url' => route('blog.show', $post->slug),
        ]);
    }

    public function screenshot(Screenshot $screenshot)
    {
        abort_unless($screenshot->project()->where('published', true)->exists(), 404);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($screenshot->path), 404);

        return $disk->response($screenshot->path, 'project-screenshot.webp', [
            'Content-Type' => 'image/webp', 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-cache',
        ]);
    }

    public function resume(Request $request, PortfolioMetrics $metrics)
    {
        $resume = Resume::where('published', true)->latest('id')->firstOrFail();
        $disk = Storage::disk('local');
        abort_unless($disk->exists($resume->path), 404);
        $metrics->count($request, 'resume');
        $indexable = $resume->discoverable && SiteSetting::find(1)?->indexable;

        return $disk->download($resume->path, (Str::slug($resume->title) ?: 'resume').'.pdf', [
            'Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff',
            'X-Robots-Tag' => $indexable ? 'index' : 'noindex', 'Cache-Control' => 'private, no-store',
        ]);
    }

    private function publishedServices()
    {
        return Service::where('published', true)->orderBy('position')->orderBy('id')->get();
    }

    private function projectCard(Project $project): array
    {
        $cover = $project->screenshots->first();

        return $project->only(['id', 'title', 'slug', 'category', 'summary']) + [
            'technologies' => $project->technologies->map->only(['id', 'name', 'group']),
            'cover' => $cover ? $this->screenshotData($cover) : null,
        ];
    }

    private function screenshotData(Screenshot $screenshot): array
    {
        return ['id' => $screenshot->id, 'alt' => $screenshot->alt, 'url' => route('media.screenshot', $screenshot)];
    }
}
