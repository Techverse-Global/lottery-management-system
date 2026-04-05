# Lottery Management System

A professional web-based lottery management platform built for educational institutions. This system allows administrators to create and manage lotteries while providing students with an intuitive interface to participate in draws and track results.

## Features

### Admin Features
- **Dashboard**: View statistics on active lotteries, total participants, and winners
- **Lottery Management**: Create, edit, and manage lottery draws with custom titles, descriptions, and draw dates
- **Participant Tracking**: Monitor all student entries across different lotteries
- **Winner Selection**: Automated and transparent winner selection process
- **Secure Authentication**: Protected admin login with hashed passwords

### Student Features
- **User Registration**: Simple sign-up process with automatic password generation
- **Student Dashboard**: Personal workspace showing lottery entries, wins, and pending results
- **Lottery Participation**: Browse and join open lotteries directly from the dashboard
- **Results Tracking**: View complete lottery history with win/loss status
- **Password Management**: Secure password change functionality

### General Features
- **Responsive Design**: Mobile-friendly interface using Bootstrap 5
- **Professional UI**: Modern design with blue, gold, and white color scheme
- **Real-time Statistics**: Live counters for participants, winners, and active draws
- **Email Integration**: Contact support through integrated email links

## Technology Stack

- **Backend**: PHP 8.2+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **CSS Framework**: Bootstrap 5
- **Icons**: Boxicons
- **Fonts**: Google Fonts (Manrope, Source Serif 4)

## Installation

### Prerequisites
- XAMPP, WAMP, or LAMP server
- PHP 8.2 or higher
- MySQL 5.7 or higher
- Web browser (Chrome, Firefox, Safari, Edge)

### Step 1: Clone or Download
Place the project folder in your web server directory:
```
C:\xampp\htdocs\Lottery_Management_System\
```

### Step 2: Database Setup
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `lottery_management`
3. Import the database schema from `database/lottery_db.sql`
4. Or run the SQL file directly in MySQL

### Step 3: Configuration
The database configuration is already set in `config/database.php`:
```php
DB_HOST: localhost
DB_USER: root
DB_PASS: (empty by default)
DB_NAME: lottery_management
```

Modify if your database credentials are different.

### Step 4: Access the Application
Open your browser and navigate to:
```
http://localhost/Lottery_Management_System/
```

## Default Credentials

### Admin Login
- **URL**: `http://localhost/Lottery_Management_System/admin/login`
- **Username**: `admin`
- **Password**: `admin123`

### Student Login
- Students use their **Student ID** and password created during registration
- Default password is the student's ID number

## Project Structure

```
Lottery_Management_System/
├── admin/                  # Admin panel files
│   ├── index.php          # Admin dashboard
│   ├── login.php          # Admin login
│   ├── logout.php         # Admin logout
│   └── participants.php   # Participant management
├── config/
│   └── database.php       # Database connection
├── css/                   # Stylesheets
│   ├── variables.css      # CSS variables and colors
│   ├── main.css          # Main styles
│   └── style.css         # Custom styles
├── database/
│   └── lottery_db.sql    # Database schema
├── includes/
│   └── public_layout.php # Public page layout functions
├── student/               # Student panel files
│   ├── dashboard.php     # Student dashboard
│   ├── login.php         # Student login
│   ├── logout.php        # Student logout
│   ├── results.php       # Student results
│   ├── lotteries.php     # Student lotteries view
│   ├── change_password.php
│   └── join_lottery.php  # Lottery joining handler
├── .htaccess             # URL rewriting rules
├── index.php             # Public homepage
├── login.php             # Login redirect
├── logout.php            # Logout handler
├── lotteries.php         # Public lotteries page
├── registration.php      # Student registration
├── results.php           # Public results page
├── winners.php           # Public winners page
└── README.md             # This file
```

## URL Routing

The application uses `.htaccess` for clean URLs:

### Public Pages
- `/home` → Homepage
- `/lotteries` → View all lotteries
- `/register` → Student registration
- `/results` → Public results
- `/winners` → Winners showcase

### Student Pages
- `/student/login` → Student login
- `/student/dashboard` → Student dashboard
- `/student/results` → My results
- `/student/lotteries` → Browse lotteries
- `/student/change-password` → Change password

### Admin Pages
- `/admin/login` → Admin login
- `/admin/dashboard` → Admin dashboard
- `/admin/participants` → View participants

## Usage Guide

### For Administrators
1. Login with admin credentials
2. View dashboard statistics
3. Create new lotteries with title, description, and draw date
4. Monitor participant entries
5. Select winners when draw date arrives

### For Students
1. Click "Apply Now" or "Get Started" on homepage
2. Fill registration form with student details
3. Login with Student ID and password (default: your student ID)
4. Browse available lotteries
5. Click "Join Lottery" to participate
6. Track results in "My Results" section

## Security Features

- Passwords hashed using bcrypt (PASSWORD_DEFAULT)
- Prepared statements to prevent SQL injection
- Session-based authentication
- Input sanitization and validation
- CSRF protection through form handling

## Troubleshooting

### CSS Not Loading
- Clear browser cache (Ctrl+Shift+R)
- Check CSS paths in browser developer tools
- Verify CSS files exist in `css/` folder

### Database Connection Error
- Verify XAMPP MySQL service is running
- Check database credentials in `config/database.php`
- Ensure `lottery_management` database exists

### 404 Errors
- Verify `.htaccess` file exists and mod_rewrite is enabled
- Check Apache configuration allows .htaccess overrides

### Password Issues
- Run `reset_admin.php` to reset admin password
- Verify password column exists in users table

## Support

For technical support:
- Email: support@estam.edu
- Student Services Desk: Mon-Fri, 8:00 AM - 5:00 PM

## License

This project is developed for educational purposes at ESTAM University.

## Author

Developed as a professional lottery management solution for educational institutions.

---

**Note**: This is a demo application. For production use, additional security measures should be implemented including HTTPS, additional validation, and enhanced authentication mechanisms.
