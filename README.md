# Smart Construction Site Information and Monitoring System

**AK Builders — Karamadai (Coimbatore)**

A production-ready, full-stack web platform for managing construction projects, customer enquiries, progress monitoring, and role-based access control.

---

## Features

- **Frontend**: Modern, responsive HTML5/CSS3 website with hero banner, project showcase, and contact forms
- **Backend**: PHP with PDO-based secure database access (SQL injection prevention)
- **Authentication**: Role-based login system for Admin, Builders, Contractors, and Customers
- **Modules**:
  - **Admin Dashboard**: Manage enquiries, projects, users, assign contractors
  - **Builder Module**: View assigned projects, update progress and upload images
  - **Contractor Module**: Track assigned works and upload progress images
  - **Customer Module**: Submit enquiries, view consultation booking options
- **Database**: MySQL schema with users, enquiries, projects, project updates, and consultations tables
- **Sample Data**: Pre-populated projects and enquiries for demo

---

## Quick Start

### Requirements

- XAMPP (or Apache + PHP 7.4+ + MySQL 5.7+)
- MySQL server
- Web browser

### Installation Steps

1. **Place project in XAMPP:**

   ```
   C:\xampp\htdocs\construction\
   ```

2. **Create Database & Import Schema:**
   - Open `http://localhost/phpmyadmin`
   - Create a new database named `smart_construction`
   - Import `sql/schema_fixed.sql` using the Import tab

3. **Configure Database (if needed):**
   - Edit `inc/db.php` if your MySQL credentials differ from defaults:
     ```php
     $db_host = '127.0.0.1';  // Usually stays same
     $db_name = 'smart_construction';
     $db_user = 'root';       // XAMPP default
     $db_pass = '';           // XAMPP default (empty)
     ```

4. **Create Admin User:**
   - Navigate to `http://localhost/construction/setup.php`
   - Fill in the admin credentials and submit
   - You will see a success message with a login link

5. **Access the Application:**
   - **Public Site**: `http://localhost/construction/`
   - **Admin Login**: `http://localhost/construction/auth/login.php`
     - Use the admin email and password you created above
     - Admin Dashboard: `/construction/admin/dashboard.php`

---

## Folder Structure

```
construction/
├── index.php                  # Homepage
├── about.php                  # About page
├── contact.php                # Contact & enquiry form
├── setup.php                  # Admin user setup
├── auth/
│   ├── login.php              # Login page
│   └── logout.php             # Logout handler
├── admin/
│   ├── dashboard.php          # Admin dashboard (view enquiries, projects)
│   └── projects.php           # Manage projects (add, edit)
├── builder/
│   └── dashboard.php          # Builder dashboard (assigned projects)
├── contractor/
│   └── dashboard.php          # Contractor dashboard (assigned works)
├── inc/
│   ├── db.php                 # Database connection (PDO)
│   ├── auth.php               # Authentication & session helpers
│   ├── header.php             # Header & nav template
│   └── footer.php             # Footer template
├── assets/
│   ├── css/
│   │   └── style.css          # Responsive styles
│   ├── js/
│   │   └── main.js            # Client-side validation
│   └── images/                # (for hero.jpg and project images)
├── sql/
│   ├── schema.sql             # Original schema (incomplete)
│   └── schema_fixed.sql       # Complete SQL schema with sample data
└── README.md                  # This file
```

---

## Database Schema

### Tables

| Table             | Purpose                                                           |
| ----------------- | ----------------------------------------------------------------- |
| `users`           | Store admin, builders, contractors, customers                     |
| `enquiries`       | Customer enquiries from contact form                              |
| `projects`        | Construction projects with progress tracking                      |
| `project_updates` | Progress images and descriptions uploaded by builders/contractors |
| `consultations`   | Consultation bookings linked to enquiries                         |

### User Roles

- **admin**: Full access to dashboard, project management, user management
- **builder**: Can view assigned projects, update progress
- **contractor**: Can view assigned works, upload completion images
- **customer**: Can submit enquiries (future: view own enquiry status)

---

## Usage

### For Customers

1. Visit `http://localhost/construction/`
2. Click "Enquire Now" or go to Contact page
3. Fill the enquiry form with name, email, phone, message
4. Submit — enquiry stored in database

### For Builders

1. Login at `/auth/login.php` with builder credentials
2. Access `/builder/dashboard.php`
3. View assigned projects and progress

### For Admins

1. Login with admin credentials
2. Access `/admin/dashboard.php`
3. View all enquiries
4. Add/manage projects at `/admin/projects.php`
5. Assign builders and contractors to projects

---

## Key Features Implemented

✅ **Responsive Design**: Mobile-friendly CSS with flexbox/grid  
✅ **Secure Authentication**: Password hashing with `password_hash()`, session-based login  
✅ **SQL Injection Prevention**: PDO prepared statements throughout  
✅ **Form Validation**: Both client-side (JS) and server-side (PHP)  
✅ **Role-Based Access Control**: Guards on protected pages via `require_role()`  
✅ **Sample Data**: Pre-loaded projects and enquiries  
✅ **Professional UI**: Modern premium builder website aesthetic

---

## Contact Information (In-Site)

**AK Builders**

- **Email**: akbuilder1994@gmail.com
- **Phone**: 0709522677
- **Address**: Nehru Nagar, Kannarpalayam, Karamadai – 641104

---

## Security Notes

1. **Credentials**: Always use strong passwords
2. **Session Management**: Sessions expire on browser close; extend via session.lifetime in php.ini if needed
3. **HTTPS**: For production, use SSL/TLS (not required for local XAMPP)
4. **File Uploads**: Currently not implemented; add `move_uploaded_file()` validation when adding image uploads
5. **Admin Access**: Restrict `/admin/`, `/builder/`, `/contractor/` routes to authenticated users only

---

## Extending the System

### Add Image Upload

1. Create an `images/` folder in project root (writeable)
2. Update project_updates table handling to store file paths
3. Add file type and size validation in PHP

### Add Consultation Booking

1. Expand `customer/` folder with booking form
2. Link consultations to enquiries by enquiry_id
3. Send email notifications (use PHPMailer or similar)

### Add Email Notifications

1. Install PHPMailer: `composer require phpmailer/phpmailer`
2. Create email template functions in `inc/emails.php`
3. Trigger on enquiry submission, project updates, etc.

---

## License & Credits

Built as a full-stack PHP/MySQL demonstration for AK Builders, Karamadai.  
Frontend: HTML5 + CSS3 + vanilla JavaScript  
Backend: PHP 7.4+ + PDO + MySQL 5.7+

---

**Version**: 1.0  
**Date**: February 2026  
**Author**: Senior Full-Stack Developer & UI/UX Designer
