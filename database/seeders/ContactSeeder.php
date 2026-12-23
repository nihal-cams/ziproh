<?php

namespace Database\Seeders;

use App\Models\ContactCareerPage;
use App\Models\PageSeo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = ContactCareerPage::firstOrCreate(['page_key' => 'contact'], [
                'hero_title' => 'Contact Us',
                'hero_accessible_label' => 'Contact Us',
                'hero_image_path' => 'assets/img/hero-team.jpg',
                'copy' => [
                    'intro_heading' => 'Start with a conversation',
                    'intro_description' => 'People contact ZIPROH for different reasons. Choose the route that best describes the conversation you want to have and we will direct you to the right team.',
                    'contact_heading' => 'Get In Touch',
                    'contact_description' => 'Tell us what is happening in your organisation and what you need to achieve.',
                    'form_heading' => 'Make an enquiry',
                    'connections_heading' => 'Other ways to connect',
                    'success_message' => 'Thank you. Your enquiry has been received and we will direct it to the right ZIPROH team.',
                ],
            ]);
            if (! $page->wasRecentlyCreated) {
                // Retire only the Contact settings that are now fixed in the public view.
                $page->copy = Arr::except($page->copy, [
                    'submit_button', 'name_label', 'email_label', 'phone_label', 'organisation_label',
                    'role_label', 'org_type_label', 'help_with_label', 'message_label', 'consent_label',
                ]);
                if ($page->isDirty('copy')) {
                    $page->save();
                }
                $page->sections()->whereIn('label', ['Hero', 'Introduction', 'Contact and form', 'Connection cards'])->delete();

                return;
            }
            PageSeo::firstOrCreate(['page_key' => $page->page_key], ['meta_title' => 'Contact Us | ZIPROH', 'meta_description' => 'Contact ZIPROH to discuss support for your health and social care organisation, make an enquiry or connect with the right team.', 'canonical_url' => '/contact', 'robots' => 'index,follow', 'og_title' => 'Contact Us | ZIPROH', 'og_description' => 'Contact ZIPROH to discuss support for your health and social care organisation, make an enquiry or connect with the right team.', 'og_image_path' => 'assets/img/ziproh-shared-og.jpg']);
            $page->details()->create([
                'address' => '7 Boars Tye Road,
Silver End, Witham,
England, CM8 3QD',
                'email' => 'admin@ziproh.com',
                'phone' => '03300434260',
                'vat_number' => '525212329',
            ]);
            foreach ([
                [
                    'title' => 'Join ZIPROH Community',
                    'description' => 'Choose this route if you want to join ZIPROH’s developing membership community for peer connection, practical resources, sector insight and continuing professional development.',
                    'button_url' => '/join-community',
                    'button_text' => 'Join the ZIPROH Community',
                ],
                [
                    'title' => 'Partner with ZIPROH',
                    'description' => 'Choose this route if your organisation would like to collaborate with ZIPROH, contribute complementary expertise, support a social-value initiative or explore a strategic delivery partnership.',
                    'button_url' => '/partner-with-ziproh',
                    'button_text' => 'Discuss a partnership',
                ],
                [
                    'title' => 'Join Us',
                    'description' => 'Explore current and emerging opportunities across provider support, learning, digital, administration and project delivery.',
                    'button_url' => '/careers',
                    'button_text' => 'View careers',
                ],
                [
                    'title' => 'Become a ZIPROH Associate',
                    'description' => 'For flexible, assignment-based specialist opportunities, visit Become an Associate and complete the associate application form with your CV. Associate submissions route to jobs@ziproh.com.',
                    'button_url' => '/become-associate',
                    'button_text' => 'Become an Associate',
                ],
            ] as $order => $record) {
                $page->items()->create($record + ['display_order' => $order + 1]);
            }
        });
        app(\App\Support\WebsiteSettings::class)->forget();
    }
}
