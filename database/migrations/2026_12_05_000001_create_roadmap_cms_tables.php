<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roadmap_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique()->default('our-roadmap');
            $table->string('hero_title');
            $table->string('hero_image_path')->nullable();
            $table->string('hero_accessible_label')->nullable();
            $table->string('intro_link_text');
            $table->string('intro_link_url', 2048);
            $table->string('intro_heading');
            $table->text('intro_description');
            $table->string('cta_heading');
            $table->text('cta_description');
            $table->string('cta_button_text');
            $table->string('cta_button_url', 2048);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('roadmap_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('roadmap_page_id')->constrained()->cascadeOnDelete();
            $table->string('stage_key', 50);
            $table->string('title');
            $table->string('timeframe')->nullable();
            $table->unsignedInteger('display_order');
            $table->timestamps();
            $table->unique(['roadmap_page_id', 'stage_key']);
            $table->index(['roadmap_page_id', 'display_order']);
        });

        Schema::create('roadmap_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('roadmap_stage_id')->constrained()->cascadeOnDelete();
            $table->string('lead_text')->nullable();
            $table->text('description');
            $table->unsignedInteger('display_order');
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
            $table->index(['roadmap_stage_id', 'is_enabled', 'display_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roadmap_items');
        Schema::dropIfExists('roadmap_stages');
        Schema::dropIfExists('roadmap_pages');
    }
};
