<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('initials', 10)->default('PO');
            $table->string('name');
            $table->string('affiliation')->default('CITU · Thammasat');
            $table->string('section_label')->default('01 / ABOUT');
            $table->string('role_tagline')->nullable();
            $table->string('role_tagline_mobile')->nullable();
            $table->string('headline_prefix')->nullable();
            $table->string('headline_emphasis')->nullable();
            $table->string('headline_suffix')->nullable();
            $table->text('bio')->nullable();
            $table->text('bio_mobile')->nullable();
            $table->text('portrait_url')->nullable();
            $table->string('portrait_alt')->nullable();
            $table->text('hero_bg_url')->nullable();
            $table->string('location')->nullable();
            $table->string('cohort')->nullable();
            // Section headers & contact metadata
            $table->string('education_subtitle')->nullable();
            $table->string('skills_subtitle')->nullable();
            $table->string('works_subtitle')->nullable();
            $table->string('activities_subtitle')->nullable();
            $table->string('awards_subtitle')->nullable();
            $table->string('contact_eyebrow')->nullable();
            $table->string('contact_eyebrow_mobile')->nullable();
            $table->string('contact_headline_prefix')->nullable();
            $table->string('contact_headline_emphasis')->nullable();
            $table->string('contact_email')->nullable();
            $table->jsonb('socials')->nullable();
            $table->string('footer_note')->nullable();
            $table->string('copyright')->nullable();
            $table->timestamps();
        });

        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->string('period');
            $table->string('badge_tone', 20)->default('primary');
            $table->string('level')->nullable();
            $table->string('institution');
            $table->string('degree')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_current')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('skill_categories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('dot_color', 40)->default('secondary');
            $table->jsonb('items')->nullable();
            $table->jsonb('chips')->nullable();
            $table->jsonb('mobile_chips')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('index_label', 10)->nullable();
            $table->string('title');
            $table->string('category')->default('Design');
            $table->string('year', 20)->nullable();
            $table->text('summary')->nullable();
            $table->text('overview')->nullable();
            $table->string('role')->nullable();
            $table->jsonb('tools')->nullable();
            $table->text('image_url')->nullable();
            $table->string('image_alt')->nullable();
            $table->boolean('is_published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('period');
            $table->string('role');
            $table->string('badge_tone', 20)->default('primary');
            $table->text('takeaway');
            $table->text('image_url')->nullable();
            $table->string('image_alt')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('awards', function (Blueprint $table) {
            $table->id();
            $table->string('year', 20);
            $table->string('title');
            $table->string('organization');
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('topic')->default('General Inquiry');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('awards');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('skill_categories');
        Schema::dropIfExists('educations');
        Schema::dropIfExists('profiles');
    }
};
