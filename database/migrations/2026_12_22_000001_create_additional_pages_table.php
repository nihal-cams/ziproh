<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('additional_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique();
            $table->string('name');
            $table->string('slug', 170)->unique();
            $table->string('hero_title');
            $table->string('hero_image_path')->nullable();
            $table->string('hero_accessible_label')->nullable();
            $table->longText('body');
            $table->string('cta_heading');
            $table->text('cta_description');
            $table->string('cta_button_text');
            $table->text('cta_button_url');
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->index(['is_published', 'display_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('additional_pages');
    }
};
