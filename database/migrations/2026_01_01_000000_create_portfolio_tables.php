<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->boolean('is_admin')->default(false));
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('headline');
            $table->text('intro');
            $table->text('bio');
            $table->string('availability');
            $table->boolean('available')->default(false);
            $table->timestamps();
        });
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name');
            $table->string('description');
            $table->boolean('blog_enabled')->default(false);
            $table->boolean('indexable')->default(false);
            $table->timestamps();
        });
        Schema::create('technologies', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('group');
            $table->timestamps();
        });
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->index();
            $table->string('summary', 320);
            foreach (['problem', 'solution', 'responsibilities', 'results'] as $field) {
                $table->text($field)->nullable();
            }
            $table->string('live_url', 2048)->nullable();
            $table->string('github_repo')->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('published')->default(false)->index();
            $table->timestamps();
        });
        Schema::create('project_technology', function (Blueprint $table) {
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('technology_id')->constrained()->cascadeOnDelete();
            $table->primary(['project_id', 'technology_id']);
        });
        Schema::create('screenshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->restrictOnDelete();
            $table->string('alt');
            $table->unsignedSmallInteger('position')->default(0);
            $table->string('path');
            $table->timestamps();
        });
        Schema::create('credentials', function (Blueprint $table) {
            $table->id();
            $table->string('kind');
            $table->string('title');
            $table->string('organization');
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->text('description')->nullable();
            $table->string('url', 2048)->nullable();
            $table->boolean('published')->default(false);
            $table->timestamps();
        });
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->text('description');
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('published')->default(false);
            $table->timestamps();
        });
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('service');
            $table->string('budget');
            $table->text('message');
            $table->string('status')->default('new');
            $table->timestamps();
        });
        Schema::create('resumes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('path');
            $table->boolean('published')->default(false);
            $table->boolean('discoverable')->default(false);
            $table->timestamps();
        });
        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('url', 2048);
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('published')->default(false);
            $table->timestamps();
        });
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('excerpt', 320);
            $table->longText('body');
            $table->boolean('published')->default(false)->index();
            $table->timestamps();
        });
        Schema::create('portfolio_metrics', function (Blueprint $table) {
            $table->date('day');
            $table->string('event', 40);
            $table->unsignedBigInteger('total');
            $table->primary(['day', 'event']);
        });
    }

    public function down(): void
    {
        foreach (['portfolio_metrics', 'posts', 'social_links', 'resumes', 'inquiries', 'services', 'credentials', 'screenshots', 'project_technology', 'projects', 'technologies', 'site_settings', 'profiles'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
