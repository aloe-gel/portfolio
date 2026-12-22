<?php

namespace App\Support;

use App\Models\Credential;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Resume;
use App\Models\Screenshot;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\Technology;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ContentResources
{
    public static function all(): array
    {
        return [
            'profile' => ['Profile', Profile::class, 'name', [
                'name' => ['Name'], 'headline' => ['Role'], 'intro' => ['Introduction', 'textarea', 'required|string|max:480'],
                'bio' => ['Biography', 'textarea'], 'availability' => ['Availability message'], 'available' => ['Available now', 'checkbox'],
            ], true],
            'projects' => ['Projects', Project::class, 'title', [
                'title' => ['Title'], 'slug' => ['URL slug', 'text', 'required|alpha_dash:ascii|max:120'],
                'category' => ['Category'], 'summary' => ['Summary', 'textarea', 'required|string|max:320'],
                'problem' => ['Business problem', 'textarea', 'nullable|string|max:10000'],
                'solution' => ['Solution', 'textarea', 'nullable|string|max:10000'],
                'responsibilities' => ['Responsibilities', 'textarea', 'nullable|string|max:10000'],
                'results' => ['Results', 'textarea', 'nullable|string|max:10000'],
                'live_url' => ['Live URL', 'url', 'nullable|url:http,https|max:2048'],
                'github_repo' => ['Approved public GitHub repository (owner/name)', 'text', ['nullable', 'max:200', 'regex:/\A[a-z0-9](?:[a-z0-9-]{0,38})\/[a-z0-9_.-]+\z/i']],
                'technology_ids' => ['Technologies', 'technologies', 'nullable|array|max:50'],
                'featured' => ['Featured on homepage', 'checkbox'], 'published' => ['Published', 'checkbox'],
            ]],
            'screenshots' => ['Project screenshots', Screenshot::class, 'alt', [
                'project_id' => ['Project', 'projects', 'required|integer|exists:projects,id'],
                'alt' => ['Image description'], 'position' => ['Display order', 'number'],
                'upload' => ['Image (JPEG, PNG, WebP)', 'file'],
            ]],
            'technologies' => ['Technologies', Technology::class, 'name', ['name' => ['Name'], 'group' => ['Group']]],
            'credentials' => ['Career & education', Credential::class, 'title', [
                'kind' => ['Type', 'select', 'required', ['Experience', 'Education', 'Certification']],
                'title' => ['Title'], 'organization' => ['Organization'],
                'starts_on' => ['Start or issue date', 'date', 'nullable|date_format:Y-m-d'],
                'ends_on' => ['End or expiry date', 'date', 'nullable|date_format:Y-m-d|after_or_equal:starts_on'],
                'description' => ['Description', 'textarea', 'nullable|string|max:10000'],
                'url' => ['Reference URL', 'url', 'nullable|url:http,https|max:2048'],
                'published' => ['Published', 'checkbox'],
            ]],
            'services' => ['Services', Service::class, 'title', [
                'title' => ['Title'], 'description' => ['Description', 'textarea'], 'position' => ['Display order', 'number'],
                'published' => ['Published', 'checkbox'],
            ]],
            'inquiries' => ['Inquiries', Inquiry::class, 'name', [
                'name' => ['Name'], 'email' => ['Email', 'email', 'required|email|max:254'],
                'service' => ['Service'], 'budget' => ['Budget'],
                'message' => ['Message', 'textarea', 'required|string|max:5000'],
                'status' => ['Status', 'select', 'required', ['new', 'replied', 'closed', 'spam']],
            ]],
            'resumes' => ['Resume files', Resume::class, 'title', [
                'title' => ['Title'], 'upload' => ['Resume (PDF)', 'file'], 'published' => ['Published', 'checkbox'],
                'discoverable' => ['Allow search engine indexing of PDF', 'checkbox'],
            ]],
            'social-links' => ['Social links', SocialLink::class, 'label', [
                'label' => ['Label'], 'url' => ['URL', 'url', 'required|url:http,https|max:2048'],
                'position' => ['Display order', 'number'], 'published' => ['Published', 'checkbox'],
            ]],
            'posts' => ['Blog posts', Post::class, 'title', [
                'title' => ['Title'], 'slug' => ['URL slug', 'text', 'required|alpha_dash:ascii|max:120'],
                'excerpt' => ['Excerpt', 'textarea', 'required|string|max:320'], 'body' => ['Article body', 'textarea', 'required|string|max:60000'],
                'published' => ['Published', 'checkbox'],
            ]],
            'settings' => ['Site settings', SiteSetting::class, 'site_name', [
                'site_name' => ['Site name'], 'description' => ['Default search description', 'textarea', 'required|string|max:255'],
                'blog_enabled' => ['Show public blog', 'checkbox'], 'indexable' => ['Allow search engine indexing', 'checkbox'],
            ], true],
        ];
    }

    public static function get(string $resource): array
    {
        return self::all()[$resource] ?? abort(404);
    }

    public static function fields(string $resource): array
    {
        $fields = [];
        foreach (self::get($resource)[3] as $name => $definition) {
            $fields[] = [
                'name' => $name,
                'label' => $definition[0],
                'type' => $definition[1] ?? 'text',
                'options' => $definition[3] ?? [],
            ];
        }

        return $fields;
    }

    public static function rules(string $resource, ?Model $record): array
    {
        [, $model, , $fields] = self::get($resource);
        $rules = [];
        foreach ($fields as $name => $field) {
            $type = $field[1] ?? 'text';
            $rule = $field[2] ?? match ($type) {
                'checkbox' => 'required|boolean',
                'textarea' => 'required|string|max:10000',
                'number' => 'required|integer|min:0|max:65535',
                'file' => $resource === 'screenshots'
                    ? 'file|mimes:jpg,jpeg,png,webp|extensions:jpg,jpeg,png,webp|max:6144|dimensions:max_width=5000,max_height=5000'
                    : 'file|mimes:pdf|extensions:pdf|max:10240',
                default => 'required|string|max:255',
            };
            $rules[$name] = is_array($rule) ? $rule : explode('|', $rule);
            if ($type === 'file') {
                $rules[$name][] = $record?->exists ? 'nullable' : 'required';
            }
            if ($type === 'select') {
                $rules[$name][] = Rule::in($field[3]);
            }
            if ($name === 'slug' || ($name === 'title' && $resource === 'services') ||
                ($name === 'name' && $resource === 'technologies')) {
                $unique = Rule::unique((new $model)->getTable(), $name);
                $rules[$name][] = $record?->exists ? $unique->ignore($record) : $unique;
            }
        }

        if ($resource === 'projects') {
            $rules['technology_ids.*'] = ['integer', 'distinct', 'exists:technologies,id'];
        }

        return $rules;
    }
}
