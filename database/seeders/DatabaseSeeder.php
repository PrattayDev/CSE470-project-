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
            // UniNexus Team students
            [
                'student_or_faculty_id' => 'F7-STUDENT-01',
                'name' => 'Samara Shahjeen Huq',
                'email' => 'samara.shahjeen.huq@g.bracu.ac.bd',
                'role' => 'student',
                'legacy_email' => 'student.f7@uninexus.test',
                'team' => 'UniNexus Team',
            ],
            [
                'student_or_faculty_id' => 'F7-STUDENT-02',
                'name' => 'Prattay Dev Burman',
                'email' => 'prattay.dev.burman@g.bracu.ac.bd',
                'role' => 'student',
                'team' => 'UniNexus Team',
            ],
            [
                'student_or_faculty_id' => 'F7-STUDENT-03',
                'name' => 'Rownak Jahan',
                'email' => 'rownak.jahan@g.bracu.ac.bd',
                'role' => 'student',
                'team' => 'UniNexus Team',
            ],
            [
                'student_or_faculty_id' => 'F7-STUDENT-04',
                'name' => 'Md Siddique Biswas',
                'email' => 'md.siddique.biswas@g.bracu.ac.bd',
                'role' => 'student',
                'team' => 'UniNexus Team',
            ],

            // CodeX Team students
            [
                'student_or_faculty_id' => 'CX-STUDENT-01',
                'name' => 'Arafat Hossain',
                'email' => 'arafat.hossain@g.bracu.ac.bd',
                'role' => 'student',
                'team' => 'CodeX Team',
            ],
            [
                'student_or_faculty_id' => 'CX-STUDENT-02',
                'name' => 'Nusrat Jahan',
                'email' => 'nusrat.jahan@g.bracu.ac.bd',
                'role' => 'student',
                'team' => 'CodeX Team',
            ],
            [
                'student_or_faculty_id' => 'CX-STUDENT-03',
                'name' => 'Tanvir Ahmed',
                'email' => 'tanvir.ahmed@g.bracu.ac.bd',
                'role' => 'student',
                'team' => 'CodeX Team',
            ],

            // Faculty & Admin accounts (matching login page demo accounts)
            [
                'student_or_faculty_id' => 'F7-SUPERVISOR-01',
                'name' => 'Supervisor',
                'email' => 'faculty.cse470@bracu.ac.bd',
                'role' => 'supervisor',
                'legacy_email' => 'supervisor.f7@uninexus.test',
            ],
            [
                'student_or_faculty_id' => 'F7-LABADMIN-01',
                'name' => 'Lab Admin',
                'email' => 'labadmin@bracu.ac.bd',
                'role' => 'lab_admin',
            ],
            [
                'student_or_faculty_id' => 'F7-COORDINATOR-01',
                'name' => 'Coordinator',
                'email' => 'coordinator.cse470@bracu.ac.bd',
                'role' => 'coordinator',
                'legacy_email' => 'coordinator.f7@uninexus.test',
            ],
        ];

        DB::transaction(function () use ($accounts, $now, $password): void {
            // Create or update users
            foreach ($accounts as $account) {
                $legacyEmail = $account['legacy_email'] ?? null;
                unset($account['legacy_email'], $account['team']);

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

            // Create UniNexus Team
            $uniNexusTeamName = 'UniNexus Team';
            $uniNexusAttributes = [
                'group_name' => $uniNexusTeamName,
                'updated_at' => $now,
            ];

            if (Schema::hasColumn('teams', 'section')) {
                $uniNexusAttributes['section'] = '09';
            }

            if (Schema::hasColumn('teams', 'leader_id')) {
                $uniNexusAttributes['leader_id'] = DB::table('users')
                    ->where('email', 'samara.shahjeen.huq@g.bracu.ac.bd')
                    ->value('id');
            }

            if (Schema::hasColumn('teams', 'status')) {
                $uniNexusAttributes['status'] = 'forming';
            }

            if (Schema::hasColumn('teams', 'preferred_stack')) {
                $uniNexusAttributes['preferred_stack'] = 'Laravel MVC + MySQL';
            }

            $uniNexusTeamId = DB::table('teams')
                ->where('group_name', $uniNexusTeamName)
                ->value('id');

            if ($uniNexusTeamId) {
                DB::table('teams')
                    ->where('id', $uniNexusTeamId)
                    ->update($uniNexusAttributes);
            } else {
                $uniNexusTeamId = DB::table('teams')
                    ->insertGetId($uniNexusAttributes + ['created_at' => $now]);
            }

            // Create CodeX Team for Sprint 4 conflict testing
            $codexTeamName = 'CodeX Team';
            $codexAttributes = [
                'group_name' => $codexTeamName,
                'updated_at' => $now,
            ];

            if (Schema::hasColumn('teams', 'section')) {
                $codexAttributes['section'] = '09';
            }

            if (Schema::hasColumn('teams', 'leader_id')) {
                $codexAttributes['leader_id'] = DB::table('users')
                    ->where('email', 'arafat.hossain@g.bracu.ac.bd')
                    ->value('id');
            }

            if (Schema::hasColumn('teams', 'status')) {
                $codexAttributes['status'] = 'forming';
            }

            if (Schema::hasColumn('teams', 'preferred_stack')) {
                $codexAttributes['preferred_stack'] = 'Laravel MVC + MySQL';
            }

            $codexTeamId = DB::table('teams')
                ->where('group_name', $codexTeamName)
                ->value('id');

            if ($codexTeamId) {
                DB::table('teams')
                    ->where('id', $codexTeamId)
                    ->update($codexAttributes);
            } else {
                $codexTeamId = DB::table('teams')
                    ->insertGetId($codexAttributes + ['created_at' => $now]);
            }

            $teamIdsByName = [
                $uniNexusTeamName => $uniNexusTeamId,
                $codexTeamName => $codexTeamId,
            ];

            // Attach students to their respective teams
            foreach ($accounts as $account) {
                if ($account['role'] !== 'student' || empty($account['team'])) {
                    continue;
                }

                $studentId = DB::table('users')
                    ->where('email', $account['email'])
                    ->value('id');

                $teamId = $teamIdsByName[$account['team']] ?? null;

                if ($studentId && $teamId) {
                    DB::table('team_members')->updateOrInsert(
                        [
                            'team_id' => $teamId,
                            'student_id' => $studentId,
                        ],
                        [
                            'student_id' => $studentId,
                        ]
                    );
                }
            }
        });
    }
}