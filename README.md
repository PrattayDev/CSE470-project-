# UniNexus — Sprint 3: Features 12 & 13 (Md. Siddique Bishwas — ID: `22301762`)

UniNexus is a Laravel 10 MVC application. This branch (`siddique-sprint3`) builds on Siddique's Sprint 1 & 2 features (**F5 & F6**) and implements **Feature 12** and **Feature 13** for Sprint 3:

## 🚀 Sprint 3 Implemented Features
- **Feature 12: Hardware & Lab Equipment Inventory Management** (`LabInventoryController`, `LabEquipment` Model, `resources/views/inventory/index.blade.php`)
  - Maintains the university laboratory hardware catalog (`asset_code`, `equipment_name`, `category`, `total_quantity`, `available_quantity`, `daily_late_fine_bdt`, `condition_status`).
  - Restricts equipment creation and stock/condition updates strictly to `lab_admin` and `coordinator` roles with quantity bound validation (`available_quantity <= total_quantity`).
- **Feature 13: Lab Resource Requisition & Return Penalty Workflow** (`LabInventoryController`, `PenaltyCalculationService`, `EquipmentRequisition` Model)
  - Allows students to request available lab equipment only for their own project team.
  - Uses row-level `DB::transaction` + `lockForUpdate()` when Lab Admins approve/issue equipment (decrementing stock) and process returns (incrementing stock back with single-return protection).
  - Automatically computes overdue return fines via `PenaltyCalculationService::computeLateFine()` (`late_days × daily_late_fine_bdt × quantity`) and supports fine settlement (`payFine`).

## ✅ Previous Sprint 1 & 2 Features Retained
- **Feature 5:** Milestone & Weekly Sprint Planning Module (`SprintController`, `Sprint` & `SprintTask` Models)
- **Feature 6:** Sprint Attainment & Progress Review Workflow (`SprintController::updateTaskStatus`, `SprintController::submitAttainment`)

## Shared Infrastructure Retained
Authentication (`AuthController`), Dashboard (`DashboardController`), MySQL Schema (`database/uninexus_mysql_dump.sql`), and Migrations (`database/migrations/2026_10_15_000001_create_uninexus_all_tables.php`).
