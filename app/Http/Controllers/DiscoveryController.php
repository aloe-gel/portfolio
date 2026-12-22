<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;

class DiscoveryController extends Controller
{
    public function robots()
    {
        $settings = SiteSetting::find(1);
        $contents = $settings?->indexable
            ? "User-agent: *\nDisallow: /admin\nDisallow: /login\nSitemap: ".route('sitemap')."\n"
            : "User-agent: *\nDisallow: /\n";

        return response($contents, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap()
    {
        $settings = SiteSetting::find(1);
        abort_unless($settings?->indexable, 404);
        $pages = collect(['home', 'about', 'projects.index', 'services', 'contact'])->map(fn ($name) => route($name));
        $xml = new \XMLWriter;
        $xml->openMemory();
        $xml->startDocument('1.0', 'UTF-8');
        $xml->startElementNs(null, 'urlset', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $add = function (string $url, ?string $modified = null) use ($xml) {
            $xml->startElement('url');
            $xml->writeElement('loc', $url);
            if ($modified) {
                $xml->writeElement('lastmod', $modified);
            }
            $xml->endElement();
        };
        $pages->each(fn ($url) => $add($url));
        foreach (Project::where('published', true)->cursor() as $project) {
            $add(route('projects.show', $project->slug), $project->updated_at->toAtomString());
        }
        if ($settings->blog_enabled) {
            $add(route('blog.index'));
            foreach (Post::where('published', true)->cursor() as $post) {
                $add(route('blog.show', $post->slug), $post->updated_at->toAtomString());
            }
        }
        $xml->endElement();

        return response($xml->outputMemory(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
