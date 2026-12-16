<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique()->default('home');
            $table->string('about_eyebrow');
            $table->string('about_heading');
            $table->text('about_paragraph_1');
            $table->text('about_paragraph_2');
            $table->string('about_image_path');
            $table->string('about_image_alt');
            $table->string('about_button_text');
            $table->text('about_button_url');
            $table->string('provider_heading');
            $table->text('provider_description');
            $table->string('clarity_heading');
            $table->string('clarity_background_image_path');
            $table->string('clarity_background_accessible_label')->nullable();
            $table->string('support_heading');
            $table->text('support_description');
            $table->string('support_image_path');
            $table->string('support_image_alt');
            $table->string('offer_eyebrow');
            $table->text('offer_eyebrow_url');
            $table->string('offer_heading');
            $table->text('offer_description');
            $table->string('way_heading');
            $table->text('way_description');
            $table->string('way_image_path');
            $table->string('way_image_alt');
            $table->string('way_button_text');
            $table->text('way_button_url');
            $table->string('experience_eyebrow');
            $table->string('experience_heading');
            $table->text('experience_description');
            $table->string('experience_button_text');
            $table->text('experience_button_url');
            $table->string('testimonials_eyebrow');
            $table->string('testimonials_heading');
            $table->string('cta_heading');
            $table->text('cta_description');
            $table->string('cta_button_text');
            $table->text('cta_button_url');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('home_hero_slides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_page_id')->constrained()->cascadeOnDelete();
            $table->string('heading');
            $table->text('description');
            $table->string('image_path');
            $table->string('image_alt');
            $table->string('primary_button_text');
            $table->text('primary_button_url');
            $table->string('secondary_button_text')->nullable();
            $table->text('secondary_button_url')->nullable();
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['home_page_id', 'is_enabled', 'display_order'], 'home_hero_slides_visibility_order');
            $table->timestamps();
        });

        Schema::create('home_provider_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_page_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('image_path');
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['home_page_id', 'is_enabled', 'display_order'], 'home_provider_cards_visibility_order');
            $table->timestamps();
        });

        Schema::create('home_clarity_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_page_id')->constrained()->cascadeOnDelete();
            $table->text('description');
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['home_page_id', 'is_enabled', 'display_order'], 'home_clarity_items_visibility_order');
            $table->timestamps();
        });

        Schema::create('home_support_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_page_id')->constrained()->cascadeOnDelete();
            $table->text('description');
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['home_page_id', 'is_enabled', 'display_order'], 'home_support_items_visibility_order');
            $table->timestamps();
        });

        Schema::create('home_offer_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_page_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('image_path');
            $table->string('image_alt')->nullable();
            $table->string('button_text');
            $table->text('button_url');
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['home_page_id', 'is_enabled', 'display_order'], 'home_offer_cards_visibility_order');
            $table->timestamps();
        });

        Schema::create('home_case_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_page_id')->constrained()->cascadeOnDelete();
            $table->string('number_label');
            $table->string('category_label');
            $table->string('title');
            $table->string('outcome_1');
            $table->string('outcome_2');
            $table->string('outcome_3');
            $table->text('description');
            $table->string('button_text');
            $table->text('button_url');
            $table->string('style_variant');
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['home_page_id', 'is_enabled', 'display_order'], 'home_case_studies_visibility_order');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_case_studies');
        Schema::dropIfExists('home_offer_cards');
        Schema::dropIfExists('home_support_items');
        Schema::dropIfExists('home_clarity_items');
        Schema::dropIfExists('home_provider_cards');
        Schema::dropIfExists('home_hero_slides');
        Schema::dropIfExists('home_pages');
    }
};
