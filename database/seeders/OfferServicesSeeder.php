<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class OfferServicesSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            OfferSeeder::class,
            QualityComplianceSeeder::class,
            AcademySeeder::class,
            ComplianceCentreSeeder::class,
            DigitalTransformationSeeder::class,
        ]);
    }
}
