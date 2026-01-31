Fitness Club Membership Management System
1. Project Description

This Fitness Club Membership Management System is a web-based application developed using PHP and MySQL. It is designed to help manage gym members, trainers, attendance records, and workout plans efficiently. It implements CRUD operations, security mechanisms, search functionality, and Role-Based Access Control (RBAC).

The system separates access between administrators and users (visitors) to ensure proper authorization and data security.

2. Login Credentials
Administrator Login
Username: Nirisha
Password: Nirisha123
Role: Admin
Only administrators are required to log in.
Users (visitors) can access public features without authentication.

3. Setup Instructions
Start Apache and MySQL using XAMPP.
Make sure the database is already created in phpMyAdmin.
Open the project files using Sublime Text.
Open a browser and run the project using:
http://localhost/Fitness_club_Manager/public/landing.php
Login as admin to access admin features.

4. Features Implemented
4.1 CRUD Operations
Add, View, Edit, and Delete Members
Add, View, Edit, and Delete Trainers
Manage Attendance Records
Manage Workout Plans

4.2 Search Functionality
Search workout plans (accessible to users)

4.3 Role-Based Access Control (RBAC)
The system uses RBAC to restrict access based on user roles.
Role	Permissions
Admin	Full access (Create, Read, Update, Delete)
User	Read-only access (View and Search)

Admin pages are protected using session-based guards.
Users cannot edit or delete any data.

4.4 Security Features
Prepared statements to prevent SQL Injection
Input sanitization and output escaping to prevent XSS
CSRF token protection for POST requests
Secure session handling
Client-side and server-side form validation

4.5 AJAX Integration
AJAX is used for real-time membership type validation.
The system checks whether the entered membership type is valid and provides
instant feedback to the user.

