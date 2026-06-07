# Role-Based Project & Task Management System

A scalable **multi-tenant role-based Project & Task Management System** built using **Laravel 12**, **Vue 3**, **Pinia**, and **Tailwind CSS**.

The application allows organizations to manage projects, assign tasks, track work logs, receive automated deadline reminders, and monitor employee productivity through analytics dashboards.

---

# Tech Stack

## Backend

* Laravel 12
* PHP 8.3+
* Laravel Sanctum
* MySQL
* Queue Workers
* Laravel Scheduler
* REST API
* WebSockets (Real-Time Notifications)

## Frontend

* Vue 3
* Pinia
* Tailwind CSS
* Vue Router
* Axios

## Infrastructure

* Docker
* GitHub Actions (CI/CD)
* Nginx
* Redis (optional)

---

# Features

## Authentication & Authorization

* Login / Logout
* Forgot Password / Reset Password
* Role-Based Access Control (RBAC)
* Sanctum Authentication
* Protected APIs

### Roles

#### Admin

* Full system access
* Manage projects
* Manage tasks
* Manage users
* View reports & analytics
* Assign managers and employees

#### Project Manager

* Manage only assigned projects
* Create and assign tasks
* Review work logs
* Reply to employee logs
* View project reports

#### Employee

* View assigned tasks only
* Submit work logs
* Upload attachments
* Update task progress
* View manager replies

---

# Core Modules

## 1. Project Management

### Features

* Create Project
* Update Project
* Archive Project
* Project Details
* Progress Tracking

### Fields

* Project Name
* Description
* Start Date
* End Date
* Status

  * Planning
  * Active
  * Completed
  * Archived
* Assigned Project Manager

### Filters

* Search
* Status
* Manager
* Date Range
* Pagination

---

## 2. Task Management

### Features

* Create Task
* Edit Task
* Assign Employee
* Change Status
* Task Timeline
* History Tracking
* Deadline Tracking

### Fields

* Task Name
* Description
* Priority

  * Low
  * Medium
  * High
  * Critical
* Status

  * Todo
  * In Progress
  * In Review
  * Completed
  * Blocked
* Deadline
* Assigned Employee
* Assigned Project
* Estimated Hours
* Created By

### Filters

* Search
* Status
* Priority
* Employee
* Project
* Deadline Range
* Pagination

---

## 3. Work Log System

Employees can submit work logs for assigned tasks.

### Features

* Add work log
* Hours tracking
* File attachment
* Comment thread
* Manager replies
* Full history tracking

### Work Log Fields

* Description
* Hours Worked
* Timestamp
* Attachment

---

## 4. Audit Log System

Tracks all important activities.

### Tracked Events

* Login / Logout
* Project CRUD
* Task CRUD
* Task Assignment
* Status Changes
* Work Log Submission
* Manager Replies

### Audit Log Fields

* User
* Action
* Entity
* Previous Value
* New Value
* Timestamp

---

## 5. Email Notification System

Automated deadline reminders.

### Employee Notifications

* 48 hours before deadline
* 24 hours before deadline
* 12 hours before deadline
* 1 hour before deadline

### Overdue Alerts

* Employee notification
* Project Manager notification

### Scheduler

Uses Laravel Scheduler + Queue Workers.

---

## 6. Dashboard & Reports

### Admin Dashboard

* Total Projects
* Total Tasks
* Active Employees
* Completed Tasks
* Overdue Tasks
* Progress Overview
* Employee Productivity

### Project Manager Dashboard

* Managed Projects
* Active Tasks
* Upcoming Deadlines
* Team Productivity
* Project Progress

### Employee Dashboard

* Assigned Tasks
* Tasks Due Soon
* Completed Tasks
* Hours Logged
* Recent Logs

---

## 7. Real-Time Notifications

Implemented using WebSockets.

### Features

* Instant task assignment notification
* Deadline reminder updates
* Work log replies
* Status changes

---

## 8. Kanban Board

Drag & Drop task management.

### Status Columns

* Todo
* In Progress
* In Review
* Completed
* Blocked

---

# Architecture Decisions

The project follows a **scalable layered architecture** to maintain clean code and separation of concerns.

```text
Controller
   ↓
Form Request Validation
   ↓
Service Layer
   ↓
Repository Layer
   ↓
API Resource
   ↓
Database
```

## Why This Architecture?

### Controller

Keeps controllers thin and focused only on request handling.

### Form Requests

Centralized validation and authorization.

### Service Layer

Contains business logic.

### Repository Layer

Handles database queries and abstraction.

### API Resources

Provides standardized API responses.

### Multi-Tenant Architecture

Each company’s data is isolated using:

```php
company_id
```

This ensures secure tenant-based access.

---

# Project Structure

```text
app
├── Http
│   ├── Controllers/API
│   ├── Requests
│   ├── Resources
│   └── Middleware
│
├── Repositories
│   ├── Interfaces
│   └── Repositories
│
├── Services
│
├── Jobs
│
├── Notifications
│
├── Policies
│
├── Observers
│
├── Traits
│
└── Models
```

---

# Database Design

Normalized MySQL schema.

### Main Tables

* users
* roles
* companies
* projects
* tasks
* project_user
* work_logs
* log_replies
* notifications
* audit_logs

---

# Multi-Tenant Implementation

The application supports **tenant isolation** using `company_id`.

Each query is scoped:

```php
where('company_id', auth()->user()->company_id)
```

Benefits:

* Data isolation
* Better scalability
* Security
* Enterprise readiness

---

# Security Practices

* Sanctum authentication
* RBAC authorization
* Form Request Validation
* Tenant-based access control
* SQL Injection protection
* Rate limiting
* Secure file uploads
* Protected API routes

---

# Setup Instructions

## 1. Clone Repository

```bash
git clone YOUR_REPOSITORY_URL
```

```bash
cd project-management-app
```

---

## 2. Install Dependencies

### Backend

```bash
composer install
```

### Frontend

```bash
npm install
```

---

## 3. Environment Setup

Copy environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

---

## 4. Configure Database

Update `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_management
DB_USERNAME=root
DB_PASSWORD=
```

---

## 5. Run Migration & Seeder

```bash
php artisan migrate --seed
```

---

## 6. Install Sanctum

```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

---

## 7. Start Queue Worker

Required for emails and notifications.

```bash
php artisan queue:work
```

---

## 8. Start Scheduler

Windows:

```bash
php artisan schedule:work
```

Linux:

```bash
* * * * * php artisan schedule:run
```

---

## 9. Run Development Server

### Backend

```bash
php artisan serve
```

### Frontend

```bash
npm run dev
```

---

# API Documentation

Postman collection available in:

```text
/docs/postman_collection.json
```

---

# Testing

Run tests:

```bash
php artisan test
```

---

# Docker Setup

Build containers:

```bash
docker compose up -d --build
```

Stop containers:

```bash
docker compose down
```

---

# CI/CD

GitHub Actions configured for:

* PHPUnit Tests
* Build Validation
* Linting
* Deployment Pipeline

---

# Assumptions

* One company can have multiple users.
* A Project Manager can only manage assigned projects.
* Employees can only access assigned tasks.
* Task reminders are handled via scheduled jobs.
* File attachments are optional.
* Multi-tenancy is company-based.
* Real-time notifications use WebSockets.

---

# Future Improvements

* Mobile App
* AI Task Estimation
* Advanced Analytics
* Time Tracking Charts
* Multi-language Support

---

# Author

**Govind Sakhiya**

GitHub: https://github.com/govindsakhiya007
