<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $engineering = Department::firstOrCreate(['name' => 'Engineering']);

        $demoUsers = [
            ['name' => 'Ayu (TA)', 'email' => 'ta@example.com', 'role' => 'ta'],
            ['name' => 'Budi (HR Manager)', 'email' => 'hrmanager@example.com', 'role' => 'hr_manager'],
            ['name' => 'Citra (Hiring Manager)', 'email' => 'hiringmanager@example.com', 'role' => 'hiring_manager'],
            ['name' => 'Dedi (Interviewer)', 'email' => 'interviewer@example.com', 'role' => 'interviewer'],
            ['name' => 'Eka (Department Head)', 'email' => 'depthead@example.com', 'role' => 'department_head'],
            ['name' => 'Fajar (Director)', 'email' => 'director@example.com', 'role' => 'director'],
        ];

        foreach ($demoUsers as $u) {
            User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make('password'),
                    'role_id' => Role::where('slug', $u['role'])->value('id'),
                    'department_id' => $engineering->id,
                    'status' => 'active',
                ]
            );
        }
    }
}
