<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Association content tables.
 *
 * Every user-visible string is stored twice — `_my` (Burmese) and `_en`
 * (English) — so the public site can switch language without a second query.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Key/value site settings (organisation facts, contact details, hero copy).
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general')->index();
            $table->string('type')->default('text'); // text, textarea, html, image
            $table->timestamps();
        });

        // Patrons (နာယကကြီးများ) and executive committee members.
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name_my');
            $table->string('name_en')->nullable();
            $table->string('position_my')->nullable();
            $table->string('position_en')->nullable();
            $table->string('category')->default('committee')->index(); // patron, executive, committee
            $table->string('photo')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('bio_my')->nullable();
            $table->text('bio_en')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // Seminars / webinars. Links out to the separate CPD certificate system.
        Schema::create('seminars', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable()->index(); // e.g. 202612
            $table->date('event_date')->index();
            $table->string('title_my')->nullable();
            $table->string('title_en')->nullable();
            $table->string('speaker_my')->nullable();
            $table->string('speaker_en')->nullable();
            $table->string('format')->default('Zoom'); // Zoom, In-person, Hybrid
            $table->decimal('cpd_hours', 4, 1)->nullable();
            $table->unsignedInteger('attendees')->nullable();
            $table->string('cover_image')->nullable();
            $table->text('summary_my')->nullable();
            $table->text('summary_en')->nullable();
            $table->string('registration_url')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        // News / announcements.
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title_my');
            $table->string('title_en')->nullable();
            $table->string('excerpt_my', 500)->nullable();
            $table->string('excerpt_en', 500)->nullable();
            $table->longText('body_my')->nullable();
            $table->longText('body_en')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('category')->default('news')->index(); // news, announcement, achievement
            $table->timestamp('published_at')->nullable()->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        // Photo gallery albums and items.
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title_my');
            $table->string('title_en')->nullable();
            $table->string('cover_image')->nullable();
            $table->date('event_date')->nullable();
            $table->text('description_my')->nullable();
            $table->text('description_en')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('gallery_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('caption_my')->nullable();
            $table->string('caption_en')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Static pages (about, objectives, constitution summary …).
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title_my');
            $table->string('title_en')->nullable();
            $table->longText('body_my')->nullable();
            $table->longText('body_en')->nullable();
            $table->string('meta_description')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Membership applications submitted from the public site.
        Schema::create('membership_applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nrc')->nullable();
            $table->string('degree')->nullable(); // B.Com, B.Act, B.BA, M.Com …
            $table->string('graduation_year', 8)->nullable();
            $table->string('university')->nullable();
            $table->string('email')->index();
            $table->string('phone');
            $table->string('occupation')->nullable();
            $table->string('organisation')->nullable();
            $table->text('address')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('pending')->index(); // pending, approved, rejected
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        // Contact form submissions.
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->boolean('is_read')->default(false)->index();
            $table->timestamps();
        });

        // Annual reports (PDF downloads).
        Schema::create('annual_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year')->index();
            $table->string('title_my');
            $table->string('title_en')->nullable();
            $table->string('file_path')->nullable();
            $table->text('summary_my')->nullable();
            $table->text('summary_en')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        // Timeline / milestones shown on the About page.
        Schema::create('milestones', function (Blueprint $table) {
            $table->id();
            $table->string('year', 12);
            $table->string('title_my');
            $table->string('title_en')->nullable();
            $table->text('description_my')->nullable();
            $table->text('description_en')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('milestones');
        Schema::dropIfExists('annual_reports');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('membership_applications');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('gallery_photos');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('seminars');
        Schema::dropIfExists('members');
        Schema::dropIfExists('settings');
    }
};
