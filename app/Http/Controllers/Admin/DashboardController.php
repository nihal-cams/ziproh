<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssociateApplication;
use App\Models\CareerApplication;
use App\Models\CommunityRegistration;
use App\Models\ContactEnquiry;
use App\Models\PartnershipEnquiry;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {

        $submissionGroups = [
            [
                'heading' => 'Enquiries & community',
                'description' => 'Conversations, community registrations and partnership interest.',
                'cards' => [
                    ['heading' => 'Contact Enquiries', 'icon' => 'fa-envelope', 'count' => ContactEnquiry::count(), 'type' => 'contact'],
                    ['heading' => 'Community Registrations', 'icon' => 'fa-users', 'count' => CommunityRegistration::count(), 'type' => 'join-community'],
                    ['heading' => 'Partnership Enquiries', 'icon' => 'fa-handshake', 'count' => PartnershipEnquiry::count(), 'type' => 'partner-with-ziproh'],
                ],
            ],
            [
                'heading' => 'Careers & recruitment',
                'description' => 'Applications from prospective team members and associates.',
                'cards' => [
                    ['heading' => 'Career Applications', 'icon' => 'fa-briefcase', 'count' => CareerApplication::count(), 'type' => 'career-application'],
                    ['heading' => 'Associate Applications', 'icon' => 'fa-user-tie', 'count' => AssociateApplication::count(), 'type' => 'become-associate'],
                ],
            ],
        ];

        return view('admin.dashboard', compact('submissionGroups'));
    }
}
