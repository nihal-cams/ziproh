<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique()->default('about');
            $table->string('hero_title');
            $table->string('hero_image_path');
            $table->string('hero_accessible_label')->nullable();
            $table->string('testimonials_heading');
            $table->string('intro_heading');
            $table->text('intro_paragraph_1');
            $table->text('intro_paragraph_2');
            $table->string('founder_heading');
            $table->text('founder_paragraph_1');
            $table->text('founder_paragraph_2');
            $table->text('founder_paragraph_3');
            $table->text('founder_paragraph_4');
            $table->text('founder_statement');
            $table->string('founder_name');
            $table->string('founder_role');
            $table->string('promise_heading');
            $table->string('promise_subheading');
            $table->text('promise_description');
            $table->string('drives_heading');
            $table->string('vision_label');
            $table->string('vision_heading');
            $table->text('vision_description');
            $table->string('vision_image_path');
            $table->string('vision_image_alt');
            $table->string('mission_label');
            $table->string('mission_heading');
            $table->text('mission_description');
            $table->string('mission_image_path');
            $table->string('mission_image_alt');
            $table->string('values_heading');
            $table->string('bring_heading');
            $table->string('bring_image_path');
            $table->string('bring_image_alt');
            $table->string('experience_heading');
            $table->text('experience_paragraph_1');
            $table->text('experience_paragraph_2');
            $table->string('working_heading');
            $table->string('accreditations_heading');
            $table->string('social_heading');
            $table->string('social_subheading');
            $table->text('social_description');
            $table->string('social_image_path');
            $table->string('social_image_alt');
            $table->string('social_button_text');
            $table->text('social_button_url');
            $table->text('social_closing_statement');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('about_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('about_page_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('image_path');
            // AboutSeeder supplies a descriptive default for each bundled value icon.
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['about_page_id', 'is_enabled', 'display_order'], 'about_values_visibility_order');
            $table->timestamps();
        });

        Schema::create('about_bring_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('about_page_id')->constrained()->cascadeOnDelete();
            $table->text('description');
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['about_page_id', 'is_enabled', 'display_order'], 'about_bring_items_visibility_order');
            $table->timestamps();
        });

        Schema::create('about_working_principles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('about_page_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['about_page_id', 'is_enabled', 'display_order'], 'about_working_principles_visibility_order');
            $table->timestamps();
        });

        Schema::create('about_accreditations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('about_page_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('image_path');
            $table->string('image_alt');
            $table->unsignedInteger('image_width');
            $table->unsignedInteger('image_height');
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['about_page_id', 'is_enabled', 'display_order'], 'about_accreditations_visibility_order');
            $table->timestamps();
        });

        Schema::create('about_social_initiatives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('about_page_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('image_path');
            $table->string('image_alt');
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['about_page_id', 'is_enabled', 'display_order'], 'about_social_initiatives_visibility_order');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_social_initiatives');
        Schema::dropIfExists('about_accreditations');
        Schema::dropIfExists('about_working_principles');
        Schema::dropIfExists('about_bring_items');
        Schema::dropIfExists('about_values');
        Schema::dropIfExists('about_pages');
    }
};
