<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_study_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 100)->unique();
            $table->string('hero_title');
            $table->string('hero_image_path')->nullable();
            $table->string('hero_accessible_label')->nullable();
            $table->string('intro_heading');
            $table->text('intro_description');
            $table->string('expand_summary_label');
            $table->string('collapse_summary_label');
            $table->string('read_more_label');
            $table->string('cta_heading');
            $table->text('cta_description');
            $table->string('cta_button_text');
            $table->text('cta_button_url');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_study_page_id')->constrained()->cascadeOnDelete();
            $table->string('page_key', 100)->unique();
            $table->string('slug', 180)->unique();
            $table->string('listing_anchor', 100)->unique();
            $table->string('title');
            $table->string('category_label');
            $table->text('summary');
            $table->string('image_path');
            $table->string('image_alt')->nullable();
            $table->json('highlights');
            $table->string('back_link_text');
            $table->text('back_link_url');
            $table->string('position_heading');
            $table->text('position_description');
            $table->string('action_heading');
            $table->text('action_description');
            $table->string('outcome_heading');
            $table->text('outcome_description');
            $table->string('challenge_heading');
            $table->text('challenge_description');
            $table->string('challenge_button_text');
            $table->text('challenge_button_url');
            $table->string('cta_heading');
            $table->text('cta_description');
            $table->string('cta_button_text');
            $table->text('cta_button_url');
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['case_study_page_id', 'is_enabled', 'display_order'], 'case_studies_visibility_order');
            $table->timestamps();
        });

        Schema::create('case_study_slug_redirects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_study_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 180)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_study_slug_redirects');
        Schema::dropIfExists('case_studies');
        Schema::dropIfExists('case_study_pages');
    }
};
