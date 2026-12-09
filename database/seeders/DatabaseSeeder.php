<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id' => 1,
                'student_or_faculty_id' => 'CSE470-STU-01',
                'name' => 'Project Student',
                'email' => 'student@example.test',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'section' => '09',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'student_or_faculty_id' => 'CSE470-SUP-01',
                'name' => 'Project Supervisor',
                'email' => 'supervisor@example.test',
                'password' => Hash::make('password123'),
                'role' => 'supervisor',
                'section' => '09',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'student_or_faculty_id' => 'CSE470-COORD-01',
                'name' => 'Course Coordinator',
                'email' => 'coordinator@example.test',
                'password' => Hash::make('password123'),
                'role' => 'coordinator',
                'section' => '09',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('teams')->insert([
            'id' => 1,
            'group_name' => 'CSE 470 Project Team',
            'section' => '09',
            'leader_id' => 1,
            'supervisor_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('team_members')->insert([
            'team_id' => 1,
            'student_id' => 1,
            'joined_at' => now(),
        ]);
    }
}
