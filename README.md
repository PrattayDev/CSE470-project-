# UniNexus — Sprint 3: Feature 4 (Prattay Dev Burman — ID: `23101048`)

UniNexus is a Laravel 10 MVC application. This branch (`prattay-sprint3`) builds on Prattay's Sprint 1 & Sprint 2 features (**F1, F2 & F3**) and implements **Feature 4** for Sprint 3:

## 🚀 Sprint 3 Implemented Feature
- **Feature 4: Duplicate Topic & Title Similarity Checker** (`TopicSimilarityService`, `ProposalBiddingController::checkSimilarity`, `tests/Unit/TopicSimilarityServiceTest.php`)
  - Computes Jaccard & Token Overlap Similarity against both current-semester proposals (`proposals`) and past-semester project archives (`project_archives`).
  - Provides a standalone **Pre-Submission Similarity Check** (`POST /proposals/check-similarity`) returning similarity percentage, risk band (`low` / `moderate` / `high`), top 3 closest matches, and overlapping keywords before submitting a bid.
  - Includes unit test coverage in `tests/Unit/TopicSimilarityServiceTest.php`.

## ✅ Previous Sprint 1 & 2 Features Retained
- **Feature 1:** Multi-Role Academic Profile & Skill Matrix Management (`ProfileSkillController`)
- **Feature 2:** Smart Team Formation & Teammate Finder (`TeamFormationController`)
- **Feature 3:** Supervisor Quota & Topic Proposal Bidding System (`ProposalBiddingController`)

## Shared Infrastructure Retained
Authentication (`AuthController`), Dashboard (`DashboardController`), MySQL Schema (`database/uninexus_mysql_dump.sql`), and Migrations (`database/migrations/2026_10_15_000001_create_uninexus_all_tables.php`).
