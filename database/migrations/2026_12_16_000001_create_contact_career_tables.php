<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_career_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique();
            $table->string('hero_title');
            $table->string('hero_image_path')->nullable();
            $table->string('hero_accessible_label')->nullable();
            $table->json('copy');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('contact_career_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_career_page_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->boolean('is_enabled')->default(true);
            $table->unique(['contact_career_page_id', 'label'], 'contact_section_label');
            $table->timestamps();
        });

        Schema::create('contact_career_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_career_page_id')->constrained()->cascadeOnDelete();
            $table->text('title');
            $table->text('description')->nullable();
            $table->text('button_url')->nullable();
            $table->text('button_text')->nullable();
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['contact_career_page_id', 'is_enabled', 'display_order'], 'contact_career_items_order');
            $table->timestamps();
        });

        Schema::create('career_vacancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_career_page_id')->constrained()->cascadeOnDelete();
            $table->text('title');
            $table->text('reference');
            $table->text('organisation');
            $table->text('location');
            $table->text('employment_type');
            $table->text('salary');
            $table->text('description_heading');
            $table->text('responsibilities_heading');
            $table->text('qualifications_heading');
            $table->text('information_heading');
            $table->text('apply_button');
            $table->text('apply_button_url')->nullable();

            $table->text('description');
            $table->text('responsibilities');
            $table->text('qualifications');
            $table->text('additional_information');
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->index(['contact_career_page_id', 'is_enabled', 'display_order'], 'career_vacancies_order');
            $table->timestamps();
        });

        Schema::create('contact_page_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_career_page_id')->constrained()->cascadeOnDelete();
            $table->text('address');
            $table->text('email');
            $table->text('phone');
            $table->text('vat_number');
            $table->unique('contact_career_page_id');
            $table->timestamps();
        });

        Schema::create('contact_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('organisation');
            $table->string('role');
            $table->string('org_type');
            $table->string('help_with');
            $table->text('message');
            $table->string('contact_method');
            $table->boolean('consent');
            $table->uuid('reference')->unique();
            $table->uuid('submission_key')->unique();
            $table->text('consent_wording');
            // Explicit defaults prevent MySQL's implicit ON UPDATE timestamp behaviour.
            $table->timestamp('accepted_at')->useCurrent();
            $table->string('notification_status', 16)->index();
            $table->timestamp('notification_attempted_at')->nullable();
            $table->timestamp('notification_sent_at')->nullable();
            $table->string('notification_failure')->nullable();
            $table->index('created_at');
            $table->timestamps();
        });

        Schema::create('community_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('organisation');
            $table->string('role');
            $table->string('org_type');
            $table->string('interest');
            $table->boolean('consent');
            $table->uuid('reference')->unique();
            $table->uuid('submission_key')->unique();
            $table->text('consent_wording');
            $table->timestamp('accepted_at')->useCurrent();
            $table->string('notification_status', 16)->index();
            $table->timestamp('notification_attempted_at')->nullable();
            $table->timestamp('notification_sent_at')->nullable();
            $table->string('notification_failure')->nullable();
            $table->index('created_at');
            $table->timestamps();
        });

        Schema::create('partnership_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('organisation');
            $table->string('role');
            $table->string('partnership_type');
            $table->text('message');
            $table->boolean('consent');
            $table->uuid('reference')->unique();
            $table->uuid('submission_key')->unique();
            $table->text('consent_wording');
            $table->timestamp('accepted_at')->useCurrent();
            $table->string('notification_status', 16)->index();
            $table->timestamp('notification_attempted_at')->nullable();
            $table->timestamp('notification_sent_at')->nullable();
            $table->string('notification_failure')->nullable();
            $table->index('created_at');
            $table->timestamps();
        });

        Schema::create('career_applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('town');
            $table->string('area');
            $table->string('employer')->nullable();
            $table->string('right_to_work');
            $table->string('registration')->nullable();
            $table->text('motivation');
            $table->text('linkedin')->nullable();
            $table->boolean('consent');
            $table->uuid('reference')->unique();
            $table->uuid('submission_key')->unique();
            $table->text('consent_wording');
            $table->timestamp('accepted_at')->useCurrent();
            $table->string('notification_status', 16)->index();
            $table->timestamp('notification_attempted_at')->nullable();
            $table->timestamp('notification_sent_at')->nullable();
            $table->string('notification_failure')->nullable();
            $table->index('created_at');
            $table->timestamps();
        });

        Schema::create('associate_applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('coverage');
            $table->string('background');
            $table->string('experience');
            $table->string('registration');
            $table->string('regulated_experience');
            $table->string('specialisms');
            $table->text('mock_experience');
            $table->string('dbs');
            $table->string('right_to_work');
            $table->string('insurance')->nullable();
            $table->string('availability');
            $table->text('expertise');
            $table->text('linkedin')->nullable();
            $table->boolean('conflict');
            $table->boolean('consent');
            $table->uuid('reference')->unique();
            $table->uuid('submission_key')->unique();
            $table->text('consent_wording');
            $table->timestamp('accepted_at')->useCurrent();
            $table->string('notification_status', 16)->index();
            $table->timestamp('notification_attempted_at')->nullable();
            $table->timestamp('notification_sent_at')->nullable();
            $table->string('notification_failure')->nullable();
            $table->index('created_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('associate_applications');
        Schema::dropIfExists('career_applications');
        Schema::dropIfExists('partnership_enquiries');
        Schema::dropIfExists('community_registrations');
        Schema::dropIfExists('contact_enquiries');
        Schema::dropIfExists('contact_page_details');
        Schema::dropIfExists('career_vacancies');
        Schema::dropIfExists('contact_career_items');
        Schema::dropIfExists('contact_career_sections');
        Schema::dropIfExists('contact_career_pages');
    }
};
