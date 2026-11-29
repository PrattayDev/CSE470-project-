# UniNexus — Sprint 2: Feature 3 (Prattay Dev Burman — ID: `23101048`)

UniNexus is a Laravel 10 MVC application. This branch (`prattay-sprint2`) builds on Prattay's Sprint 1 features (**F1 & F2**) and implements **Feature 3** for Sprint 2:

## 🚀 Sprint 2 Implemented Feature
- **Feature 3: Supervisor Quota & Topic Proposal Bidding System** (`ProposalBiddingController`, `Proposal` Model, `resources/views/proposals/index.blade.php`)
  - Enforces supervisor group quota limits (reserving capacity for both approved teams and pending/revision-required bids with row-level `lockForUpdate` transactions).
  - Validates CSE 470 MVC stack compliance (Laravel/PHP + Blade/MVC + MySQL) and requires exactly 20 substantive features per proposal.
  - Prevents duplicate active bids per team and allows Supervisors/Coordinators to approve, request revision, or reject proposals with feedback.

## ✅ Previous Sprint 1 Features Retained
- **Feature 1:** Multi-Role Academic Profile & Skill Matrix Management (`ProfileSkillController`)
- **Feature 2:** Smart Team Formation & Teammate Finder (`TeamFormationController`)

## Shared Infrastructure Retained
Authentication (`AuthController`), Dashboard (`DashboardController`), MySQL Schema (`database/uninexus_mysql_dump.sql`), and Migrations (`database/migrations/2026_10_15_000001_create_uninexus_all_tables.php`).
