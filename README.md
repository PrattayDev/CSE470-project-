# UniNexus — Sprint 4: Feature 18 (Rownak Jahan — ID: `23101159`)

UniNexus is a Laravel 10 MVC application. This branch (`rownak-sprint4`) builds on Rownak's Sprint 1–3 features (**F9, F15, F16 & F17**) and completes Module 2 by implementing **Feature 18** for Sprint 4:

## 🚀 Sprint 4 Implemented Feature
- **Feature 18: Group Dispute & Scope Change Request Module** (`ScopeDisputeController`, `ScopeChangeRequest` Model, `resources/views/disputes/index.blade.php`)
  - Enables student team members to file formal mid-semester `feature_change`, `member_dispute`, or `stack_adjustment` requests with team-ownership verification.
  - Enforces role-scoped visibility (students see their own team's tickets, supervisors see their supervised teams' tickets, and the Course Coordinator oversees all requests).
  - Provides Coordinator-only resolution (`under_review`, `approved`, `rejected`) where approving a `feature_change` or `stack_adjustment` automatically updates the team's approved `Proposal` features or `Team` tech stack.

## ✅ Previous Sprint 1–3 Features Retained (Full Module 2)
- **Feature 9:** Document Version Control & SRS/Report Submission Portal (`DocumentVersionController`, `DocumentSubmission` Model)
- **Feature 15:** Automated Notification & Deadline Reminder System (`NotificationController`, `SendDeadlineRemindersCommand`, `SystemNotification` Model)
- **Feature 16:** Project Showcase & Digital Archive Repository (`ArchiveController`, `ProjectArchive` Model)
- **Feature 17:** Plagiarism & AI-Disclosure Compliance Tracker (`ComplianceController`, `ComplianceDisclosure` Model)

## Shared Infrastructure Retained
Authentication (`AuthController`), Dashboard (`DashboardController`), MySQL Schema (`database/uninexus_mysql_dump.sql`), and Migrations (`database/migrations/2026_10_15_000001_create_uninexus_all_tables.php`).
