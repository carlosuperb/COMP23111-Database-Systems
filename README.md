# COMP23111 – Milestone 2: Database Implementation

## Overview
Milestone 2 implements the **Kilburnazon Employee Management System**, extending the database design from Milestone 1 into a fully functional **PHP/MySQL web application**. 
The system supports both **employee** and **executive** roles, enabling searching, filtering, leave management, payroll, promotions, and reporting.

For database design materials (ERD, 3NF relations, and Physical Data Model), please see the
[`milestone1-database-design` branch](https://github.com/carlosuperb/COMP23111-Database-Systems/tree/milestone1-database-design).

---

## Demo Accounts
- **Executive Account**
  User: cong.wan@student.manchester.ac.uk
  Password: aaA123456!

- **Employee Account**  
  User: Evvie.Chesters@kilburnazon.com  
  Password: 5lkXzic)S(vB

---

## Demo Video
[Watch Demo Video](https://drive.google.com/file/d/1-DSrkgnab1_IJbavwWpkWoajkyRDEZCX/view?usp=drive_link)

---

## System Implementation

### Back-End
- Core tables: `employee`, `department`, `office`, `emergency_contact`, `employee_leave`, `terminated_employee`, etc.
- **Foreign keys** (e.g., `Department_ID`, `Office_ID`) ensure normalization and reduce redundancy.
- Constraints:
  - `ON DELETE CASCADE` maintains referential integrity.
  - `ENUM` and `NOT NULL` enforce data validity.
- Indexes on `Employee_ID` and `progress` improve query efficiency.

**Example Query**: Pending leave applications
```sql
SELECT e.Employee_Name, l.Start_Date, l.End_Date, l.Progress
FROM employee e
JOIN leave_table l ON e.Employee_ID = l.Employee_ID
WHERE l.Progress = 'Pending';
```

---

### Front-End
- Built with **Bootstrap 4** (layout & styling), **jQuery** (event handling), and **Popper.js** (UI positioning).
- Provides responsive navigation and clear feedback with dismissible alerts.
- Pagination organizes long tables into manageable views.

---
## Features

### 1. Employee Directory with Search, Filter, and Profile Details
- Search employees by **keywords** across multiple fields (ID, name, department, email, salary, DoB, etc.).
- Filter employees by:
    - Department
    - Position
    - Office
    - Contract start/end dates
- Filters can be combined (1–4 criteria at once).
- Each row includes a **View Details** button, expanding the full profile:
    - Office, Salary, DoB, Home Address, Contract Type, National Insurance No.
    - Emergency Contact (Name, Relationship, Phone).
- Actions:
    - **Edit** – redirects to a form for updates.
    - **Delete** – asks confirmation and logs deletion in the Employee Log.

### 2. Employee Data Management and Promotions
- **Add Employee** – uses a form, logs creation with ID and timestamp.
- **Edit Employee** – detects promotions:
    - Alerts admin to confirm promotion or transfer.
    - Updates Promotion History with old/new roles, date, and salary.

### 3. Leave Management and Absenteeism Reporting
- **Employee Dashboard** – apply for leave, track remaining days, submit requests.
- **Executive Dashboard** – review applications, approve/reject with status updated in real-time.
- **Attendance Reports** – department-wide absenteeism over custom ranges, exportable to PDF.

### 4. Payroll Report
- Filter by department, position, or time range.
- Displays salary + rewards (bonuses, incentives, allowances) and deductions (tax, insurance, pension).
- Totals and averages dynamically calculated.
- Export options: **CSV** and **PDF**.

### 5. Birthday Cards
- SQL query matches employees with birthdays in the current month.
- Secure query via prepared statements and parameter binding.
- Displays celebratory cards for employee engagement.

### 6. Contract Terminations
- **Delete Employee** – confirmation alert before removal.
- Records details in `Terminated_Employee_Log` (date, admin ID, etc.).
- GDPR compliance: data retained for 3 years, then permanently deleted.

---

## Tech Stack
- **PHP 5.4** – backend logic and database queries.
- **MySQL** – relational database.
- **HTML/CSS + Bootstrap** – front-end layout and styling.
- **jQuery/Popper.js** – event handling and UI interaction.
