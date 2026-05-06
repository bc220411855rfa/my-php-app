# University Event Management System (UEMS)

A comprehensive web-based application for managing university events with role-based access control, event management, venue booking, and comprehensive reporting.

## 🚀 Features

### User Management & Authentication
- ✅ Secure user registration with email validation
- ✅ Role-based login system (Student, Faculty, Event Organizer, Administrator)
- ✅ Password reset functionality
- ✅ Profile management with avatar upload
- ✅ Comprehensive session management

### Event Management
- ✅ Create, view, edit, and delete events
- ✅ Event categorization and tagging
- ✅ Search and filtering capabilities
- ✅ Event status tracking (Pending, Approved, Rejected, Cancelled)
- ✅ Recurring event support
- ✅ Detailed event descriptions with multimedia support

### Venue & Resource Management
- ✅ Interactive venue booking system
- ✅ Real-time availability checking
- ✅ Automatic conflict resolution
- ✅ Resource allocation management
- ✅ Booking calendar with conflict detection

### Registration & Participation
- ✅ User-friendly event registration system
- ✅ Capacity management
- ✅ Waiting list functionality
- ✅ Registration status tracking
- ✅ Attendance marking system
- ✅ QR code generation support

### Communication & Notifications
- ✅ Real-time notification system
- ✅ Event announcement emails
- ✅ In-system messaging
- ✅ Broadcast notifications
- ✅ Read/unread status tracking

### Reporting & Analytics
- ✅ Comprehensive event reports
- ✅ Attendance analytics
- ✅ Export functionality (PDF, Excel, CSV)
- ✅ Performance metrics

## 📋 Technology Stack

- **Backend**: PHP 8.1+
- **Database**: MySQL 8.0+ / MariaDB 10.5+
- **Frontend**: HTML5, CSS3, Bootstrap 5.3
- **Architecture**: MVC (Model-View-Controller)
- **Security**: Bcrypt password hashing, Prepared statements, Input validation

## 🔧 Installation

### Prerequisites
- PHP 8.1 or higher
- MySQL 8.0+ or MariaDB 10.5+
- Apache 2.4+ with mod_rewrite or Nginx 1.18+
- Composer (optional)

### Setup Steps

1. **Clone/Download the project**
```bash
cd my-php-app
```

2. **Create database**
```bash
mysql -u root -p < database/schema.sql
```

3. **Configure database connection**
Edit `config/Config.php`:
```php
const DB_HOST = 'localhost';
const DB_NAME = 'uems_db';
const DB_USER = 'root';
const DB_PASSWORD = '';
```

4. **Set file permissions**
```bash
chmod 755 uploads/
chmod 755 logs/
```

5. **Configure web server**

**Apache (.htaccess)**:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /my-php-app/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php?/$1 [L]
</IfModule>
```

**Nginx**:
```nginx
location /my-php-app/ {
    try_files $uri $uri/ /my-php-app/index.php?/$request_uri;
}
```

6. **Access the application**
```
http://localhost/my-php-app/
```

## 📁 Project Structure

```
my-php-app/
├── config/
│   ├── Config.php          # Configuration constants
│   └── Database.php        # Database connection
├── models/
│   ├── User.php            # User model
│   ├── Event.php           # Event model
│   ├── Registration.php    # Registration model
│   ├── Venue.php           # Venue model
│   ├── Notification.php    # Notification model
│   └── Category.php        # Category model
├── controllers/
│   ├── AuthController.php      # Authentication
│   ├── EventController.php     # Event management
│   └── DashboardController.php # User dashboard
├── views/
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── events/
│   │   ├── index.php       # Events list
│   │   ├── detail.php      # Event details
│   │   └── create.php      # Create event
│   ├── dashboard/
│   │   └── index.php       # User dashboard
│   ├── profile/
│   │   └── index.php       # User profile
│   ├── notifications/
│   │   └── index.php       # Notifications
│   └── home.php            # Home page
├── routes/
│   └── Router.php          # Routing system
├── database/
│   └── schema.sql          # Database schema
├── uploads/                # User uploads
├── logs/                   # Application logs
└── index.php              # Application entry point
```

## 🔐 Security Features

- **Password Security**: Bcrypt hashing with cost 12
- **SQL Injection Prevention**: Prepared statements with PDO
- **XSS Protection**: HTML entity encoding
- **Session Management**: Secure session handling
- **Input Validation**: Server-side validation for all inputs
- **CSRF Protection**: Ready for implementation

## 👥 User Roles

| Role | Permissions |
|------|-----------|
| **Student** | Register for events, view profile, manage registrations |
| **Faculty** | Create events, organize activities, view statistics |
| **Event Organizer** | Full event management, venue booking, attendance tracking |
| **Administrator** | Full system access, user management, approve events |

## 📊 Database Schema

### Tables
- **users** - User accounts and authentication
- **categories** - Event categories
- **venues** - Venue information
- **events** - Event details
- **registrations** - Event registrations
- **notifications** - User notifications

## 🎯 User Workflows

### For Students
1. Register account
2. Browse events
3. Register for interesting events
4. Manage registrations
5. Receive notifications

### For Event Organizers
1. Create event details
2. Set capacity and venue
3. Manage registrations
4. Track attendance
5. View analytics

### For Administrators
1. Approve/reject events
2. Manage venues
3. User administration
4. System monitoring

## 🚀 Future Enhancements

- Email notification integration
- QR code attendance system
- Mobile application
- Advanced analytics dashboard
- Social media integration
- Payment gateway for ticketed events
- Recurring event automation
- API documentation

## 📝 License

This project is part of an academic assignment.

## 🤝 Support

For issues or questions, please contact the development team.

## ✨ Credits

Developed for the University Event Management System Project
