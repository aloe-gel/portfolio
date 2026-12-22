<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Profile::firstOrCreate(['id' => 1], [
            'name' => 'Aloe Gel Fernandez',
            'headline' => 'Full-Stack Software Developer',
            'intro' => 'I build software for the web, Windows, and Android, with a focus on business workflows, integrations, and automation.',
            'bio' => 'I develop applications across the web, Windows desktop, and Android. My toolkit includes Laravel and Vue for web applications, C# and .NET for desktop software, and Kotlin for Android. I also work with databases, real-time integrations, and document workflows that use OCR and AI vision.',
            'availability' => 'Freelance inquiries welcome',
            'available' => false,
        ]);
        SiteSetting::firstOrCreate(['id' => 1], [
            'site_name' => 'Aloe Gel Fernandez',
            'description' => 'Full-stack software developer working across web, Windows, Android, and automation.',
        ]);

        $groups = [
            'Web' => ['Laravel', 'Vue.js', 'Inertia.js', 'PHP', 'TypeScript', 'Tailwind CSS'],
            'Desktop & mobile' => ['C#', '.NET', 'WPF', 'WinForms', 'Kotlin', 'Android'],
            'Data & integrations' => ['MySQL', 'SQLite', 'REST APIs', 'SignalR'],
            'AI & automation' => ['AI vision', 'OCR', 'Document extraction'],
        ];
        foreach ($groups as $group => $names) {
            foreach ($names as $name) {
                Technology::firstOrCreate(['name' => $name], ['group' => $group]);
            }
        }

        $this->seedProject();

        $services = [
            'Full-stack web development' => 'Web applications, dashboards, and internal tools built with Laravel, Vue, and relational databases.',
            'Windows desktop software' => 'C# and .NET desktop applications for business workflows, with WPF or WinForms.',
            'Android development' => 'Kotlin Android applications with API integration and local data storage.',
            'APIs and integrations' => 'REST APIs, real-time updates with SignalR, and connections to third-party systems.',
            'Document automation' => 'OCR, AI vision, and structured extraction for workflows that depend on documents.',
        ];
        foreach ($services as $title => $description) {
            Service::firstOrCreate(['title' => $title], [
                'description' => $description,
                'position' => array_search($title, array_keys($services), true),
                'published' => true,
            ]);
        }

        SocialLink::firstOrCreate(['label' => 'GitHub'], ['url' => 'https://github.com/aloe-gel', 'published' => true]);
    }

    private function seedProject(): void
    {
        $path = 'portfolio/screenshots/'.Str::uuid().'.webp';
        $disk = Storage::disk('local');

        try {
            DB::transaction(function () use ($path, $disk) {
                $project = Project::firstOrCreate(['slug' => 'developer-portfolio'], [
                    'title' => 'Developer Portfolio',
                    'category' => 'Web application',
                    'summary' => 'A full-stack portfolio with a private content studio, project discovery, and a freelance inquiry workflow.',
                    'problem' => 'Portfolio content and project inquiries need to be manageable without editing and redeploying the site.',
                    'solution' => 'A Laravel application with an Inertia and Vue frontend, an editorial dashboard, and a validated contact form.',
                    'responsibilities' => 'The implementation covers application architecture, interface design, content management, and automated verification.',
                    'featured' => true,
                    'published' => true,
                    'github_repo' => 'aloe-gel/Portfolio',
                ]);
                if (! $project->wasRecentlyCreated) {
                    return;
                }

                $project->technologies()->sync(Technology::whereIn('name', ['Laravel', 'Vue.js', 'Inertia.js', 'TypeScript', 'MySQL'])->pluck('id'));
                $image = file_get_contents(database_path('seeders/media/portfolio-home.webp'));
                if (! $image || ! $disk->put($path, $image)) {
                    throw new RuntimeException('Unable to install the portfolio example screenshot.');
                }
                $project->screenshots()->create(['path' => $path, 'alt' => 'The desktop homepage of Aloe Gel Fernandez’s portfolio', 'position' => 0]);
            });
        } catch (Throwable $exception) {
            $disk->delete($path);
            throw $exception;
        }
    }
}
