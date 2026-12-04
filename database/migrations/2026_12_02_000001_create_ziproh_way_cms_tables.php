<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ziproh_way_pages')) Schema::create('ziproh_way_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique()->default('the-ziproh-way');
            $table->string('hero_title')->default('The ZIPROH Way');
            $table->string('hero_image_path')->nullable();
            $table->string('hero_accessible_label')->default('The ZIPROH Way background image');
            $table->string('intro_heading');
            $table->text('intro_paragraph_1');
            $table->text('intro_paragraph_2');
            $table->string('journey_heading');
            $table->text('journey_description');
            $table->string('feel_heading');
            $table->string('cta_heading');
            $table->text('cta_description');
            $table->string('cta_button_text');
            $table->string('cta_button_url', 2048)->default('/contact');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        if (! Schema::hasTable('ziproh_way_journey_steps')) Schema::create('ziproh_way_journey_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ziproh_way_page_id')->constrained()->cascadeOnDelete();
            $table->string('phase_label', 50);
            $table->string('title');
            $table->text('description');
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });

        if (! Schema::hasTable('ziproh_way_feel_cards')) Schema::create('ziproh_way_feel_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ziproh_way_page_id')->constrained()->cascadeOnDelete();
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->text('description');
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('ziproh_way_feel_cards');
        Schema::dropIfExists('ziproh_way_journey_steps');
        Schema::dropIfExists('ziproh_way_pages');
    }
};
