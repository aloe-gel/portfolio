<?php

use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Project;
use App\Models\Resume;
use App\Models\Screenshot;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Technology;
use App\Models\User;
use App\Services\GitHubRepositories;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->withoutVite();
});

it('renders public pages', function (string $url, string $component) {
    $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page->component($component));
})->with([
    ['/', 'Home'], ['/about', 'About'], ['/projects', 'Projects'], ['/services', 'Services'], ['/contact', 'Contact'],
]);

it('installs the verified case study and its screenshot once', function () {
    Storage::fake('local');
    $this->seed();
    $this->seed();

    $this->assertDatabaseCount('projects', 1);
    $this->assertDatabaseCount('screenshots', 1);
    $screenshot = Screenshot::firstOrFail();
    Storage::disk('local')->assertExists($screenshot->path);
    $this->get('/media/screenshots/'.$screenshot->id)->assertOk();
});

it('redirects guests and denies non-administrators access to content', function () {
    $this->get('/admin')->assertRedirect('/login');
    $this->post('/admin/content/projects')->assertRedirect('/login');
    $this->actingAs(User::factory()->create());
    $this->get('/admin')->assertForbidden();
    $this->get('/admin/content/inquiries')->assertForbidden();
    $this->post('/admin/content/projects')->assertForbidden();
});

it('permits administrator sign-in and keeps registration disabled', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $this->get('/login')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Login'));
    $this->get('/register')->assertNotFound();
    $this->post('/register', [])->assertNotFound();
    $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect('/admin');
    $this->assertAuthenticatedAs($admin);
    $this->get('/admin')->assertOk();
    $this->post('/logout')->assertRedirect('/');
    $this->assertGuest();
});

