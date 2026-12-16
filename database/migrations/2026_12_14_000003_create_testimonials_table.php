<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->text('quote');
            $table->string('person_name');
            $table->string('person_role')->nullable();
            $table->string('organisation_name');
            $table->string('image_path');
            $table->string('image_alt');
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['is_enabled', 'display_order'], 'testimonials_visibility_order');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
