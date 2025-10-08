---
description: "Task list for Expense Entry, Management, and Reporting"
---

# Tasks: Expense Entry, Management, and Reporting

**Input**: Design documents from `/specs/001-the-user-can/`
**Prerequisites**: plan.md (required), spec.md (user stories), data-model.md, contracts/



## Phase 1: Setup (Shared Infrastructure)

- [x] T001 Create project structure: `src/`, `public/`, `config/`, `tests/`
- [x] T002 Initialize PHP project with Composer and Slim dependencies
- [x] T003 Add Bootstrap 5 to `public/` for UI
- [x] T003a Add Twig and Slim Twig-View for template rendering
- [x] T004 [P] Configure SQLite database and create migration scripts for Expense and Category tables
- [x] T005 [P] Set up PHPUnit for backend tests

---


## Phase 2: Foundational (Blocking Prerequisites)

- [x] T006 Implement base Slim app entrypoint in `public/index.php`
- [x] T007 Implement base routing and error handling in `src/`
- [x] T008 Implement base layout template in `src/views/` using Bootstrap
- [x] T009 [P] Implement database connection and config in `src/lib/`

---


## Phase 3: User Story 1 - Enter and Manage Expenses (P1)

**Goal**: User can add, edit, and delete expenses with all required fields.
**Independent Test**: Enter, edit, and delete expenses; verify list updates.

- [x] T010 [P] Create Expense model in `src/models/Expense.php`
- [x] T011 [P] Create Category model in `src/models/Category.php`
- [x] T012 [P] Implement Expense service for CRUD in `src/services/ExpenseService.php`
- [x] T013 [P] Implement Category service for lookup in `src/services/CategoryService.php`
- [x] T014 Implement Expense controller in `src/controllers/ExpenseController.php`
- [x] T015 Implement Expense routes in Slim app
- [x] T016 Implement Expense form UI in `src/views/expenses/`
- [x] T017 Implement Expense list UI in `src/views/expenses/`
- [x] T018 Implement required field validation and alert for missing fields
- [x] T019 Implement edit/delete UI and logic for expenses
- [x] T020 [P] Seed default "NA" category in database
- [ ] T021 [P] Handle category deletion: assign related expenses to "NA"

---


## Phase 4: User Story 2 - Filter and Sort Expenses (P2)

**Goal**: User can filter expenses by date range and sort by column.
**Independent Test**: Apply filters and sorting; verify displayed list.

- [x] T022 Implement date range filter UI in `src/views/expenses/`
- [x] T023 Implement filter logic in Expense service/controller
- [x] T024 Implement sorting logic and UI (clickable headers)

---


## Phase 5: User Story 3 - View Reports and Charts (P3)

**Goal**: User can view report/chart for date range and export to CSV.
**Independent Test**: Generate report/chart, export CSV, verify output.

- [ ] T025 Implement report endpoint and logic in Expense service/controller
- [x] T026 Implement chart UI in `src/views/reports/` using Chart.js (integrate via CDN or local asset)
- [x] T027 Implement CSV export endpoint and logic
- [x] T025 Implement report endpoint and logic in Expense service/controller
- [x] T028 Implement report UI in `src/views/reports/`

---


## Phase 6: User Story 4 - Manage Expense Categories (P4)

**Goal**: User can create, edit, delete categories and assign to expenses.
**Independent Test**: Manage categories, assign to expenses, verify categorization.

- [ ] T029 Implement Category CRUD endpoints and logic
- [ ] T030 Implement Category management UI in `src/views/categories/`
- [ ] T031 Implement category assignment in Expense form
- [ ] T029 Implement Category CRUD endpoints and logic (next)
- [ ] T030 Implement Category management UI in `src/views/categories/` (next)
- [ ] T031 Implement category assignment in Expense form (next)

---


## Phase 7: Polish & Cross-Cutting Concerns

- [ ] T032 Add accessibility checks (keyboard navigation, screen reader)
- [ ] T033 Add error handling and user-friendly messages throughout
- [ ] T034 Add performance optimizations for large expense lists
- [ ] T035 Add documentation for setup and usage in `quickstart.md`

---

## Dependencies
- Phase 1 and 2 must complete before any user story phase
- User stories are independent but recommended order: P1 → P2 → P3 → P4

## Parallel Execution Examples
- Tasks marked [P] can be done in parallel (e.g., model/service/test for Expense)
- Within each user story, UI and backend logic can be developed in parallel

## Implementation Strategy
- MVP: Complete Phase 1, 2, and User Story 1 (P1)
- Incrementally deliver each additional user story as a complete, testable increment
