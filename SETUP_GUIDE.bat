@echo off
REM AK Builders Smart Construction System - Windows Setup Guide
REM Run this to display setup instructions

echo.
echo ====================================================
echo   AK Builders - Smart Construction System
echo   Windows XAMPP Setup Guide
echo ====================================================
echo.
echo STEP 1: Database Setup
echo --------
echo 1. Open XAMPP Control Panel
echo 2. Start Apache and MySQL services
echo 3. Open http://localhost/phpmyadmin in your browser
echo 4. Click "New" on the left sidebar
echo 5. Enter database name: smart_construction
echo 6. Click "Create"
echo.
echo STEP 2: Import Database Schema
echo --------
echo 1. In phpMyAdmin, select database: smart_construction
echo 2. Click "Import" tab
echo 3. Click "Choose File"
echo 4. Select: C:\xampp\htdocs\construction\sql\schema_fixed.sql
echo 5. Click "Import" button
echo 6. Wait for success message (you should see 5 tables created)
echo.
echo STEP 3: Configure Database (if needed)
echo --------
echo 1. Edit: C:\xampp\htdocs\construction\inc\db.php
echo 2. Verify these match your MySQL:
echo    - $db_host = '127.0.0.1'
echo    - $db_name = 'smart_construction'
echo    - $db_user = 'root'
echo    - $db_pass = ''  (empty for XAMPP default)
echo.
echo STEP 4: Create Admin User
echo --------
echo 1. Open in browser: http://localhost/construction/setup.php
echo 2. Fill in your admin details:
echo    - Admin Name (e.g., "AK Admin")
echo    - Email (e.g., "admin@akbuilders.local")
echo    - Password (choose a strong one)
echo    - Confirm Password
echo 3. Click "Create Admin"
echo 4. You should see success message with login link
echo.
echo STEP 5: Access the System
echo --------
echo HOME PAGE:       http://localhost/construction/
echo ABOUT PAGE:      http://localhost/construction/about.php
echo CONTACT PAGE:    http://localhost/construction/contact.php
echo ADMIN LOGIN:     http://localhost/construction/auth/login.php
echo ADMIN SETUP:     http://localhost/construction/setup.php
echo.
echo Login with the admin email and password you created in STEP 4
echo Then navigate to: http://localhost/construction/admin/dashboard.php
echo.
echo ====================================================
echo   Testing Checklist
echo ====================================================
echo.
echo [ ] Homepage loads with hero banner
echo [ ] Contact form works (submit enquiry)
echo [ ] Admin login works
echo [ ] Admin dashboard shows enquiries and projects
echo [ ] Can add new project
echo [ ] Responsive design (test with DevTools F12)
echo.
echo ====================================================
echo   Support
echo ====================================================
echo.
echo If something doesn't work:
echo.
echo Problem: "Database connection error"
echo Solution: 
echo   - Make sure MySQL is running in XAMPP Control Panel
echo   - Check that database "smart_construction" exists in phpMyAdmin
echo   - Verify inc/db.php has correct credentials
echo.
echo Problem: "Setup page shows error"
echo Solution:
echo   - Ensure schema_fixed.sql was fully imported (5 tables)
echo   - Clear browser cache (Ctrl+Shift+Delete)
echo   - Restart XAMPP services
echo.
echo Problem: "Login fails"
echo Solution:
echo   - Verify admin user in phpMyAdmin -> users table
echo   - Check email matches exactly (case-sensitive)
echo   - Ensure password was hashed (long string, not plain text)
echo.
echo Problem: "CSS/JS not loading"
echo Solution:
echo   - Open DevTools (F12) and check Network tab
echo   - Verify files exist in assets/css/ and assets/js/
echo   - Reload page with Ctrl+Shift+R (hard refresh)
echo.
echo ====================================================
echo   For Documentation
echo ====================================================
echo.
echo Full README:        C:\xampp\htdocs\construction\README.md
echo Implementation:     C:\xampp\htdocs\construction\IMPLEMENTATION.md
echo SQL Schema:         C:\xampp\htdocs\construction\sql\schema_fixed.sql
echo.
echo ====================================================
echo   Next Steps
echo ====================================================
echo.
echo 1. Complete all steps above
echo 2. Test all pages using the checklist
echo 3. Create sample content (more projects, enquiries)
echo 4. Add your company branding/logo
echo 5. Upload placeholder hero image to assets/images/hero.jpg
echo 6. Test on mobile devices
echo 7. Ready for production deployment!
echo.
pause
