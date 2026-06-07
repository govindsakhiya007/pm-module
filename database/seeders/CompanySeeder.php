<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Company;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::create([
            'name' => 'TechSoft Pvt Ltd',
            'email' => 'info@techsoft.com',
            'phone' => '9876543210',
            'address' => 'Ahmedabad, Gujarat'
        ]);

        Company::create([
            'name' => 'Innovate Solutions',
            'email' => 'contact@innovate.com',
            'phone' => '9123456789',
            'address' => 'Rajkot, Gujarat'
        ]);
    }
}
