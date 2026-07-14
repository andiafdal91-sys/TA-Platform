<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Talent Acquisition', 'slug' => 'ta'],
            ['name' => 'HR Manager', 'slug' => 'hr_manager'],
            ['name' => 'Hiring Manager', 'slug' => 'hiring_manager'],
            ['name' => 'Interviewer', 'slug' => 'interviewer'],
            ['name' => 'Department Head', 'slug' => 'department_head'],
            ['name' => 'Director', 'slug' => 'director'],
        ] as $role) {
            Role::firstOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
