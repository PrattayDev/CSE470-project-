# UniNexus — Assigned Sprint Features

UniNexus is a Laravel 10 MVC application scoped here to Features 7, 8, 10, 11, and 14.

## Feature 7

- Supervisors publish consultation slots; coordinators can publish slots for a supervisor.
- The app rejects overlapping slots for the same supervisor or room/meeting link.
- Students can book an available slot for a team they belong to. A team cannot book an occupied slot or hold multiple upcoming slots with the same supervisor.
- Students can cancel their own team's booking; supervisors can cancel bookings on their own slots; coordinators can cancel any booking.
- Users must sign in, and role middleware restricts slot publishing and booking actions.

## Feature 8

- Supervisors and coordinators can save meeting summaries for booked consultations.
- Students on the booked team and the slot's supervisor can create and track action items.
- Action item states are `pending`, `in_progress`, and `resolved`.

## Feature 11

- Students can evaluate other students in their team once per teammate.
- Coding contribution, sprint reliability, and documentation contribution are each rated from 1 to 10.
- Each teammate's received score is averaged equally across the three criteria, then normalized to a team percentage. Members without submitted ratings show as awaiting evaluations.
- Only current student teammates may submit evaluations; self-evaluations and duplicate submissions are rejected.

## Feature 14

- Coordinators schedule team defenses and select one or more supervisor/coordinator panel members.
- Each schedule records a room and external examiner name/email.
- Overlapping room, faculty-panel, and external-examiner assignments are rejected. Back-to-back schedules are allowed.
- Authenticated users can view the schedule; only coordinators can create one.

## Feature 10

- Supervisors and coordinators can submit and update per-student grades for the official 2 + 3 + 10 rubric.
- Totals are calculated and stored out of 15; coordinators can finalize and lock a grade.
- Students can see their own results; faculty can see all recorded evaluations.

## Shared infrastructure

Authentication and the shared Blade layout are retained. The application data model includes:

- `users`: login identity and role
- `teams` and `team_members`: team membership and eligibility
- `consultation_slots`, `meeting_minutes`, and `action_items`: consultations and follow-ups
- `peer_evaluations`: one evaluation per team/evaluator/evaluatee
- `defense_schedules` and `defense_schedule_panel_members`: defense appointments and faculty panels

Team formation is not included. The seed data creates one sample student, supervisor, coordinator, team, and membership.

## Local setup

1. Install PHP dependencies with `composer install` and configure `.env` for a disposable MySQL database.
2. Install the stylesheet build dependency and regenerate the CSS when needed:

   ```sh
   npm install
   npm run build
   ```

3. Generate an application key:

   ```sh
   php artisan key:generate
   ```

4. Create the schema and sample accounts:

   ```sh
   php artisan migrate:fresh --seed
   ```

   `migrate:fresh` drops all tables in the configured database. Use only a new or disposable database.

5. Start Laravel:

   ```sh
   php artisan serve
   ```

### Seed accounts

All seed accounts use the password `password123`:

| Role | Email |
|---|---|
| Student | `student.f7@uninexus.test` |
| Supervisor | `supervisor.f7@uninexus.test` |
| Coordinator | `coordinator.f7@uninexus.test` |

The sample student is a member of the seeded sample team. Seeding is safe to rerun: it creates missing accounts/team membership and resets the demo-account passwords to `password123`.

## Verification

The automated tests use an in-memory SQLite database and cover the implemented consultation, minutes/action-item, peer-evaluation, and defense-scheduling flows:

```sh
php artisan test
```
