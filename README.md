# UniNexus — Sprint 4: Feature 19 (Md. Siddique Bishwas — ID: `22301762`)

UniNexus is a Laravel 10 MVC application. This branch (`siddique-sprint4`) builds on Siddique's Sprint 1–3 features (**F5, F6, F12 & F13**) and implements **Feature 19** for Sprint 4:

## 🚀 Sprint 4 Implemented Feature
- **Feature 19: Automated Certificate & Clearance Sheet Generator** (`ClearanceController`, `ClearanceCertificate` Model, `PenaltyCalculationService::verifyTeamClearanceEligibility`, `resources/views/clearance/index.blade.php`, `resources/views/clearance/print.blade.php`)
  - Automatically verifies all 3 clearance eligibility gates before issuance: 0 unreturned lab equipment items, 0.00 BDT outstanding fines, and an approved SRS document.
  - Blocks ineligible teams and restricts certificate generation to `lab_admin`, `coordinator`, and the team's assigned `supervisor`.
  - Issues a unique serial (`BRACU-CSE470-YYYY-GRP{id}-...`), marks the team status as `cleared`, and provides a printable certificate sheet accessible only to authorized team members, team supervisor, lab admin, and coordinator.

## ✅ Previous Sprint 1–3 Features Retained
- **Feature 5:** Milestone & Weekly Sprint Planning Module (`SprintController`, `Sprint` & `SprintTask` Models)
- **Feature 6:** Sprint Attainment & Progress Review Workflow (`SprintController::updateTaskStatus`, `SprintController::submitAttainment`)
- **Feature 12:** Hardware & Lab Equipment Inventory Management (`LabInventoryController`, `LabEquipment` Model)
- **Feature 13:** Lab Resource Requisition & Return Penalty Workflow (`LabInventoryController`, `PenaltyCalculationService`, `EquipmentRequisition` Model)

## Shared Infrastructure Retained
Authentication (`AuthController`), Dashboard (`DashboardController`), MySQL Schema (`database/uninexus_mysql_dump.sql`), and Migrations (`database/migrations/2026_10_15_000001_create_uninexus_all_tables.php`).
