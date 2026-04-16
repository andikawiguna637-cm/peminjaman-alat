# ERD Diagram - Sistem Peminjaman Alat

## Database Schema Overview

### Core Tables Relationship

```
USERS (1) -----> (N) LOANS (1) -----> (1) TOOL_RETURNS
   |                   |                    |
   |                   |                    |
   v                   v                    v
CATEGORIES (N) -----> (1) TOOLS (1) -----> (N) LOANS
   |                   |
   |                   |
   v                   v
ACTIVITY_LOGS (N) <---- (1) LOANS
```

## Detailed ERD Structure

### 1. USERS Table
```
+----------------+----------------+------+-----+
| Field          | Type           | Key  | FK  |
+----------------+----------------+------+-----+
| id             | INTEGER        | PK   |     |
| name           | VARCHAR(255)    |      |     |
| email          | VARCHAR(255)    | UNI  |     |
| password       | VARCHAR(255)    |      |     |
| role           | VARCHAR(20)     |      |     |
| phone          | VARCHAR(20)     |      |     |
| address        | TEXT           |      |     |
| created_at     | DATETIME       |      |     |
| updated_at     | DATETIME       |      |     |
+----------------+----------------+------+-----+

Relationships:
- One-to-Many with LOANS (user_id)
- One-to-Many with ACTIVITY_LOGS (user_id)
- One-to-Many with TOOL_RETURNS (processed_by)
```

### 2. CATEGORIES Table
```
+----------------+----------------+------+-----+
| Field          | Type           | Key  | FK  |
+----------------+----------------+------+-----+
| id             | INTEGER        | PK   |     |
| name           | VARCHAR(255)    |      |     |
| description    | TEXT           |      |     |
| created_at     | DATETIME       |      |     |
| updated_at     | DATETIME       |      |     |
+----------------+----------------+------+-----+

Relationships:
- One-to-Many with TOOLS (category_id)
```

### 3. TOOLS Table
```
+----------------+----------------+------+-----+
| Field          | Type           | Key  | FK  |
+----------------+----------------+------+-----+
| id             | INTEGER        | PK   |     |
| category_id    | INTEGER        |      | FK  |
| name           | VARCHAR(255)    |      |     |
| code           | VARCHAR(50)     | UNI  |     |
| description    | TEXT           |      |     |
| condition      | VARCHAR(20)     |      |     |
| available      | INTEGER        |      |     |
| image          | VARCHAR(255)    |      |     |
| created_at     | DATETIME       |      |     |
| updated_at     | DATETIME       |      |     |
+----------------+----------------+------+-----+

Relationships:
- Many-to-One with CATEGORIES (category_id)
- One-to-Many with LOANS (tool_id)
```

### 4. LOANS Table
```
+------------------+----------------+------+-----+
| Field            | Type           | Key  | FK  |
+------------------+----------------+------+-----+
| id               | INTEGER        | PK   |     |
| user_id          | INTEGER        |      | FK  |
| tool_id          | INTEGER        |      | FK  |
| approved_by      | INTEGER        |      | FK  |
| loan_date        | DATETIME       |      |     |
| due_date         | DATETIME       |      |     |
| return_date      | DATETIME       |      |     |
| status           | VARCHAR(20)     |      |     |
| borrower_name    | VARCHAR(255)    |      |     |
| borrower_phone   | VARCHAR(20)     |      |     |
| borrower_address | TEXT           |      |     |
| borrower_email   | VARCHAR(255)    |      |     |
| borrower_inst    | VARCHAR(255)    |      |     |
| notes            | TEXT           |      |     |
| created_at       | DATETIME       |      |     |
| updated_at       | DATETIME       |      |     |
+------------------+----------------+------+-----+

Relationships:
- Many-to-One with USERS (user_id)
- Many-to-One with TOOLS (tool_id)
- Many-to-One with USERS (approved_by)
- One-to-One with TOOL_RETURNS (loan_id)
- One-to-Many with ACTIVITY_LOGS
```

### 5. TOOL_RETURNS Table
```
+----------------+----------------+------+-----+
| Field          | Type           | Key  | FK  |
+----------------+----------------+------+-----+
| id             | INTEGER        | PK   |     |
| loan_id        | INTEGER        |      | FK  |
| processed_by   | INTEGER        |      | FK  |
| return_date    | DATETIME       |      |     |
| condition      | VARCHAR(20)     |      |     |
| notes          | TEXT           |      |     |
| fine_amount    | DECIMAL        |      |     |
| created_at     | DATETIME       |      |     |
| updated_at     | DATETIME       |      |     |
+----------------+----------------+------+-----+

Relationships:
- One-to-One with LOANS (loan_id)
- Many-to-One with USERS (processed_by)
```

### 6. ACTIVITY_LOGS Table
```
+----------------+----------------+------+-----+
| Field          | Type           | Key  | FK  |
+----------------+----------------+------+-----+
| id             | INTEGER        | PK   |     |
| user_id        | INTEGER        |      | FK  |
| action         | VARCHAR(255)    |      |     |
| description    | TEXT           |      |     |
| subject_type   | VARCHAR(255)    |      |     |
| subject_id     | INTEGER        |      |     |
| created_at     | DATETIME       |      |     |
| updated_at     | DATETIME       |      |     |
+----------------+----------------+------+-----+

Relationships:
- Many-to-One with USERS (user_id)
```

