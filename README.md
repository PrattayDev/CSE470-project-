# UniNexus — Sprint 4: Feature 20 (Prattay Dev Burman — ID: `23101048`)

UniNexus is a Laravel 10 MVC application. This branch (`prattay-sprint4`) builds on Prattay's Sprint 1–3 features (**F1, F2, F3 & F4**) and completes Module 1 by implementing **Feature 20** for Sprint 4:

## 🚀 Sprint 4 Implemented Feature
- **Feature 20: Coordinator Analytics & Cohort Performance Dashboard** (`AnalyticsController`, `resources/views/analytics/index.blade.php`)
  - Restricted strictly to the **Course Coordinator** (`role:coordinator` middleware + controller RBAC guard).
  - Aggregates real-time cohort metrics with section filtering: active sprint attainment percentage (excluding unstarted planned sprints), average sprint velocity (completed tasks per active sprint), average 15-mark rubric score, approved proposal counts, and active lab hardware loan counts.
  - Visualizes cohort trends using **Chart.js** bar & doughnut charts (Sprint Attainment Trend & Lab Hardware Requisition Breakdown), plus Sprint Velocity and Proposal Similarity Audit tables.

## ✅ Previous Sprint 1–3 Features Retained (Full Module 1)
- **Feature 1:** Multi-Role Academic Profile & Skill Matrix Management (`ProfileSkillController`)
- **Feature 2:** Smart Team Formation & Teammate Finder (`TeamFormationController`)
- **Feature 3:** Supervisor Quota & Topic Proposal Bidding System (`ProposalBiddingController`)
- **Feature 4:** Duplicate Topic & Title Similarity Checker (`TopicSimilarityService`, `tests/Unit/TopicSimilarityServiceTest.php`)

## Shared Infrastructure Retained
Authentication (`AuthController`), Dashboard (`DashboardController`), MySQL Schema (`database/uninexus_mysql_dump.sql`), and Migrations (`database/migrations/2026_10_15_000001_create_uninexus_all_tables.php`).
