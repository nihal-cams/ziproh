<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@ziproh.com'
            ],
            [
                'name' => 'admin',
                'status' => Status::ACTIVE->value,
                'password' => Hash::make('Ziproh@123'),
            ]
        );
    }
}
