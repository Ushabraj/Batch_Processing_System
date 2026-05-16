Batch Processing System using Laravel 12

📌 Project Overview
The Batch Processing System is a web-based application developed using Laravel 12.
The system allows users to create, manage, and process batches efficiently with a professional dashboard interface.

The application supports:
User Authentication
Batch Creation
File Upload
Queue-Based Batch Processing
Batch Status Management
Dashboard Navigation
CRUD Operations
This project demonstrates the implementation of Laravel MVC architecture along with database integration and background job processing.


🚀 Features
✅ Authentication System
User Registration
User Login
Logout Functionality
Secure Password Hashing
✅ Batch Management
Create Batch
View Batch List
Delete Batch
Batch Status Tracking
✅ File Upload
Upload files during batch creation
Store uploaded files in Laravel storage
✅ Queue Processing
Laravel Queue Worker Integration
Background Batch Processing
Automatic Status Updates
✅ Dashboard
Professional Navigation Menu
Dashboard Interface
Responsive Layout


🛠️ Technologies Used
PHP 8.2
Laravel 12
SQLite / MySQL
Blade Template Engine
Tailwind CSS
Laravel Queue System


📂 Project Structure
app/
 ├── Http/
 │    ├── Controllers/
 │    │      ├── BatchController.php
 │    │      └── ProfileController.php
 │
 ├── Jobs/
 │    └── ProcessBatchJob.php
 │
 ├── Models/
 │    ├── Batch.php
 │    └── User.php

resources/
 ├── views/
 │    ├── batches.blade.php
 │    ├── dashboard.blade.php
 │    └── layouts/

routes/
 └── web.php


⚙️ Installation Steps
Step 1: Clone Project
git clone <repository-url>
OR
Download and extract ZIP file.

Step 2: Open Project Folder
cd batch_processing_system


Step 3: Install Dependencies
composer install


Step 4: Create Environment File
copy .env.example .env


Step 5: Generate Application Key
php artisan key:generate

Step 6: Configure Database
Update .env file:
For SQLite
DB_CONNECTION=sqlite
Create SQLite database file:
type nul > database/database.sqlite
OR For MySQL
DB_CONNECTION=mysql
DB_DATABASE=batch_processing_system
DB_USERNAME=root
DB_PASSWORD=


Step 7: Run Migrations
php artisan migrate


Step 8: Configure Queue
In .env:
QUEUE_CONNECTION=database

Create queue table:
php artisan queue:table
php artisan migrate


▶️ Running the Project
Start Laravel Server
php artisan serve
Start Queue Worker

Open another terminal:
php artisan queue:work


🌐 Access the Application
http://127.0.0.1:8000
👤 Authentication Flow
Register
/register
Login
/login
Dashboard
/dashboard
Batch Module
/batches


📋 Batch Workflow
User logs into the system
User creates a batch
User uploads a file
Batch stored in database
Queue job processes batch
Status changes from:
Running
Completed


📸 Screens Included
Login Page
Registration Page
Dashboard
Batch Creation Form
Batch List
Queue Processing Status


🔥 Future Enhancements
Real-time AJAX Updates
Email Notifications
Role-Based Authentication
Admin Dashboard Analytics
CSV/Excel Batch Import
Deployment on Cloud Server


🎯 Learning Outcomes
This project helped in understanding:

Laravel MVC Architecture
Authentication System
Database Migration
CRUD Operations
Queue Jobs
File Upload Handling
Routing and Middleware
Blade Templates


👨‍💻 Author
Usha B
