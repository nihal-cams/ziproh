<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ContactCareerPage extends Model
{
    protected $table = 'contact_career_pages';

    protected $fillable = [
        'page_key',
        'hero_title',
        'hero_image_path',
        'hero_accessible_label',
        'copy',
        'is_published',
    ];

    protected $casts = ['copy' => 'array', 'is_published' => 'boolean'];

    public function consentWording(): string
    {
        if ($this->page_key === 'contact') {
            return 'I consent to ZIPROH contacting me regarding this enquiry.';
        }

        if ($this->page_key === 'join-community') {
            return 'I consent to ZIPROH contacting me about ZIPROH Community membership.';
        }

        if ($this->page_key === 'partner-with-ziproh') {
            return 'I consent to ZIPROH contacting me about this partnership enquiry.';
        }

        if ($this->page_key === 'career-application') {
            return 'I consent to ZIPROH retaining my application and details to contact me about suitable current and future opportunities.';
        }

        if ($this->page_key === 'become-associate') {
            return "I consent to ZIPROH retaining my application and contacting me about suitable assignments.\n"
                .'Conflict-of-interest declaration: I declare that I have no conflicts of interest that would prevent me from acting impartially as a ZIPROH Associate.';
        }

        $wording = $this->copy['consent_label'] ?? '';
        if (isset($this->copy['conflict_statement'])) {
            $wording .= "\n".$this->copy['conflict_label'].' '.$this->copy['conflict_statement'];
        }

        return $wording;
    }

    public function submissionSignature(string $token, string $sessionToken): string
    {
        // An open form must be reloaded if its consent wording changes before submission.
        $payload = implode("\0", [$this->page_key, $token, $sessionToken, $this->consentWording()]);

        return hash_hmac('sha256', $payload, config('app.key'));
    }

    public function seo(): HasOne
    {
        return $this->hasOne(PageSeo::class, 'page_key', 'page_key');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(ContactCareerSection::class)->orderBy('id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ContactCareerItem::class)->orderBy('display_order')->orderBy('id');
    }

    public function vacancies(): HasMany
    {
        return $this->hasMany(CareerVacancy::class)->orderBy('display_order')->orderBy('id');
    }

    public function details(): HasOne
    {
        return $this->hasOne(ContactPageDetail::class);
    }
}
