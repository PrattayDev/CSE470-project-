# UniNexus — CSE 470 Features 7, 8, and 10

Laravel MVC application for consultation scheduling, meeting minutes and action items, and the CSE 470 individual evaluation rubric.

## Features

- **Feature 7:** Supervisors publish consultation slots; students book a slot with an agenda. Overlapping slots and bookings are rejected.
- **Feature 8:** Supervisors record discussion summaries and individual follow-up items. Team members can track action status and view booked-consultation history.
- **Feature 10:** Supervisors and coordinators record each student's SRS & Sprint (2), MVC Quality (3), and Individual Viva (10) marks. Totals are calculated out of 15, and coordinators can finalize evaluations.

Authentication is available to students, supervisors, and coordinators. Students self-register; supervisors and coordinators are provisioned by an administrator or the seeder.

## Setup

1. Install PHP dependencies with `composer install`.
2. Copy `.env.example` to `.env`, configure a MySQL database, and set `APP_KEY` using `php artisan key:generate`.
3. Run `php artisan migrate --seed`.
4. Install frontend dependencies with `npm install` and compile assets with `npm run build`.
5. Start the application with `php artisan serve`.

The seeded demo accounts use `password123`. They are intended only for local development.

## Tests

Run the Feature 7, 8, and 10 tests with `php artisan test`.
