# Job Portal (PHP + MySQL) 

## Overview
Lightweight Job Portal where Employers can post jobs and Candidates can apply with resume upload.

## How to run (local)
1. Copy the `job_portal` folder into your web server directory:
   - XAMPP: `C:/xampp/htdocs/` (Windows)
   - MAMP: `/Applications/MAMP/htdocs/` (macOS)
   - Linux: `/var/www/html/`
2. Create a MySQL database named `job_portal` and import `job_portal.sql`.
3. Update DB credentials in `db.php` if needed.
4. Open `http://localhost/job_portal/` in your browser.

## Features
- Employer: post jobs via `post_job.php`
- Candidate: view jobs, apply with resume upload
- Admin: view applications


