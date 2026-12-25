# Hostel Management System (University of Chakwal - Group 4)

A complete, offline-ready PHP 8.x + MySQL 8+ web application implementing the IEEE 830 Software Requirements Specification (SRS) for the **Hostel Management System** using a 3-tier MVC architecture and real implementations of Singleton, Factory, Observer, Strategy, and DAO design patterns.

---

## 1. Requirements
- **XAMPP** (Apache + PHP 8.1+ with `pdo_mysql` + MySQL 8.0+)
- Modern web browser (Chrome 110+, Firefox 110+, Edge)

## 2. Installation Steps (3 Steps)
1. Copy the `hostel/` folder into XAMPP's `htdocs/` directory (`C:\xampp\htdocs\hostel`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/hostel/setup.php` in your browser once to create `hostel_db`, import `database/schema.sql`, seed demo data, and write `storage/installed.lock`. Then click **Proceed to Login** (`http://localhost/hostel/index.php?r=auth/login`).

## 3. Demo Credentials
| Role | Username | Password |
|---|---|---|
| Hostel Administrator | `admin` | `Admin@123` |
| Hostel Warden | `warden` | `Warden@123` |
| Accounts / Fee Office | `accounts` | `Accounts@123` |
| Security / Gate Staff | `security` | `Security@123` |
| Resident Students | `student1` .. `student5` | `Student@123` |

## 4. Folder Map
- `index.php` — Front controller, security headers, autoloader, Observer wiring, error handler
- `setup.php` — One-time installer, schema runner, seed loader, lock creator
- `config/config.php` — DB credentials, `BASE_URL` auto-detection, `FORCE_HTTPS`, `SESSION_TIMEOUT`, `FEE_RATES`
- `core/` — `Database` (Singleton), `Controller`, `Router`, `Auth`, `Csrf`, `Validator`, `Flash`, `helpers`, `EventDispatcher` (Observer subject)
- `app/controllers/` — `Auth`, `Dashboard`, `Student`, `Room`, `Allocation`, `Fee`, `Attendance`, `Complaint`, `Visitor`, `Movement`, `Facility`, `Report`, `Notification`, `Backup`, `User`
- `app/dao/` — 13 DAO classes (`UserDAO`, `StudentDAO`, `RoomDAO`, `AllocationDAO`, `FeeDAO`, `PaymentDAO`, `AttendanceDAO`, `ComplaintDAO`, `VisitorDAO`, `MovementDAO`, `FacilityDAO`, `NotificationDAO`, `ReportDAO`)
- `app/factories/` — `UserFactory`
- `app/strategies/` — `FeeStrategy` (`StandardFeeStrategy`), `RoomAllotmentStrategy` (`FirstAvailableStrategy`, `LeastOccupiedStrategy`)
- `app/observers/` — `NotificationObserver` (DB notifications + `storage/mail.log`)
- `app/views/` — `layout/` + module views + `errors/`
- `public/css/style.css`, `public/js/app.js` — Single stylesheet and JS helper
- `database/schema.sql` — MySQL 8 InnoDB `utf8mb4` schema with FKs, CHECK, UNIQUE constraints, and indexes
- `storage/` — `.htaccess` (`Deny from all`), `backups/`, `mail.log`, `error.log`, `installed.lock`
- `tests/smoke_test.php` — Automated CLI verification suite

## 5. SRS Traceability Matrix (FR / NFR -> Files)

