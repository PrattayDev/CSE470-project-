# UniNexus — Sprint 3: Feature 17 (Rownak Jahan — ID: `23101159`)

UniNexus is a Laravel 10 MVC application. This branch (`rownak-sprint3`) builds on Rownak's Sprint 1 & Sprint 2 features (**F9, F15 & F16**) and implements **Feature 17** for Sprint 3:

## 🚀 Sprint 3 Implemented Feature
- **Feature 17: Plagiarism & AI-Disclosure Compliance Tracker** (`ComplianceController`, `ComplianceDisclosure` Model, `resources/views/compliance/index.blade.php`)
  - Mandatory CSE 470 Rule Book Section 8.1 AI-use, influenced modules, third-party package disclosure, and student ownership certification workflow.
  - Automated `composer.json` dependency & AI-usage explanation audit scoring (`compliance_audit_score`), paired with corpus overlap/plagiarism scanning (`TopicSimilarityService`).
  - Role-restricted access: team members submit disclosures for their own team, while assigned Supervisors and the Course Coordinator audit and verify compliance records.

## ✅ Previous Sprint 1 & 2 Features Retained
- **Feature 9:** Document Version Control & SRS/Report Submission Portal (`DocumentVersionController`, `DocumentSubmission` Model)
- **Feature 15:** Automated Notification & Deadline Reminder System (`NotificationController`, `SendDeadlineRemindersCommand`, `SystemNotification` Model)
- **Feature 16:** Project Showcase & Digital Archive Repository (`ArchiveController`, `ProjectArchive` Model)

## Shared Infrastructure Retained
Authentication (`AuthController`), Dashboard (`DashboardController`), MySQL Schema (`database/uninexus_mysql_dump.sql`), and Migrations (`database/migrations/2026_10_15_000001_create_uninexus_all_tables.php`).
