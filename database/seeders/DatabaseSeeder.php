<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $password = Hash::make('password123');

        $accounts = [
            [
                'student_or_faculty_id' => 'F7-STUDENT-01',
                'name' => 'Samara Shahjeen Huq',
                'email' => 'samara.shahjeen.huq@g.bracu.ac.bd',
                'role' => 'student',
                'legacy_email' => 'student.f7@uninexus.test',
            ],
            [
                'student_or_faculty_id' => 'F7-STUDENT-02',
                'name' => 'Prattay Dev Burman',
                'email' => 'prattay.dev.burman@g.bracu.ac.bd',
                'role' => 'student',
            ],
            [
                'student_or_faculty_id' => 'F7-STUDENT-03',
                'name' => 'Rownak Jahan',
                'email' => 'rownak.jahan@g.bracu.ac.bd',
                'role' => 'student',
            ],
            [
                'student_or_faculty_id' => 'F7-STUDENT-04',
                'name' => 'Md Siddique Biswas',
                'email' => 'md.siddique.biswas@g.bracu.ac.bd',
                'role' => 'student',
            ],
            [
                'student_or_faculty_id' => 'F7-SUPERVISOR-01',
                'name' => 'Supervisor',
                'email' => 'supervisor.f7@uninexus.test',
                'role' => 'supervisor',
            ],
            [
                'student_or_faculty_id' => 'F7-COORDINATOR-01',
                'name' => 'Coordinator',
                'email' => 'coordinator.f7@uninexus.test',
                'role' => 'coordinator',
            ],
        ];

        DB::transaction(function () use ($accounts, $now, $password): void {

            // Create users
            foreach ($accounts as $account) {

                $legacyEmail = $account['legacy_email'] ?? null;
                unset($account['legacy_email']);

                $attributes = array_merge($account, [
                    'password' => $password,
                    'updated_at' => $now,
                ]);

                $existingUserId = DB::table('users')
                    ->where('email', $account['email'])
                    ->value('id');

                if (! $existingUserId && $legacyEmail) {
                    $existingUserId = DB::table('users')
                        ->where('email', $legacyEmail)
                        ->value('id');
                }

                if ($existingUserId) {
                    DB::table('users')
                        ->where('id', $existingUserId)
                        ->update($attributes);
                } else {
                    DB::table('users')
                        ->insert($attributes + ['created_at' => $now]);
                }
            }


            // Get student IDs
            $studentEmails = array_column(
                array_filter(
                    $accounts,
                    fn (array $account): bool => $account['role'] === 'student'
                ),
                'email'
            );

            $studentIds = DB::table('users')
                ->whereIn('email', $studentEmails)
                ->pluck('id');


            // Create UniNexus Team
            $teamName = 'UniNexus Team';

            $teamAttributes = [
                'group_name' => $teamName,
                'updated_at' => $now,
            ];

            if (Schema::hasColumn('teams', 'section')) {
                $teamAttributes['section'] = '09';
            }

            if (Schema::hasColumn('teams', 'leader_id')) {
                $leaderId = DB::table('users')
                    ->where('email', 'samara.shahjeen.huq@g.bracu.ac.bd')
                    ->value('id');

                $teamAttributes['leader_id'] = $leaderId;
            }

            if (Schema::hasColumn('teams', 'status')) {
                $teamAttributes['status'] = 'forming';
            }

            if (Schema::hasColumn('teams', 'preferred_stack')) {
                $teamAttributes['preferred_stack'] = 'Laravel MVC + MySQL';
            }


            $teamId = DB::table('teams')
                ->where('group_name', $teamName)
                ->value('id');


            if ($teamId) {
                DB::table('teams')
                    ->where('id', $teamId)
                    ->update($teamAttributes);
            } else {
                $teamId = DB::table('teams')
                    ->insertGetId($teamAttributes + [
                        'created_at' => $now
                    ]);
            }


            // Add students to UniNexus Team
            foreach ($studentIds as $studentId) {
                DB::table('team_members')->updateOrInsert(
                    [
                        'team_id' => $teamId,
                        'student_id' => $studentId
                    ],
                    [
                        'student_id' => $studentId
                    ]
                );
            }


            // Create CodeX Team for Sprint 4 conflict testing
            DB::table('teams')->updateOrInsert(
                [
                    'group_name' => 'CodeX Team'
                ],
                [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

        });
    }
}