| ID | Requirement | Implementing Files |
|---|---|---|
| **FR-01** | User Authentication (username/email, bcrypt, 30-min timeout) | `core/Auth.php`, `app/controllers/AuthController.php`, `app/dao/UserDAO.php`, `app/views/auth/login.php` |
| **FR-02** | Role-Based Access Control (5 roles, 403 page, role sidebar) | `core/Auth.php`, `app/views/layout/header.php`, `app/views/errors/403.php`, all controllers |
| **FR-03** | Student Record Management (CRUD, search, pagination, login factory) | `app/controllers/StudentController.php`, `app/dao/StudentDAO.php`, `app/factories/UserFactory.php`, `app/views/students/` |
| **FR-04** | Room Management (capacity, occupied beds, status filters) | `app/controllers/RoomController.php`, `app/dao/RoomDAO.php`, `app/views/rooms/` |
| **FR-05** | Room Allocation (UC-01 transactional lock, vacate, applications, strategy) | `app/controllers/AllocationController.php`, `app/dao/AllocationDAO.php`, `app/strategies/RoomAllotmentStrategy.php`, `app/views/allocations/` |
| **FR-06** | Fee Management (FeeStrategy, partial/full payments, receipts, dues, sandbox) | `app/controllers/FeeController.php`, `app/dao/FeeDAO.php`, `app/dao/PaymentDAO.php`, `app/strategies/FeeStrategy.php`, `app/views/fees/` |
| **FR-07** | Attendance Management (daily bulk mark/edit, student %, UNIQUE constraint) | `app/controllers/AttendanceController.php`, `app/dao/AttendanceDAO.php`, `app/views/attendance/` |
| **FR-08** | Complaint Management (submit, filter, update status, Observer notification) | `app/controllers/ComplaintController.php`, `app/dao/ComplaintDAO.php`, `app/observers/NotificationObserver.php`, `app/views/complaints/` |
| **FR-09** | Visitor Management & Student IN/OUT Gate Movements | `app/controllers/VisitorController.php`, `app/controllers/MovementController.php`, `app/dao/VisitorDAO.php`, `app/dao/MovementDAO.php`, `app/views/visitors/`, `app/views/movements/` |
| **FR-10** | Report Generation (6 reports, Print, CSV export, `reports_log`) | `app/controllers/ReportController.php`, `app/dao/ReportDAO.php`, `app/views/reports/index.php` |
| **NFR-01** | Usability & Responsive UI | `public/css/style.css`, `public/js/app.js`, `app/views/layout/` |
| **NFR-02** | Security (bcrypt, PDO prepared, CSRF, escaping, headers, `FORCE_HTTPS`) | `core/Database.php`, `core/Csrf.php`, `core/helpers.php`, `core/Auth.php`, `config/config.php`, `index.php` |
| **NFR-03** | Performance (indexes, pagination 20/page, zero external libs) | `database/schema.sql`, `core/helpers.php` |
| **NFR-04 / NFR-10** | Reliability & Data Integrity (FKs, UNIQUE, CHECK, transactions) | `database/schema.sql`, `app/dao/AllocationDAO.php`, `app/dao/PaymentDAO.php`, `app/dao/AttendanceDAO.php` |
| **NFR-05** | Availability (friendly error page + `storage/error.log`) | `index.php`, `app/views/errors/500.php`, `core/helpers.php` |
| **NFR-06 / NFR-07** | Maintainability & Scalability (3-tier MVC + DAO + patterns) | `core/`, `app/controllers/`, `app/dao/`, `app/factories/`, `app/strategies/`, `app/observers/` |
| **NFR-08** | Backup and Recovery (pure-PHP `.sql` dump, download, restore) | `app/controllers/BackupController.php`, `app/views/backup/index.php`, `storage/backups/` |
| **NFR-09** | Ease of Training (per-role Help Guide) | `app/controllers/AuthController.php`, `app/views/auth/help.php` |

## 6. Assumptions Made
- **Localhost HTTP**: `FORCE_HTTPS` defaults to `false` in `config/config.php` for XAMPP localhost compatibility. Set `FORCE_HTTPS` to `true` when deploying behind TLS 1.3 in production.
- **Offline Email Simulation**: Outgoing notification emails are appended to `storage/mail.log` alongside database `notifications` rows, avoiding external SMTP dependencies in offline XAMPP testing.
- **Fee Rates**: `FEE_RATES` in `config/config.php` maps room capacity `1..4` to PKR 25,000 / 18,000 / 14,000 / 11,000 (editable on fee creation).
- **Gate Movement Default**: Active students with no logged gate movements yet are shown with default state `IN`.
- **Accounts Role Scope**: Per the SRS RBAC matrix, creating fees, recording payments, and tracking pending dues belong to `accounts`; `student` can view own fees, pay via Online (Sandbox), and view own receipts.

## 7. Running the Smoke Test
From the `hostel/` directory:
```bash
php tests/smoke_test.php
```
All 8 tests should output `[PASS]`.


---

## Team Members & GitHub Links
1. Kinza Masood (Leader):https://github.com/kinzamasood89-blip/Hostel-Management-System
2. Asma Shahid:https://github.com/asmashahid1907/Hostel-Management-System
3. Tayyiba Ali:https://github.com/tayyibaali/hostel-management-system
4. Ayesha Touqeer:https://github.com/ayeshatouqeer27-web/Hostel-Management-System
5. Noorulain:https://github.com/rajpootnoorulain778-commits/Hostel-Management-System
6. Arooba:https://github.com/aroobakk28-cmd/Hostel-Management-System
