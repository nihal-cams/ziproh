@extends('layouts.admin')
@section('title', 'General Settings')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    <div class="admin-page-heading">
        <div class="admin-page-eyebrow">Website settings</div>
        <h1>General Settings</h1>
        <p>Manage shared branding, header actions, and footer information.</p>
    </div>
    <form method="POST" action="{{ route('admin.general-settings.update') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
        @csrf
        @method('PUT')
        <section>
            <h2 class="admin-form-section-title">Company identity</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'brand_name', 'label' => 'Brand name', 'value' => $settings->brand_name, 'max' => 150, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'company_name', 'label' => 'Company name', 'value' => $settings->company_name, 'max' => 150, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'company_registration_number', 'label' => 'Company registration number', 'value' => $settings->company_registration_number, 'max' => 50, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'registration_jurisdiction', 'label' => 'Registration jurisdiction', 'value' => $settings->registration_jurisdiction, 'max' => 150, 'column' => 'col-md-6'])
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Branding</h2>
            <div class="row g-3">
                @include('admin.general-settings.image', ['name' => 'header_logo', 'label' => 'Header logo', 'path' => $settings->header_logo_path, 'help' => 'PNG or WebP; ratio 435:140; maximum 200 KB.'])
                @include('admin.services.field', ['name' => 'header_logo_alt', 'label' => 'Header logo alt text', 'value' => $settings->header_logo_alt, 'max' => 150, 'column' => 'col-md-6'])
                @include('admin.general-settings.image', ['name' => 'footer_logo', 'label' => 'Footer logo', 'path' => $settings->footer_logo_path, 'help' => 'PNG or WebP; ratio 440:148; maximum 200 KB. A light logo with a transparent background works best.'])
                @include('admin.services.field', ['name' => 'footer_logo_alt', 'label' => 'Footer logo alt text', 'value' => $settings->footer_logo_alt, 'max' => 150, 'column' => 'col-md-6'])
                @include('admin.general-settings.image', ['name' => 'favicon', 'label' => 'Favicon', 'path' => $settings->favicon_path, 'help' => 'PNG; exactly 128 × 128 px; maximum 100 KB. Used on the public website, admin panel, and Login page.'])
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Header actions</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'staff_login_text', 'label' => 'Staff Login text', 'value' => $settings->staff_login_text, 'max' => 80, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'staff_login_url', 'label' => 'Staff Login destination', 'value' => $settings->staff_login_url, 'type' => 'url', 'required' => false, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'client_login_text', 'label' => 'Client Login text', 'value' => $settings->client_login_text, 'max' => 80, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'client_login_url', 'label' => 'Client Login destination', 'value' => $settings->client_login_url, 'type' => 'url', 'required' => false, 'column' => 'col-md-6'])
                <p class="col-12 form-text mb-0">Leave Staff or Client Login destinations blank to keep the current placeholder links.</p>
                @include('admin.services.field', ['name' => 'community_button_text', 'label' => 'Community button text', 'value' => $settings->community_button_text, 'max' => 80, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'community_button_url', 'label' => 'Community button destination', 'value' => $settings->community_button_url, 'type' => 'url', 'column' => 'col-md-6'])
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Footer content</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'footer_description', 'label' => 'Company description', 'value' => $settings->footer_description, 'type' => 'textarea', 'max' => 1500, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'copyright_text', 'label' => 'Copyright wording', 'value' => $settings->copyright_text, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'footer_links_heading', 'label' => 'Quick Links heading', 'value' => $settings->footer_links_heading, 'max' => 150, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'footer_contact_heading', 'label' => 'Contact heading', 'value' => $settings->footer_contact_heading, 'max' => 150, 'column' => 'col-md-6'])
                <p class="col-12 form-text mb-0">The year updates automatically. The copyright company name comes from Company identity. Manage custom footer links under Additional Pages.</p>
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Contact information</h2>
            <div class="row g-3">
                <div class="col-md-6"><strong>Address</strong><p class="mb-0">{!! nl2br(e($contact['address'])) !!}</p></div>
                <div class="col-md-6"><strong>Contact details</strong><p class="mb-0">{{ $contact['email'] }}<br>{{ $contact['phone'] }}<br>VAT No: {{ $contact['vat_number'] }}</p></div>
                <div class="col-12"><a class="btn btn-outline-secondary" href="{{ route('admin.contact-pages.edit', 'contact') }}"><i class="fa-regular fa-pen-to-square me-1" aria-hidden="true"></i> Edit Contact details</a><p class="form-text mb-0">These values are managed by the Contact CMS and shared with the footer.</p></div>
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Social media</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'facebook_url', 'label' => 'Facebook URL', 'value' => $settings->facebook_url, 'type' => 'url', 'hint' => 'Use an absolute HTTP/HTTPS URL.', 'required' => false, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'instagram_url', 'label' => 'Instagram URL', 'value' => $settings->instagram_url, 'type' => 'url', 'hint' => 'Use an absolute HTTP/HTTPS URL.', 'required' => false, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'linkedin_url', 'label' => 'LinkedIn URL', 'value' => $settings->linkedin_url, 'type' => 'url', 'hint' => 'Use an absolute HTTP/HTTPS URL.', 'required' => false, 'column' => 'col-md-6'])
                <p class="col-12 form-text mb-0">Enter an absolute HTTP/HTTPS URL. Leave a URL blank to hide its icon. Links open in a new tab.</p>
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Website defaults</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'default_meta_description', 'label' => 'Default meta description', 'value' => $settings->default_meta_description, 'type' => 'textarea', 'max' => 170, 'column' => 'col-md-6'])
                <p class="col-12 form-text mb-0">Page-specific SEO and descriptions take priority. The brand name supplies the default website title and title suffix.</p>
            </div>
        </section>
        <div class="admin-form-actions">
            <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1" aria-hidden="true"></i> Save settings</button>
            <a class="btn btn-outline-secondary" href="{{ route('home.index') }}" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-arrow-up-right-from-square me-1" aria-hidden="true"></i> View public website</a>
        </div>
    </form>
@endsection
