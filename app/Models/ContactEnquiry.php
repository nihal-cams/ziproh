<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactEnquiry extends Model
{
    protected $table = 'contact_enquiries';

    protected $casts = [
        'created_at' => 'immutable_datetime',
        'updated_at' => 'immutable_datetime',
        'accepted_at' => 'immutable_datetime',
        'notification_attempted_at' => 'immutable_datetime',
        'notification_sent_at' => 'immutable_datetime',
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'organisation',
        'role',
        'org_type',
        'help_with',
        'message',
        'contact_method',
        'consent',
        'reference',
        'submission_key',
        'consent_wording',
        'accepted_at',
        'notification_status',
        'notification_attempted_at',
        'notification_sent_at',
        'notification_failure',
    ];
}
