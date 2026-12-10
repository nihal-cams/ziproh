<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insight_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique();
            $table->string('hero_title');
            $table->string('hero_image_path')->nullable();
            $table->string('hero_accessible_label')->nullable();
            $table->string('intro_heading');
            $table->text('intro_description');
            $table->string('filter_all_label');
            $table->string('filter_accessible_label');
            $table->string('empty_message');
            $table->string('read_more_label');
            $table->string('community_button_text');
            $table->string('community_button_url', 2048);
            $table->string('cta_heading');
            $table->text('cta_description');
            $table->string('cta_button_text');
            $table->string('cta_button_url', 2048);
            $table->boolean('show_intro')->default(true);
            $table->boolean('show_filters')->default(true);
            $table->boolean('show_community')->default(true);
            $table->boolean('show_cta')->default(true);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
        Schema::create('insight_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug', 180)->unique();
            $table->unsignedInteger('display_order');
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });
        Schema::create('insight_articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insight_page_id')->constrained()->restrictOnDelete();
            $table->foreignId('insight_category_id')->constrained()->restrictOnDelete();
            $table->string('page_key')->unique();
            $table->string('slug', 180)->unique();
            $table->string('title');
            $table->text('summary');
            $table->text('lead_paragraph');
            $table->string('back_link_text')->default('Back to Insights');
            $table->string('back_link_url', 2048)->default('/insights');
            $table->string('image_path');
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('image_width');
            $table->unsignedInteger('image_height');
            $table->date('display_date')->nullable();
            $table->json('body_sections');
            $table->string('sources_heading')->nullable();
            $table->json('source_links')->nullable();
            $table->string('community_heading');
            $table->text('community_description');
            $table->string('community_button_text');
            $table->string('community_button_url', 2048);
            $table->string('cta_heading');
            $table->text('cta_description');
            $table->string('cta_button_text');
            $table->string('cta_button_url', 2048);
            $table->boolean('show_community')->default(true);
            $table->boolean('show_cta')->default(true);
            $table->unsignedInteger('display_order');
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
            $table->index(['insight_page_id', 'is_enabled', 'display_order'], 'insight_public_listing_index');
        });
        Schema::create('insight_slug_redirects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insight_article_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 180)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insight_slug_redirects');
        Schema::dropIfExists('insight_articles');
        Schema::dropIfExists('insight_categories');
        Schema::dropIfExists('insight_pages');
    }
};