it('rejects invalid credentials and non-admin accounts at sign-in', function () {
    $user = User::factory()->create();
    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
    $this->post('/login', ['email' => 'missing@example.com', 'password' => 'password'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('validates, creates, edits, publishes, and deletes a project', function () {
    $technology = Technology::create(['name' => 'Vue', 'group' => 'Web']);
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $path = '/admin/content/projects';
    $draft = ['title' => 'Case study', 'slug' => 'case-study', 'category' => 'Web', 'summary' => 'A portfolio application.',
        'featured' => false, 'published' => false, 'technology_ids' => [$technology->id]];

    $this->post($path, ['slug' => '<script>'])->assertSessionHasErrors(['title', 'slug']);
    $this->post($path, $draft)->assertRedirect($path);
    $project = Project::where('slug', 'case-study')->firstOrFail();
    expect($project->technologies->modelKeys())->toBe([$technology->id]);
    $this->get('/projects/case-study')->assertNotFound();
    $this->get($path.'/'.$project->id.'/edit')->assertOk();
    $this->put($path.'/'.$project->id, array_replace($draft, ['published' => true]))->assertRedirect($path);
    $this->get('/projects/case-study')->assertOk();
    $this->delete($path.'/'.$project->id)->assertRedirect($path);
    $this->assertModelMissing($project);
});

it('honors search, category, and technology filters and excludes drafts', function () {
    $vue = Technology::create(['name' => 'Vue', 'group' => 'Web']);
    $match = Project::factory()->create(['title' => 'Aloe web studio']);
    $match->technologies()->attach($vue);
    $draft = Project::factory()->create(['title' => 'Aloe unpublished', 'published' => false]);
    $draft->technologies()->attach($vue);
    Project::factory()->create(['title' => 'Aloe integration', 'category' => 'API']);
    Project::factory()->create(['title' => 'Aloe second web app']);

    $this->get('/projects?q=Aloe&category=Web&technology='.$vue->id)->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('projects.data', 1)->where('projects.data.0.id', $match->id));
});

it('stores and queues a valid inquiry', function () {
    Mail::fake();
    config(['portfolio.inquiry_recipient' => 'owner@example.com']);
    Service::create(['title' => 'Web', 'description' => 'Build a website.', 'published' => true]);

    $this->post('/contact', [
        'name' => 'Client Name', 'email' => 'client@example.com', 'service' => 'Web',
        'budget' => 'Undecided', 'message' => 'I need a new site for my woodworking shop.',
    ])->assertRedirect('/contact')->assertSessionHas('success');

    $this->assertDatabaseHas('inquiries', ['email' => 'client@example.com', 'status' => 'new']);
    Mail::assertQueued(InquiryReceived::class, fn ($mail) => $mail->hasTo('owner@example.com'));
});

it('rejects invalid and honeypot submissions and rate limits retries', function () {
    Service::create(['title' => 'Draft', 'description' => 'Private service.']);
    $payload = ['name' => 'A', 'email' => 'invalid', 'service' => 'Draft', 'budget' => 'unknown', 'message' => 'Short', 'website' => 'robot'];
    $this->postJson('/contact', $payload)->assertUnprocessable()
        ->assertJsonValidationErrors(array_keys($payload));
    $this->postJson('/contact', $payload)->assertUnprocessable();
    $this->postJson('/contact', $payload)->assertUnprocessable();
    $this->postJson('/contact', $payload)->assertTooManyRequests();
    expect(Inquiry::count())->toBe(0);
});

it('stores screenshots privately, optimizes them, and gates access on publication', function () {
    Storage::fake('local');
    $project = Project::factory()->create(['published' => false]);
    $this->actingAs(User::factory()->create(['is_admin' => true]));

    $this->post('/admin/content/screenshots', [
        'project_id' => $project->id, 'alt' => 'Screenshot of the dashboard', 'position' => 0,
        'upload' => UploadedFile::fake()->createWithContent('bad.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>'),
    ])->assertSessionHasErrors('upload');

    $this->post('/admin/content/screenshots', [
        'project_id' => $project->id, 'alt' => 'Screenshot of the dashboard', 'position' => 0,
        'upload' => UploadedFile::fake()->image('screenshot.png', 1800, 900),
    ])->assertRedirect('/admin/content/screenshots');

    $screenshot = Screenshot::firstOrFail();
    Storage::disk('local')->assertExists($screenshot->path);
    $image = imagecreatefromstring(Storage::disk('local')->get($screenshot->path));
    expect(imagesx($image))->toBe(1600);
    $this->get('/media/screenshots/'.$screenshot->id)->assertNotFound();
    $project->update(['published' => true]);
    $this->get('/media/screenshots/'.$screenshot->id)->assertOk()->assertHeader('Content-Type', 'image/webp');
    $this->delete('/admin/content/projects/'.$project->id)->assertRedirect();
    Storage::disk('local')->assertMissing($screenshot->path);
});

it('downloads the latest published PDF and never returns drafts', function () {
    Storage::fake('local');
    $this->get('/resume')->assertNotFound();
    Storage::disk('local')->put('resume.pdf', '%PDF-1.4');
    Resume::create(['title' => 'Aloe Resume', 'path' => 'resume.pdf', 'published' => true]);
    Resume::create(['title' => 'Draft', 'path' => 'draft.pdf', 'published' => false]);
    $this->get('/resume')->assertDownload('aloe-resume.pdf')->assertHeader('X-Robots-Tag', 'noindex');
    $this->assertDatabaseHas('portfolio_metrics', ['event' => 'resume', 'total' => 1]);
});

it('counts public visits once per session per day and increments project views', function () {
    $project = Project::factory()->create();
    $this->get('/')->assertOk();
    $this->get('/about')->assertOk();
    $this->get('/projects/'.$project->slug)->assertOk();
    $this->get('/projects/'.$project->slug)->assertOk();
    $this->get('/projects/'.$project->slug, ['DNT' => '1'])->assertOk();
    $this->assertDatabaseHas('portfolio_metrics', ['event' => 'visitor', 'total' => 1]);
    $this->assertDatabaseHas('portfolio_metrics', ['event' => 'project', 'total' => 2]);
});

it('caches GitHub statistics and drops private responses', function () {
    Http::preventStrayRequests();
    Http::fake([
        'https://api.github.com/repos/aloe-gel/Portfolio' => Http::response([
            'full_name' => 'aloe-gel/Portfolio', 'private' => false, 'visibility' => 'public', 'stargazers_count' => 5, 'forks_count' => 2,
        ]),
        'https://api.github.com/repos/aloe-gel/draft' => Http::response([
            'full_name' => 'aloe-gel/draft', 'private' => true, 'visibility' => 'private', 'description' => 'Confidential',
        ]),
    ]);

    $github = app(GitHubRepositories::class);
    expect($github->statistics('aloe-gel/Portfolio'))->toMatchArray(['stars' => 5, 'forks' => 2]);
    expect($github->statistics('aloe-gel/Portfolio'))->not->toBeNull();
    expect($github->statistics('aloe-gel/draft'))->toBeNull();
    expect($github->statistics('../outside'))->toBeNull();
    Http::assertSentCount(2);
});

it('controls indexing and publishing for the sitemap, robots, and blog', function () {
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
    $this->get('/sitemap.xml')->assertNotFound();
    $this->get('/blog')->assertNotFound();
    $settings = SiteSetting::create(['id' => 1, 'site_name' => 'Portfolio', 'description' => 'Developer portfolio', 'blog_enabled' => true, 'indexable' => true]);
    $post = Post::create(['title' => 'A technical note', 'slug' => 'technical-note', 'excerpt' => 'Technical notes.', 'body' => 'A published note.', 'published' => true]);
    Project::factory()->create(['slug' => 'hidden-project', 'published' => false]);
    $this->get('/sitemap.xml')->assertOk()->assertSee('/blog/'.$post->slug)->assertDontSee('hidden-project');
    $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
    $this->get('/blog/'.$post->slug)->assertOk();
    $settings->update(['blog_enabled' => false]);
    $this->get('/blog/'.$post->slug)->assertNotFound();
});
