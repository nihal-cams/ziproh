<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name', 150);
            $table->string('company_name', 150);
            $table->string('company_registration_number', 50);
            $table->string('registration_jurisdiction', 150);
            $table->string('header_logo_path')->nullable();
            $table->string('header_logo_alt', 150);
            $table->string('footer_logo_path')->nullable();
            $table->string('footer_logo_alt', 150);
            $table->string('favicon_path')->nullable();
            $table->string('staff_login_text', 80);
            $table->text('staff_login_url')->nullable();
            $table->string('client_login_text', 80);
            $table->text('client_login_url')->nullable();
            $table->string('community_button_text', 80);
            $table->text('community_button_url');
            $table->text('footer_description');
            $table->string('footer_links_heading', 150);
            $table->string('footer_contact_heading', 150);
            $table->string('copyright_text');
            $table->text('facebook_url')->nullable();
            $table->text('instagram_url')->nullable();
            $table->text('linkedin_url')->nullable();
            $table->string('default_meta_description', 170);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('general_settings');
    }
};