## Application Flow Diagram

### User Roles & Permissions

```
ADMIN (admin@gmail.com)
|
+-- Dashboard Overview
+-- User Management (CRUD)
+-- Category Management (CRUD)
+-- Tool Management (CRUD)
+-- Loan Management (Approve/Reject/Cancel)
+-- Return Management (Process Returns)
+-- Activity Monitoring
|
PETUGAS (petugas@gmail.com)
|
+-- Dashboard Overview
+-- Loan Management (Approve/Reject/Mark Borrowed)
+-- Return Management (Process Returns)
+-- Overdue Monitoring
+-- Report Generation
|
PEMINJAM (peminjam@gmail.com)
|
+-- Dashboard Overview
+-- Tool Browsing
+-- Loan Request (with borrower registration)
+-- Loan Status Tracking
+-- Return Request
+-- Return History
```

### Loan Process Flow

```
1. PEMINJAM Login
   |
   v
2. Browse Tools
   |
   v
3. Fill Borrower Registration Form
   - Name, Phone, Address, Email, Institution
   |
   v
4. Submit Loan Request
   - Tool, Quantity, Dates, Notes
   |
   v
5. LOAN STATUS: pending
   |
   v
6. PETUGAS/ADMIN Review
   - Approve/Reject
   |
   v
7. LOAN STATUS: approved
   |
   v
8. PETUGAS Mark as Borrowed
   |
   v
9. LOAN STATUS: borrowed
   |
   v
10. PEMINJAM Request Return
    - Return Date, Condition, Notes
    |
    v
11. LOAN STATUS: returned_pending
    |
    v
12. PETUGAS/ADMIN Process Return
    - Check Condition, Calculate Fine
    |
    v
13. LOAN STATUS: returned
    - Tool Available Again
```

### Database Relationships Summary

```
Primary Keys (PK):
- users.id
- categories.id
- tools.id
- loans.id
- tool_returns.id
- activity_logs.id

Foreign Keys (FK):
- loans.user_id -> users.id
- loans.tool_id -> tools.id
- loans.approved_by -> users.id
- tools.category_id -> categories.id
- tool_returns.loan_id -> loans.id
- tool_returns.processed_by -> users.id
- activity_logs.user_id -> users.id

Unique Constraints:
- users.email
- tools.code

Status Values:
- loans.status: pending, approved, rejected, borrowed, returned_pending, returned, cancelled
- tools.condition: baik, rusak_ringan, rusak_berat
- users.role: admin, petugas, peminjam
```

## Technical Implementation

### Framework & Technology Stack
- **Backend**: Laravel 13
- **Database**: SQLite (with MySQL fallback)
- **Frontend**: Bootstrap 5 + Bootstrap Icons
- **Authentication**: Laravel Auth
- **File Upload**: Local Storage

### Key Features Implemented
1. **Multi-role Authentication** (Admin, Petugas, Peminjam)
2. **Borrower Registration System** with complete data collection
3. **Loan Management** with approval workflow
4. **Return Management** with condition checking
5. **Activity Logging** for audit trail
6. **Responsive UI** with modern design
7. **Animated Login Page** with character
8. **SQLite Database** for portability

### Security Features
- Password Hashing (PASSWORD_DEFAULT)
- CSRF Protection
- Role-based Middleware
- Input Validation
- SQL Injection Prevention

### File Structure
```
peminjaman-alat/
|-- app/
|   |-- Http/
|   |   |-- Controllers/
|   |   |   |-- Admin/
|   |   |   |-- Petugas/
|   |   |   |-- Peminjam/
|   |   |-- Middleware/
|   |-- Models/
|   |-- Providers/
|-- database/
|   |-- migrations/
|   |-- seeders/
|   |-- database.sqlite
|-- resources/
|   |-- views/
|   |   |-- layouts/
|   |   |-- admin/
|   |   |-- petugas/
|   |   |-- peminjam/
|   |-- assets/
|-- routes/
|   |-- web.php
|-- storage/
|-- public/
```

## Development Timeline

### Phase 1: Core Setup
- Laravel Installation
- Database Setup (SQLite)
- Authentication System
- Basic CRUD Operations

### Phase 2: User Management
- Multi-role System
- User CRUD
- Role-based Middleware
- Dashboard Development

### Phase 3: Tool Management
- Category System
- Tool CRUD
- Image Upload
- Availability Tracking

### Phase 4: Loan System
- Loan Request Workflow
- Borrower Registration
- Approval System
- Status Management

### Phase 5: Return System
- Return Request
- Condition Checking
- Fine Calculation
- Return Processing

### Phase 6: UI/UX Enhancement
- Modern Sidebar Design
- Animated Login Character
- Responsive Layout
- Professional Styling

### Phase 7: Monitoring & Reporting
- Activity Logging
- Loan History
- Return History
- Report Generation

## Future Enhancements
1. **Email Notifications** for loan status updates
2. **PDF Report Generation** for official documents
3. **Barcode/QR Code** for tool tracking
4. **Mobile App** for easier access
5. **API Integration** for external systems
6. **Advanced Analytics** for usage insights

---
*Generated for Sistem Peminjaman Alat - Laravel Application*
*Database: SQLite | Framework: Laravel 13 | UI: Bootstrap 5*
