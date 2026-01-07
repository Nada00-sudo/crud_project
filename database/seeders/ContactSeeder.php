<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contacts')->insert([
            [
                'first_name' => 'John',
                'last_name'  => 'Doe',
                'email'      => 'john.doe@example.com',
                'job_title'  => 'Software Engineer',
                'city'       => 'Casablanca',
                'country'    => 'Morocco',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Sara',
                'last_name'  => 'El Amrani',
                'email'      => 'sara.elamrani@example.com',
                'job_title'  => 'Project Manager',
                'city'       => 'Rabat',
                'country'    => 'Morocco',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Youssef',
                'last_name'  => 'Benali',
                'email'      => 'youssef.benali@example.com',
                'job_title'  => 'UI/UX Designer',
                'city'       => 'Marrakech',
                'country'    => 'Morocco',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
