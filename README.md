# School Management System

A complete role-based School Management System developed using PHP, MySQL, HTML, CSS, Bootstrap, and JavaScript.

## Features

### Authentication System
- Secure login system using Email and Password
- Role-based authentication
- Automatic dashboard redirection based on user role:
  - Admin Dashboard
  - Teacher Dashboard
  - Student Dashboard

---

# Admin Panel Features

The Admin has full control over the system.

### Admin Management
- Add new admins
- Manage admin accounts

### Student Management
- Add new students
- Provide student panel access
- Manage student details

### Teacher Management
- Add new teachers
- Provide teacher panel access
- Manage teacher details

### Class & Subject Management
- Create classes
- Add subjects
- Assign teachers to classes and subjects

### Attendance Management
- View attendance records of all students

### Result Management
- View results of all students

### Fee Management
- Manage student fees
- View fee details and payment records

### Complaint Management
- Receive and manage complaints from teachers and students

### Exam & Timetable Management
- Schedule exams
- Create and manage class timetables

---

# Teacher Panel Features

### Attendance System
- Mark attendance for assigned class and subject

### Result Management
- Add student results for assigned classes

### Timetable & Exams
- View timetable
- View upcoming exam schedules

### Complaint System
- Send complaints or violence reports to admin

---

# Student Panel Features

### Attendance
- View personal attendance records

### Results
- View academic results

### Fee Details
- View fee status and payment details

### Complaint System
- Send complaints or violence reports to admin

---

# Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- Bootstrap
- JavaScript

---

# Login Flow

1. User enters Email and Password
2. System verifies credentials
3. User role is checked
4. User is redirected to the correct dashboard:
   - Admin → Admin Dashboard
   - Teacher → Teacher Dashboard
   - Student → Student Dashboard

---

# Installation

## Clone Repository

```bash
git clone https://github.com/YOUR_USERNAME/full-school-managment.git
```

## Import Database
- Open phpMyAdmin
- Create database
- Import SQL file

## Configure Database
Update database credentials in:

```php
config.php
```

## Run Project
Move project folder to:

```bash
htdocs/
```

Start:
- Apache
- MySQL

Open in browser:

```bash
http://localhost/full-school-managment
```

---

# Future Improvements

- Online Fee Payment
- SMS Notifications
- Email Notifications
- Parent Panel
- Assignment System
- Live Chat System

---

# Author

Shahzad Ahmad

---
