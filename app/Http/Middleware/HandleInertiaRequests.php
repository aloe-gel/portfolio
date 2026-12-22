<?php

namespace App\Http\Middleware;

use App\Models\Profile;
use App\Models\Resume;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Support\ContentResources;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Inertia\Middleware;
use Symfony\Component\HttpFoundation\Response;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function handle(Request $request, \Closure $next): Response
    {
        Vite::useCspNonce();
        $response = parent::handle($request, $next);
        $private = $request->routeIs('admin.*', 'login', 'logout');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        if ($private) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
            $response->headers->set('Cache-Control', 'private, no-store');
        }

        return $response;
    }

    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'profile' => fn () => Profile::find(1)?->only(['name', 'headline', 'intro', 'bio', 'availability', 'available']),
            'site' => fn () => SiteSetting::find(1)?->only(['site_name', 'blog_enabled']),
            'socials' => fn () => SocialLink::where('published', true)->orderBy('position')->orderBy('id')->get(['id', 'label', 'url']),
            'resumeAvailable' => fn () => Resume::where('published', true)->exists(),
            'flash' => fn () => ['success' => $request->session()->get('success')],
            'adminResources' => fn () => $request->routeIs('admin.*') ? collect(ContentResources::all())
                ->map(fn ($entry, $key) => ['key' => $key, 'label' => $entry[0]])->values() : [],
        ]);
    }
}
