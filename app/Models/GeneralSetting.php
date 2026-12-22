<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    protected $fillable = [
        'brand_name', 'company_name', 'company_registration_number', 'registration_jurisdiction',
        'header_logo_path', 'header_logo_alt', 'footer_logo_path', 'footer_logo_alt', 'favicon_path',
        'staff_login_text', 'staff_login_url', 'client_login_text', 'client_login_url',
        'community_button_text', 'community_button_url', 'footer_description',
        'footer_links_heading', 'footer_contact_heading', 'copyright_text',
        'facebook_url', 'instagram_url', 'linkedin_url', 'default_meta_description',
    ];
}
