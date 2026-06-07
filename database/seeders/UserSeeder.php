<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ADMIN — TechSoft Pvt Ltd
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@techsoft.com',
            'password' => bcrypt('password'),
            'company_id' => 1,
            'role' => 'admin'
        ]);

        // MANAGER — TechSoft Pvt Ltd
        User::create([
            'name' => 'Project Manager',
            'email' => 'manager@techsoft.com',
            'password' => bcrypt('password'),
            'company_id' => 1,
            'role' => 'project_manager'
        ]);

        // EMPLOYEES — TechSoft Pvt Ltd
        User::create([
            'name' => 'Employee One',
            'email' => 'employee1@techsoft.com',
            'password' => bcrypt('password'),
            'company_id' => 1,
            'role' => 'employee'
        ]);

        User::create([
            'name' => 'Employee Two',
            'email' => 'employee2@techsoft.com',
            'password' => bcrypt('password'),
            'company_id' => 1,
            'role' => 'employee'

        ]);

        // ADMIN — Company 2
        User::create([
            'name' => 'Second Admin',
            'email' => 'admin@innovate.com',
            'password' => bcrypt('password'),
            'company_id' => 2,
            'role' => 'admin'
        ]);
    }
}
