# UniNexus — Smart University Thesis, Project & Lab Resource Management System
**Course:** CSE 470 (Software Engineering) | **Section:** 09 | **Group:** Group 3  
**Architecture:** Strict Model-View-Controller (MVC) using **Laravel 10 (PHP 8.2) + Blade + MySQL**

---

## 👥 Group 3 Members & Complete 20 Substantive Features (Integrated on `main`)
*(Mandatory Login, Logout, and Student Registration are implemented in `AuthController` and excluded from the 20-feature count per CSE 470 Rule Book).*

1. **Prattay Dev Burman** (ID: `23101048`) — *Module 1 (Features F1, F2, F3, F4, F20):*
   - **F1:** Multi-Role Academic Profile & Skill Matrix (`ProfileSkillController`)
   - **F2:** Smart Team Formation & Teammate Finder (`TeamFormationController`)
   - **F3:** Supervisor Quota & Topic Proposal Bidding (`ProposalBiddingController`)
   - **F4:** Duplicate Topic & Title Similarity Checker (`TopicSimilarityService`)
   - **F20:** Coordinator Analytics & Cohort Performance Dashboard (`AnalyticsController`)

2. **Rownak Jahan** (ID: `23101159`) — *Module 2 (Features F9, F15, F16, F17, F18):*
   - **F9:** Document Version Control & SRS/Report Submission Portal (`DocumentVersionController`)
   - **F15:** Automated Notification & Deadline Reminder System (`NotificationController`, `SendDeadlineRemindersCommand`)
   - **F16:** Project Showcase & Digital Archive Repository (`ArchiveController`)
   - **F17:** Plagiarism & AI-Disclosure Compliance Tracker (`ComplianceController`)
   - **F18:** Group Dispute & Scope Change Request Module (`ScopeDisputeController`)

3. **Samara Shahjeen Huq** (ID: `23301214`) — *Module 3 (Features F7, F8, F10, F11, F14):*
   - **F7:** Consultation Slot Booking & Meeting Scheduler (`ConsultationController`)
   - **F8:** Meeting Minutes & Action Item Tracker (`ConsultationController`, `MeetingMinute`, `ActionItem`)
   - **F10:** Rubric-Based Evaluation & Individual Viva Grading System (`EvaluationController`, `GradingCalculationService`)
   - **F11:** Peer Evaluation & Contribution Weightage Calculator (`PeerEvaluationController`, `PeerEvaluation`)
   - **F14:** Defense/Viva Room & Panel Scheduling Engine (`DefenseScheduleController`, `DefenseSchedule`)

4. **Md. Siddique Bishwas** (ID: `22301762`) — *Module 4 (Features F5, F6, F12, F13, F19):*
   - **F5:** Milestone & Weekly Sprint Planning Module (`SprintController`)
   - **F6:** Sprint Attainment & Progress Review Workflow (`SprintController`)
   - **F12:** Hardware & Lab Equipment Inventory Management (`LabInventoryController`)
   - **F13:** Lab Resource Requisition & Return Penalty Workflow (`LabInventoryController`, `PenaltyCalculationService`)
   - **F19:** Automated Certificate & Clearance Sheet Generator (`ClearanceController`, `PenaltyCalculationService`)

---

## ⚙️ Local Setup & Verification

1. Copy `.env.example` to `.env`, configure your MySQL database (`uninexus_cse470`), and install dependencies:
   ```sh
   composer install
   npm install && npm run build
   php artisan key:generate
   ```
2. Run database migrations & seed demo accounts (or import `database/uninexus_mysql_dump.sql`):
   ```sh
   php artisan migrate --seed
   ```
3. Start the Laravel server:
   ```sh
   php artisan serve
   ```
4. Run the full automated test suite:
   ```sh
   php artisan test
   ```

### Demo Accounts (Password: `password123`)
| Role | Email |
|---|---|
| Student (Prattay) | `prattay.dev.burman@g.bracu.ac.bd` |
| Student (Rownak) | `rownak.jahan@g.bracu.ac.bd` |
| Student (Samara) | `samara.shahjeen.huq@g.bracu.ac.bd` |
| Student (Siddique) | `siddique.bishwas@g.bracu.ac.bd` |
| Supervisor | `faculty.cse470@bracu.ac.bd` |
| Lab Admin | `labadmin@bracu.ac.bd` |
| Coordinator | `coordinator.cse470@bracu.ac.bd` |
