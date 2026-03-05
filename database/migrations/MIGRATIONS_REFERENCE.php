<?php
// =============================================================================
// DATABASE MIGRATIONS — Piphan Rose Educational Center CMS
// =============================================================================
// Run: php artisan migrate
// Each migration class is defined below. In a real project these would be
// separate files in database/migrations/ — listed here for reference.
// =============================================================================

// ─── MIGRATION 1: pages ──────────────────────────────────────────────────────
// File: 2024_01_01_000001_create_pages_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
Schema::create('pages', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->string('meta_title')->nullable();
    $table->text('meta_description')->nullable();
    $table->boolean('published')->default(false);
    $table->integer('position')->unsigned()->default(0);
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('page_translations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('page_id')->constrained()->cascadeOnDelete();
    $table->string('locale')->index();
    $table->string('title');
    $table->text('description')->nullable();
    $table->boolean('active')->default(false);
    $table->timestamps();
    $table->unique(['page_id', 'locale']);
});

Schema::create('page_slugs', function (Blueprint $table) {
    $table->id();
    $table->string('slug');
    $table->boolean('active')->default(false);
    $table->foreignId('page_id')->constrained()->cascadeOnDelete();
    $table->string('locale')->nullable();
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('page_revisions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('page_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->nullable()->constrained('twill_users')->nullOnDelete();
    $table->json('payload');
    $table->timestamps();
});
*/

// ─── MIGRATION 2: news ───────────────────────────────────────────────────────
/*
Schema::create('news', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->string('category')->default('news'); // news | announcement | achievement
    $table->string('excerpt', 400)->nullable();
    $table->text('content')->nullable();
    $table->date('published_at')->nullable();
    $table->boolean('featured')->default(false);
    $table->boolean('published')->default(false);
    $table->integer('position')->unsigned()->default(0);
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('news_translations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('news_id')->constrained()->cascadeOnDelete();
    $table->string('locale');
    $table->string('title');
    $table->string('excerpt', 400)->nullable();
    $table->text('content')->nullable();
    $table->boolean('active')->default(false);
    $table->timestamps();
    $table->unique(['news_id', 'locale']);
});

Schema::create('news_slugs', function (Blueprint $table) {
    $table->id();
    $table->string('slug');
    $table->boolean('active')->default(false);
    $table->foreignId('news_id')->constrained()->cascadeOnDelete();
    $table->string('locale')->nullable();
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('news_revisions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('news_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->nullable()->constrained('twill_users')->nullOnDelete();
    $table->json('payload');
    $table->timestamps();
});
*/

// ─── MIGRATION 3: events ─────────────────────────────────────────────────────
/*
Schema::create('events', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->string('event_type')->default('school'); // school | academic | sport | community
    $table->date('start_date');
    $table->date('end_date')->nullable();
    $table->time('start_time')->nullable();
    $table->string('venue')->nullable();
    $table->text('description')->nullable();
    $table->boolean('all_day')->default(false);
    $table->boolean('published')->default(false);
    $table->integer('position')->unsigned()->default(0);
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('event_translations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('event_id')->constrained()->cascadeOnDelete();
    $table->string('locale');
    $table->string('title');
    $table->text('description')->nullable();
    $table->boolean('active')->default(false);
    $table->timestamps();
    $table->unique(['event_id', 'locale']);
});

Schema::create('event_slugs', function (Blueprint $table) {
    $table->id();
    $table->string('slug');
    $table->boolean('active')->default(false);
    $table->foreignId('event_id')->constrained()->cascadeOnDelete();
    $table->string('locale')->nullable();
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('event_revisions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('event_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->nullable()->constrained('twill_users')->nullOnDelete();
    $table->json('payload');
    $table->timestamps();
});
*/

// ─── MIGRATION 4: notices ────────────────────────────────────────────────────
/*
Schema::create('notices', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('body');
    $table->string('audience')->default('all'); // all | parents | staff | students
    $table->string('priority')->default('normal'); // normal | important | urgent
    $table->date('expires_at')->nullable();
    $table->boolean('published')->default(false);
    $table->integer('position')->unsigned()->default(0);
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('notice_revisions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('notice_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->nullable()->constrained('twill_users')->nullOnDelete();
    $table->json('payload');
    $table->timestamps();
});
*/

// ─── MIGRATION 5: programmes ─────────────────────────────────────────────────
/*
Schema::create('programmes', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->string('level'); // ecd | primary | secondary | extracurricular
    $table->string('icon_emoji', 10)->nullable();
    $table->string('color_class')->default('blue');
    $table->string('age_range', 40)->nullable();
    $table->text('excerpt')->nullable();
    $table->text('description')->nullable();
    $table->boolean('published')->default(true);
    $table->integer('position')->unsigned()->default(0);
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('programme_translations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('programme_id')->constrained()->cascadeOnDelete();
    $table->string('locale');
    $table->string('title');
    $table->text('excerpt')->nullable();
    $table->text('description')->nullable();
    $table->boolean('active')->default(false);
    $table->timestamps();
    $table->unique(['programme_id', 'locale']);
});

Schema::create('programme_slugs', function (Blueprint $table) {
    $table->id();
    $table->string('slug');
    $table->boolean('active')->default(false);
    $table->foreignId('programme_id')->constrained()->cascadeOnDelete();
    $table->string('locale')->nullable();
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('programme_revisions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('programme_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->nullable()->constrained('twill_users')->nullOnDelete();
    $table->json('payload');
    $table->timestamps();
});
*/

// ─── MIGRATION 6: staff_members ──────────────────────────────────────────────
/*
Schema::create('staff_members', function (Blueprint $table) {
    $table->id();
    $table->string('title');        // used as "name" by Twill
    $table->string('slug')->unique();
    $table->string('role');         // e.g. "Head of Mathematics"
    $table->string('department')->nullable();
    $table->string('qualification', 200)->nullable();
    $table->text('bio')->nullable();
    $table->string('email')->nullable();
    $table->boolean('is_leadership')->default(false);
    $table->boolean('published')->default(true);
    $table->integer('position')->unsigned()->default(0);
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('staff_member_revisions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('staff_member_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->nullable()->constrained('twill_users')->nullOnDelete();
    $table->json('payload');
    $table->timestamps();
});
*/

// ─── MIGRATION 7: testimonials ───────────────────────────────────────────────
/*
Schema::create('testimonials', function (Blueprint $table) {
    $table->id();
    $table->string('title');       // author name (used as Twill title)
    $table->string('role');        // e.g. "Parent, Form 3 student"
    $table->text('quote');
    $table->tinyInteger('stars')->default(5);
    $table->string('initials', 5)->nullable();
    $table->string('avatar_color')->default('royal');
    $table->boolean('published')->default(true);
    $table->integer('position')->unsigned()->default(0);
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('testimonial_revisions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('testimonial_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->nullable()->constrained('twill_users')->nullOnDelete();
    $table->json('payload');
    $table->timestamps();
});
*/

// ─── MIGRATION 8: gallery_items ──────────────────────────────────────────────
/*
Schema::create('gallery_items', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('category')->default('campus'); // campus | sports | arts | academics | events
    $table->text('caption')->nullable();
    $table->boolean('featured')->default(false);
    $table->boolean('published')->default(true);
    $table->integer('position')->unsigned()->default(0);
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('gallery_item_revisions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('gallery_item_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->nullable()->constrained('twill_users')->nullOnDelete();
    $table->json('payload');
    $table->timestamps();
});
*/

// ─── MIGRATION 9: enquiries ──────────────────────────────────────────────────
/*
Schema::create('enquiries', function (Blueprint $table) {
    $table->id();
    $table->string('first_name');
    $table->string('last_name');
    $table->string('email');
    $table->string('phone')->nullable();
    $table->string('enquiry_type')->default('general');
    $table->text('message');
    $table->boolean('read')->default(false);
    $table->boolean('replied')->default(false);
    $table->text('admin_notes')->nullable();
    $table->timestamps();
});
*/

// ─── MIGRATION 10: settings (key-value store) ────────────────────────────────
/*
Schema::create('twill_settings', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('section')->default('site');
    $table->text('value')->nullable();
    $table->timestamps();
    $table->unique(['name', 'section']);
});
*/

return "See comments above for all migration schemas.";
