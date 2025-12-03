# 🏆 KKWIEER SPORTS - College Sports Registration System

## 📂 Deployment-Ready File Structure

```
LP-2/
├── index.php              # Main entry point (homepage)
├── about.html             # About page
├── contact.html           # Contact page
├── events_public.php      # Public events listing
│
├── Authentication/
├── register.php           # Student registration
├── login.php              # Student login
├── logout.php             # Logout handler
├── student_dashboard.php  # Student dashboard
│
├── Admin/
├── admin.php              # Admin panel
├── db_setup.php           # Database initialization
├── functions.php          # Backend helper functions
│
├── Sports Registration/
├── football.php
├── basketball.php
├── cricket.php
├── tennis.php
├── swimming.php
├── volleyball.php
│
├── assets/
│   ├── css/
│   │   └── site.css       # Main stylesheet
│   └── images/
│       ├── football.jpg
│       ├── basketball.png
│       ├── cricket.png
│       ├── tennis.png
│       ├── swimming.png
│       └── volleyball.png
│
└── data/                  # JSON database files (protected)
    ├── students.json
    ├── sports_registrations.json
    ├── admin_messages.json
    └── events.json
```

## 🚀 Deployment Instructions

### 1. Initialize Database
Visit: `http://your-domain.com/db_setup.php`

### 2. Admin Login
- URL: `http://your-domain.com/admin.php`
- Username: `admin`
- Password: `123`

### 3. Test the System
1. Register a test student
2. Login and access dashboard
3. Register for sports
4. Check admin panel

## 🔒 Security Notes

- The `data/` directory is protected by `.htaccess`
- JSON files are not directly accessible
- Change admin password in `functions.php` (line 178)
- Enable HTTPS in production

## 📞 Access Points

- **Homepage:** `/index.php`
- **Admin Panel:** `/admin.php`
- **Student Registration:** `/register.php`
- **Events:** `/events_public.php`

## ⚙️ Server Requirements

- PHP 7.0 or higher
- Apache with mod_rewrite enabled
- Write permissions for `data/` directory
- JSON extension enabled (default in PHP)

## 📝 Configuration

All system configuration is in `functions.php`:
- Admin credentials (line 177-178)
- Database file names
- Helper functions

---

© 2025 KKWIEER SPORTS - Production Ready
