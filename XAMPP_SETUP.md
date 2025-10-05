# XAMPP Setup Guide for Hotel Management System

## Prerequisites
- XAMPP installed and running
- Apache and MySQL services started

## Setup Steps

### 1. Database Setup
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database called `hotel_app`
3. Import the `schema.sql` file to create all necessary tables

### 2. File Placement
1. Copy all project files to `C:\xampp\htdocs\project\`
2. Ensure the file structure looks like this:
   ```
   C:\xampp\htdocs\project\
   ├── index.php
   ├── manager.php
   ├── analyst.php
   ├── upload.php
   ├── config.php
   ├── db.php
   ├── schema.sql
   ├── public/
   │   └── styles.css
   └── XAMPP_SETUP.md
   ```

### 3. Database Configuration
The system is configured to use XAMPP's default MySQL settings:
- Host: localhost
- Port: 3306
- Database: hotel_app
- Username: root
- Password: (empty)

If you need to change these settings, modify the `config.php` file or set environment variables.

### 4. Access the Application
1. Open your web browser
2. Navigate to: http://localhost/project/
3. You should see the login page

### 5. Testing the Application
1. **Login**: Choose a role (Manager or Analyst) and enter a display name
2. **Manager Dashboard**: View financial data and room reservations
3. **Analyst Dashboard**: View customer analytics and upload CSV files

## Features
- **Role-based access**: Manager and Analyst roles
- **Financial tracking**: Input/output transactions and revenue
- **Room management**: View reserved and occupied rooms
- **Customer analytics**: Analyze customer data and service requests
- **CSV upload**: Import customer data from CSV files
- **System selection**: Assign preferred systems to customers

## Troubleshooting
- **Database connection errors**: Check if MySQL is running in XAMPP Control Panel
- **CSS not loading**: Verify the `public/styles.css` file exists and is accessible
- **File upload issues**: Check PHP upload settings in php.ini
- **Permission errors**: Ensure Apache has read access to the project directory

## Default Data
The system starts with empty tables. You can:
1. Add sample data through the CSV upload feature
2. Manually insert test data via phpMyAdmin
3. Use the system selection feature to assign systems to customers

## Security Note
This is a demo application. In production, implement proper authentication, input validation, and security measures.
