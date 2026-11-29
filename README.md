# UniNexus — Sprint 2: Feature 15 & Feature 16 (Rownak Jahan — ID: `23101159`)

UniNexus is a Laravel 10 MVC application. This branch (`rownak-sprint2`) builds on Rownak's Sprint 1 feature (**F9**) and implements **Feature 15** and **Feature 16** for Sprint 2:

## 🚀 Sprint 2 Implemented Features
- **Feature 15: Automated Notification & Deadline Reminder System** (`NotificationController`, `SendDeadlineRemindersCommand`, `SystemNotification` Model, `resources/views/notifications/index.blade.php`)
  - Automatically dispatches sprint deadline and overdue action-item reminders via controller checks and the scheduled daily Artisan command (`uninexus:send-deadline-reminders`).
  - Supports targeted role/section cohort broadcasts for Supervisors & Coordinators, personal unread notification counters, and single/bulk mark-as-read actions.
- **Feature 16: Project Showcase & Digital Archive Repository** (`ArchiveController`, `ProjectArchive` Model, `resources/views/archive/index.blade.php`)
  - Searchable past-semester project showcase with weighted relevance ranking across title, keywords, tech stack, and abstract, plus semester filtering.
  - Supports publishing new showcase entries, Featured Best Project Awards, and one-click auto-archiving of approved active teams.

## ✅ Previous Sprint 1 Feature Retained
- **Feature 9:** Document Version Control & SRS/Report Submission Portal (`DocumentVersionController`, `DocumentSubmission` Model)

## Shared Infrastructure Retained
Authentication (`AuthController`), Dashboard (`DashboardController`), MySQL Schema (`database/uninexus_mysql_dump.sql`), and Migrations (`database/migrations/2026_10_15_000001_create_uninexus_all_tables.php`).
