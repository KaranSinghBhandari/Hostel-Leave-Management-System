# Hostel Leave Management System - Setup Guide

## Quick Start (Demo Mode)

The application now works in **demo mode** without requiring a database setup. Follow these steps:

### Option 1: Using PHP Built-in Server (Recommended)

```bash
# Navigate to project directory
cd /vercel/share/v0-project

# Run the PHP server
php -S localhost:8000
```

Then open your browser and go to: `http://localhost:8000`

### Option 2: Using Python Server (Static Files Only)

```bash
python3 -m http.server 8000 --directory /vercel/share/v0-project
```

Then open: `http://localhost:8000/index.html`

---

## Features Available in Demo Mode

- View the enhanced UI with Tailwind CSS
- Submit leave forms (shows success message)
- Submit outing forms (shows success message)
- Email notifications are configured
- All form validations work

---

## Full Setup with Database (Optional)

To enable persistent data storage, follow these steps:

### Prerequisites

1. **MySQL Server** running locally
2. **PHP 7.4 or higher** with MySQLi extension
3. **Composer** (already included in vendor folder)

### Database Setup

1. Create a MySQL database:

```sql
CREATE DATABASE project;
USE project;

-- Leave Request Table
CREATE TABLE leave_request (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ID VARCHAR(50),
    Sname VARCHAR(100),
    SmobileNumber VARCHAR(20),
    course VARCHAR(100),
    semester VARCHAR(20),
    roomNumber VARCHAR(20),
    Fname VARCHAR(100),
    Mname VARCHAR(100),
    parentmobileNumber VARCHAR(20),
    leaveReason TEXT,
    leaveDate DATE,
    completeAddress TEXT,
    CC_name VARCHAR(100),
    CC_email VARCHAR(100),
    WardenName VARCHAR(100),
    WardenEmail VARCHAR(100),
    cc_status VARCHAR(20) DEFAULT 'Pending',
    warden_status VARCHAR(20) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Outing Request Table
CREATE TABLE outing_request (
    outing_id INT AUTO_INCREMENT PRIMARY KEY,
    ID VARCHAR(50),
    Sname VARCHAR(100),
    Smobile VARCHAR(20),
    Date DATE,
    Course VARCHAR(100),
    Semester VARCHAR(20),
    RoomNo VARCHAR(20),
    ParentName VARCHAR(100),
    ParentMobileNumber VARCHAR(20),
    leaveReason TEXT,
    WardenName VARCHAR(100),
    WardenEmail VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

2. Update database credentials in:
   - `form.php` (lines 6-9)
   - `outingForm.php` (lines 47-50)
   - Other PHP files as needed

3. Run the PHP server:

```bash
php -S localhost:8000
```

### Email Configuration

The system uses Gmail SMTP. To enable email notifications:

1. Update credentials in `form.php` and `outingForm.php`:
   - Username: Your Gmail address
   - Password: Your Gmail App Password (not regular password)

2. Enable "Less secure app access" or use Gmail App Passwords

---

## Project Structure

```
/vercel/share/v0-project/
├── index.html              # Homepage with modern UI
├── form.html               # Leave form with enhanced styling
├── outingForm.html         # Outing form with enhanced styling
├── index.css               # Main stylesheet
├── form.css                # Form stylesheet
├── form.js                 # Leave form validation
├── outingForm.js           # Outing form validation
├── form.php                # Leave form processor
├── outingForm.php          # Outing form processor
├── db_config.php           # Database configuration
├── vendor/                 # PHPMailer dependency
└── README.md               # Documentation
```

---

## Troubleshooting

### Issue: "Port 8000 already in use"
Use a different port:
```bash
php -S localhost:8001
```

### Issue: "PHP command not found"
Install PHP:
- **Ubuntu/Debian**: `sudo apt-get install php php-cli php-mysqli`
- **macOS**: `brew install php`
- **Windows**: Download from php.net

### Issue: Database connection failing
1. Ensure MySQL is running
2. Check database credentials in PHP files
3. Verify database tables exist
4. The app will work in demo mode without database

### Issue: Emails not sending
1. Verify Gmail credentials
2. Use Gmail App Password (not regular password)
3. Enable "Less secure apps" if using regular password
4. Check firewall/SMTP port 587 is open

---

## Development Notes

- The UI is fully responsive and works on all devices
- Form validation is done on the client-side (JavaScript)
- Server-side validation can be added in PHP files
- Email notifications require valid SMTP credentials
- Database is optional - demo mode works without it

---

## Support

For issues or questions, check the existing PHP files or review the database schema in the SQL commands above.
