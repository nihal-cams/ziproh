<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique();
            $table->string('hero_title');
            $table->string('hero_image_path')->nullable();
            $table->string('hero_accessible_label')->nullable();
            $table->string('intro_heading');
            $table->text('intro_paragraph_1');
            $table->text('intro_paragraph_2');
            $table->string('hub_title');
            $table->string('hub_description');
            $table->string('connection_heading');
            $table->text('connection_paragraph');
            $table->string('logic_heading');
            $table->text('logic_paragraph');
            $table->string('cta_heading');
            $table->text('cta_description');
            $table->string('cta_button_text');
            $table->string('cta_button_url', 2048);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
        Schema::create('offer_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_page_id')->constrained()->cascadeOnDelete();
            $table->string('card_key', 80);
            $table->string('title');
            $table->string('tagline');
            $table->text('description');
            $table->string('button_text');
            $table->string('button_url', 2048);
            $table->unsignedInteger('display_order');
            $table->timestamps();
            $table->unique(['offer_page_id', 'card_key']);
        });
        Schema::create('service_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique();
            $table->string('hero_title');
            $table->string('hero_image_path')->nullable();
            $table->string('hero_accessible_label')->nullable();
            $table->string('enquiry_button_text');
            $table->string('enquiry_button_url', 2048);
            $table->string('cta_heading');
            $table->text('cta_description');
            $table->string('cta_button_text');
            $table->string('cta_button_url', 2048);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
        Schema::create('service_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_page_id')->constrained()->cascadeOnDelete();
            $table->string('section_key', 80);
            $table->string('heading')->nullable();
            $table->json('body_paragraphs')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('display_order');
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
            $table->unique(['service_page_id', 'section_key']);
        });
        Schema::create('service_section_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_section_id')->constrained()->cascadeOnDelete();
            $table->text('text');
            $table->unsignedInteger('display_order');
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
            $table->index(['service_section_id', 'display_order']);
        });
        Schema::create('academy_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_page_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('tagline');
            $table->string('thumbnail_path');
            $table->string('thumbnail_alt');
            $table->string('pdf_path');
            $table->string('button_text');
            $table->unsignedInteger('display_order');
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
            $table->index(['service_page_id', 'display_order']);
        });
    }

    public function down(): void
    {
        foreach (['academy_courses', 'service_section_items', 'service_sections', 'service_pages', 'offer_cards', 'offer_pages'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
