<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Admin',
        //     'email' => 'eagle@network.com',
        // ]);

        $this->call([
            UserSeeder::class,
            ZiprohWaySeeder::class,
            RoadmapSeeder::class,
            OfferServicesSeeder::class,
            InsightsSeeder::class,
            CaseStudySeeder::class,
            HomeSeeder::class,
            AboutSeeder::class,
            ContactSeeder::class,
            CommunitySeeder::class,
            PartnershipSeeder::class,
            CareersSeeder::class,
            CareerApplicationSeeder::class,
            AssociateSeeder::class,
            PrivacyPolicySeeder::class,
            TermsAndConditionsSeeder::class,
            AccessibilitySeeder::class,
            GeneralSettingsSeeder::class,
        ]);
    }
}
