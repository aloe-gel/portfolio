<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GitHubRepositories
{
    public function statistics(?string $repository): ?array
    {
        if (! $repository || ! preg_match('~\A[a-z0-9][a-z0-9-]{0,38}/[a-z0-9_.-]+\z~i', $repository)) {
            return null;
        }

        $key = 'portfolio.github.'.strtolower($repository);
        $cached = Cache::remember($key, now()->addMinutes(10), function () use ($repository) {
            $client = Http::accept('application/vnd.github+json')
                ->withHeaders(['X-GitHub-Api-Version' => '2022-11-28', 'User-Agent' => 'Aloe-Portfolio'])
                ->withoutRedirecting()->connectTimeout(2)->timeout(3);
            if ($token = config('portfolio.github_token')) {
                $client = $client->withToken($token);
            }

            try {
                $response = $client->get('https://api.github.com/repos/'.$repository);
            } catch (ConnectionException) {
                return [];
            }

            if (! $response->ok() || $response->json('private') !== false || $response->json('visibility') !== 'public'
                || strcasecmp((string) $response->json('full_name'), $repository) !== 0) {
                return [];
            }

            return [
                'url' => 'https://github.com/'.$repository,
                'name' => $repository,
                'stars' => (int) $response->json('stargazers_count'),
                'forks' => (int) $response->json('forks_count'),
                'language' => $response->json('language'),
            ];
        });

        return $cached ?: null;
    }
}
