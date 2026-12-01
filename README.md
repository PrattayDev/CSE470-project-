# UniNexus — Sprint 2: Feature 6 (Md. Siddique Bishwas — ID: `22301762`)

UniNexus is a Laravel 10 MVC application. This branch (`siddique-sprint2`) builds on Siddique's Sprint 1 feature (**F5**) and delivers **Feature 6** for Sprint 2:

## 🚀 Sprint 2 Implemented Feature
- **Feature 6: Sprint Attainment & Progress Review Workflow** (`SprintController::updateTaskStatus`, `SprintController::submitAttainment`, `SprintController::recalculateSprintAttainment`, `resources/views/sprints/index.blade.php`)
  - Enforces team and task-assignee ownership rules when updating sprint task status and Git commit hashes.
  - Automatically recalculates each sprint's `attainment_percentage` whenever tasks are added or updated.
  - Provides the Friday Sprint Attainment & Progress Review workflow with PR/commit URL validation, blocker reporting, demo video links, and supervisor review/remarks controls (restricting `reviewed` status and remarks to Supervisors/Coordinators).

## ✅ Previous Sprint 1 Feature Retained
- **Feature 5:** Milestone & Weekly Sprint Planning Module (`SprintController`, `Sprint` & `SprintTask` Models)

## Shared Infrastructure Retained
Authentication (`AuthController`), Dashboard (`DashboardController`), MySQL Schema (`database/uninexus_mysql_dump.sql`), and Migrations (`database/migrations/2026_10_15_000001_create_uninexus_all_tables.php`).
