# Product Management System

## Table of Contents
1. [System Overview](#system-overview)
2. [Features](#features)
3. [Technology Stack](#technology-stack)
4. [Installation](#installation)
5. [Database Design](#database-design)
6. [System Architecture](#system-architecture)
7. [Functional Requirements](#functional-requirements)
8. [Non-Functional Requirements](#non-functional-requirements)
9. [User Roles & Permissions](#user-roles--permissions)
10. [API Endpoints](#api-endpoints)
11. [Security Features](#security-features)
12. [Default Credentials](#default-credentials)

---

## System Overview

A modern, responsive web-based Product Management System built with PHP and MySQL. The system provides comprehensive product catalog management with role-based access control, real-time search, activity logging, and a professional dark/light theme interface.

### Key Highlights
- **Plug-and-Play**: Auto-initializes database on first run
- **Modern UI**: Professional design with dark/light theme toggle
- **Real-time Search**: Live search with debouncing and caching
- **Role-Based Access**: Admin and User roles with granular permissions
- **Activity Tracking**: Comprehensive audit logging
- **Responsive Design**: Mobile-first approach with CSS Grid layout

---

## Features

### Core Features
- ✅ Product CRUD operations (Create, Read, Update, Delete)
- ✅ User authentication and authorization
- ✅ Role-based access control (Admin/User)
- ✅ Real-time live search with caching
- ✅ Activity logging and audit trail
- ✅ User profile management
- ✅ Pagination for large datasets
- ✅ Dark/light theme with persistent preference
- ✅ Responsive mobile-friendly design

### Admin Features
- User management (view, create, edit, delete users)
- Product management (full CRUD operations)
- Activity log monitoring
- User tracking (created_by, updated_by)
- System settings management

### User Features
- View product catalog
- Search and filter products
- Personal profile management
- Account settings
- View product details

---

## Technology Stack

### Backend
- **PHP 7.4+**: Server-side scripting
- **MySQL 5.7+**: Relational database
- **PDO**: Database abstraction layer

### Frontend
- **HTML5**: Semantic markup
- **CSS3**: Modern styling with CSS Grid and Flexbox
- **Vanilla JavaScript**: No framework dependencies
- **CSS Variables**: Dynamic theming

### Architecture Pattern
- **MVC-inspired**: Separation of concerns
- **Component-based**: Reusable header/footer components
- **RESTful API**: AJAX endpoints for dynamic features

---

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (for Apache)

### Quick Start (Plug-and-Play)

1. **Clone or download the project**
```bash
git clone <repository-url>
cd product-management-system
```

2. **Configure database credentials** (Optional - defaults work with XAMPP/WAMP)
Edit `src/config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'product_management');
define('DB_PORT', 3306);
```

3. **Place in web server directory**
- XAMPP: `C:\xampp\htdocs\product-management`
- WAMP: `C:\wamp64\www\product-management`
- Linux: `/var/www/html/product-management`

4. **Start your web server and MySQL**

5. **Access the application**
```
http://localhost/product-management
```

6. **Database auto-initialization**
The system automatically:
- Creates the database if it doesn't exist
- Creates all required tables
- Inserts default users and sample data
- No manual SQL execution needed!

---

## Database Design

### Entity Relationship Diagram (ERD)

```
┌─────────────────┐         ┌──────────────────┐
│     users       │         │  user_profiles   │
├─────────────────┤         ├──────────────────┤
│ PK id           │────────<│ FK user_id       │
│    username     │    1:1  │    fullname      │
│    password     │         │    email         │
│    role         │         │    phone         │
│    created_at   │         │    address       │
└─────────────────┘         │    city          │
        │                   │    country       │
        │                   │    created_at    │
        │                   │    updated_at    │
        │                   └──────────────────┘
        │
        │ 1:N
        │
        ├──────────────────────────────────┐
        │                                  │
        ▼                                  ▼
┌─────────────────┐              ┌──────────────────┐
│    products     │              │  activity_logs   │
├─────────────────┤              ├──────────────────┤
│ PK id           │              │ PK id            │
│    name         │              │ FK user_id       │
│    description  │              │    username      │
│    price        │              │    action        │
│    quantity     │              │    details       │
│ FK created_by   │──────┐       │    created_at    │
│ FK updated_by   │──────┘       └──────────────────┘
│    created_at   │
│    updated_at   │
└─────────────────┘
```

### Database Schema

#### 1. **users** Table
Stores authentication and authorization data.

| Column      | Type                  | Constraints                    | Description                |
|-------------|-----------------------|--------------------------------|----------------------------|
| id          | INT                   | PRIMARY KEY, AUTO_INCREMENT    | Unique user identifier     |
| username    | VARCHAR(50)           | NOT NULL, UNIQUE               | Login username             |
| password    | VARCHAR(255)          | NOT NULL                       | Hashed password            |
| role        | ENUM('admin','user')  | NOT NULL, DEFAULT 'user'       | User role                  |
| created_at  | TIMESTAMP             | DEFAULT CURRENT_TIMESTAMP      | Account creation timestamp |

**Indexes:**
- `idx_username` on username
- `idx_role` on role

---

#### 2. **user_profiles** Table
Stores user profile and personal information (normalized from users table).

| Column      | Type         | Constraints                    | Description                |
|-------------|--------------|--------------------------------|----------------------------|
| id          | INT          | PRIMARY KEY, AUTO_INCREMENT    | Profile identifier         |
| user_id     | INT          | NOT NULL, UNIQUE, FK           | Reference to users.id      |
| fullname    | VARCHAR(100) | NULL                           | User's full name           |
| email       | VARCHAR(100) | NULL                           | Contact email              |
| phone       | VARCHAR(20)  | NULL                           | Phone number               |
| address     | TEXT         | NULL                           | Street address             |
| city        | VARCHAR(50)  | NULL                           | City                       |
| country     | VARCHAR(50)  | NULL                           | Country                    |
| created_at  | TIMESTAMP    | DEFAULT CURRENT_TIMESTAMP      | Profile creation timestamp |
| updated_at  | TIMESTAMP    | ON UPDATE CURRENT_TIMESTAMP    | Last update timestamp      |

**Foreign Keys:**
- `user_id` REFERENCES `users(id)` ON DELETE CASCADE

**Indexes:**
- `idx_user_id` on user_id

---

#### 3. **products** Table
Stores product catalog information with user tracking.

| Column      | Type          | Constraints                    | Description                |
|-------------|---------------|--------------------------------|----------------------------|
| id          | INT           | PRIMARY KEY, AUTO_INCREMENT    | Product identifier         |
| name        | VARCHAR(255)  | NOT NULL                       | Product name               |
| description | TEXT          | NULL                           | Product description        |
| price       | DECIMAL(10,2) | NOT NULL                       | Product price              |
| quantity    | INT           | NOT NULL, DEFAULT 0            | Stock quantity             |
| created_by  | INT           | NULL, FK                       | User who created product   |
| updated_by  | INT           | NULL, FK                       | User who last updated      |
| created_at  | TIMESTAMP     | DEFAULT CURRENT_TIMESTAMP      | Creation timestamp         |
| updated_at  | TIMESTAMP     | ON UPDATE CURRENT_TIMESTAMP    | Last update timestamp      |

**Foreign Keys:**
- `created_by` REFERENCES `users(id)` ON DELETE SET NULL
- `updated_by` REFERENCES `users(id)` ON DELETE SET NULL

**Indexes:**
- `idx_name` on name
- `idx_quantity` on quantity
- `idx_created_by` on created_by
- `idx_updated_by` on updated_by

---

#### 4. **activity_logs** Table
Stores audit trail of user actions.

| Column      | Type         | Constraints                    | Description                |
|-------------|--------------|--------------------------------|----------------------------|
| id          | INT          | PRIMARY KEY, AUTO_INCREMENT    | Log entry identifier       |
| user_id     | INT          | NULL, FK                       | User who performed action  |
| username    | VARCHAR(50)  | NULL                           | Username (denormalized)    |
| action      | VARCHAR(50)  | NULL                           | Action type                |
| details     | TEXT         | NULL                           | Action details             |
| created_at  | TIMESTAMP    | DEFAULT CURRENT_TIMESTAMP      | Action timestamp           |

**Foreign Keys:**
- `user_id` REFERENCES `users(id)` ON DELETE SET NULL

**Indexes:**
- `idx_user_id` on user_id
- `idx_action` on action
- `idx_created_at` on created_at

---

### Relationships

1. **users ↔ user_profiles** (1:1)
   - One user has exactly one profile
   - CASCADE delete: Deleting user removes profile

2. **users ↔ products** (1:N via created_by)
   - One user can create many products
   - SET NULL on delete: Products remain if user deleted

3. **users ↔ products** (1:N via updated_by)
   - One user can update many products
   - SET NULL on delete: Products remain if user deleted

4. **users ↔ activity_logs** (1:N)
   - One user can have many activity log entries
   - SET NULL on delete: Logs remain for audit trail

---

### Normalization

The database follows **Third Normal Form (3NF)**:

#### 1NF (First Normal Form)
✅ All tables have primary keys
✅ All columns contain atomic values
✅ No repeating groups

#### 2NF (Second Normal Form)
✅ All non-key attributes fully depend on primary key
✅ No partial dependencies

#### 3NF (Third Normal Form)
✅ No transitive dependencies
✅ User profile data separated from authentication data
✅ Username denormalized in activity_logs for performance (acceptable trade-off)

#### Normalization Benefits
- **Data Integrity**: Foreign key constraints prevent orphaned records
- **Reduced Redundancy**: Profile data separated from auth data
- **Maintainability**: Changes to user profiles don't affect authentication
- **Scalability**: Easy to extend with additional profile fields

---

### Conceptual Database Design

#### Design Principles

1. **Separation of Concerns**
   - Authentication data (users) separate from profile data (user_profiles)
   - Product data separate from audit data (activity_logs)

2. **Audit Trail**
   - All products track creator and last updater
   - Activity logs maintain complete action history
   - Timestamps on all tables for temporal tracking

3. **Data Integrity**
   - Foreign key constraints enforce referential integrity
   - ON DELETE CASCADE for dependent data (profiles)
   - ON DELETE SET NULL for historical data (products, logs)

4. **Performance Optimization**
   - Strategic indexes on frequently queried columns
   - Denormalized username in activity_logs for faster queries
   - InnoDB engine for ACID compliance and row-level locking

5. **Character Encoding**
   - UTF-8MB4 for full Unicode support (including emojis)
   - Consistent collation across all tables

---

## System Architecture

### Directory Structure

```
product-management-system/
│
├── app/                          # Application layer
│   ├── admin/                    # Admin-only pages
│   │   ├── activity_log.php      # Activity log viewer
│   │   └── users.php             # User management
│   │
│   ├── api/                      # API endpoints
│   │   └── live-search.php       # Live search endpoint
│   │
│   ├── auth/                     # Authentication pages
│   │   ├── login.php             # Login page
│   │   ├── logout.php            # Logout handler
│   │   └── profile.php           # User profile page
│   │
│   ├── components/               # Reusable components
│   │   ├── header.php            # Navigation header
│   │   └── footer.php            # Page footer
│   │
│   ├── products/                 # Product management
│   │   ├── add.php               # Add product
│   │   ├── edit.php              # Edit product
│   │   ├── delete.php            # Delete product
│   │   └── view.php              # View product details
│   │
│   ├── admin-dashboard.php       # Admin dashboard
│   ├── user-dashboard.php        # User dashboard
│   ├── settings.php              # Account settings
│   └── error.php                 # Error page
│
├── src/                          # Source code (backend logic)
│   ├── config/                   # Configuration files
│   │   ├── database.php          # Database connection & init
│   │   └── logger.php            # Activity logging utility
│   │
│   ├── core/                     # Core functionality
│   │   └── auth.php              # Authentication & authorization
│   │
│   └── utils/                    # Utility functions
│       ├── pagination.php        # Pagination helper
│       └── validator.php         # Input validation
│
├── public/                       # Public assets
│   └── css/
│       └── style.css             # Main stylesheet
│
├── bin/                          # Utility scripts
│   └── server-manager.php        # Server management
│
├── .htaccess                     # Apache configuration
├── .gitignore                    # Git ignore rules
├── index.php                     # Landing page
└── README.md                     # This file
```

### Component Architecture

```
┌─────────────────────────────────────────────────────┐
│                   Presentation Layer                 │
│  (HTML/CSS/JavaScript - User Interface)              │
│  - Dashboards, Forms, Tables, Modals                 │
│  - Dark/Light Theme Toggle                           │
│  - Real-time Search Interface                        │
└──────────────────────┬──────────────────────────────┘
                       │
┌──────────────────────▼──────────────────────────────┐
│                  Application Layer                   │
│  (PHP - Business Logic)                              │
│  - Authentication & Authorization (auth.php)         │
│  - Input Validation (validator.php)                  │
│  - Activity Logging (logger.php)                     │
│  - Pagination (pagination.php)                       │
└──────────────────────┬──────────────────────────────┘
                       │
┌──────────────────────▼──────────────────────────────┐
│                    Data Layer                        │
│  (MySQL - Data Persistence)                          │
│  - PDO Connection (database.php)                     │
│  - CRUD Operations                                   │
│  - Transaction Management                            │
└─────────────────────────────────────────────────────┘
```

---

## Functional Requirements

### FR1: User Authentication
- **FR1.1**: Users must be able to log in with username and password
- **FR1.2**: System must validate credentials against database
- **FR1.3**: System must create session upon successful login
- **FR1.4**: Users must be able to log out
- **FR1.5**: System must redirect unauthenticated users to login page

### FR2: User Authorization
- **FR2.1**: System must support two roles: Admin and User
- **FR2.2**: Admin users must have full CRUD access to products
- **FR2.3**: Regular users must have read-only access to products
- **FR2.4**: System must enforce role-based access control on all pages
- **FR2.5**: System must display appropriate UI elements based on user role

### FR3: Product Management
- **FR3.1**: Admin must be able to create new products
- **FR3.2**: Admin must be able to edit existing products
- **FR3.3**: Admin must be able to delete products
- **FR3.4**: All users must be able to view product catalog
- **FR3.5**: All users must be able to view product details
- **FR3.6**: System must track product creator and last updater
- **FR3.7**: System must validate product data before saving

### FR4: Search Functionality
- **FR4.1**: Users must be able to search products by name or description
- **FR4.2**: Search must update results in real-time (live search)
- **FR4.3**: Search must implement debouncing (300ms delay)
- **FR4.4**: Search must cache results for performance
- **FR4.5**: Search must display loading indicator during search

### FR5: User Profile Management
- **FR5.1**: Users must be able to view their profile
- **FR5.2**: Users must be able to edit their profile information
- **FR5.3**: Users must be able to change their password
- **FR5.4**: System must validate profile data before saving
- **FR5.5**: System must hash passwords before storage

### FR6: User Management (Admin Only)
- **FR6.1**: Admin must be able to view all users
- **FR6.2**: Admin must be able to create new users
- **FR6.3**: Admin must be able to edit user information
- **FR6.4**: Admin must be able to delete users
- **FR6.5**: Admin must be able to change user roles

### FR7: Activity Logging
- **FR7.1**: System must log all significant user actions
- **FR7.2**: Admin must be able to view activity logs
- **FR7.3**: Logs must include user, action, details, and timestamp
- **FR7.4**: Logs must be searchable and filterable
- **FR7.5**: Logs must persist even if user is deleted

### FR8: Pagination
- **FR8.1**: System must paginate large datasets
- **FR8.2**: Users must be able to navigate between pages
- **FR8.3**: System must display current page and total pages
- **FR8.4**: Pagination must preserve search and filter parameters

### FR9: Theme Management
- **FR9.1**: Users must be able to toggle between light and dark themes
- **FR9.2**: System must persist theme preference
- **FR9.3**: Theme must apply consistently across all pages
- **FR9.4**: Theme toggle must be accessible from all pages

---

## Non-Functional Requirements

### NFR1: Performance
- **NFR1.1**: Page load time must be under 2 seconds
- **NFR1.2**: Search results must appear within 500ms
- **NFR1.3**: Database queries must use indexes for optimization
- **NFR1.4**: Search must implement caching to reduce server load
- **NFR1.5**: System must handle 100+ concurrent users

### NFR2: Security
- **NFR2.1**: Passwords must be hashed using bcrypt
- **NFR2.2**: All user inputs must be sanitized and validated
- **NFR2.3**: SQL injection must be prevented using prepared statements
- **NFR2.4**: XSS attacks must be prevented using output escaping
- **NFR2.5**: CSRF protection must be implemented on forms
- **NFR2.6**: Session management must be secure
- **NFR2.7**: Sensitive data must not be exposed in URLs

### NFR3: Usability
- **NFR3.1**: Interface must be intuitive and user-friendly
- **NFR3.2**: Error messages must be clear and actionable
- **NFR3.3**: Success feedback must be provided for all actions
- **NFR3.4**: Loading indicators must be shown during async operations
- **NFR3.5**: Forms must have client-side validation
- **NFR3.6**: UI must follow consistent design patterns

### NFR4: Reliability
- **NFR4.1**: System must have 99.9% uptime
- **NFR4.2**: Database must auto-initialize on first run
- **NFR4.3**: System must handle errors gracefully
- **NFR4.4**: Failed operations must not corrupt data
- **NFR4.5**: Activity logging failures must not break application

### NFR5: Maintainability
- **NFR5.1**: Code must follow consistent naming conventions
- **NFR5.2**: Functions must be modular and reusable
- **NFR5.3**: Database schema must be normalized
- **NFR5.4**: Configuration must be centralized
- **NFR5.5**: Code must be well-commented

### NFR6: Scalability
- **NFR6.1**: Database must support thousands of products
- **NFR6.2**: System must support hundreds of users
- **NFR6.3**: Activity logs must be archivable
- **NFR6.4**: Database must use InnoDB for better concurrency

### NFR7: Compatibility
- **NFR7.1**: System must work on PHP 7.4+
- **NFR7.2**: System must work on MySQL 5.7+
- **NFR7.3**: UI must work on modern browsers (Chrome, Firefox, Safari, Edge)
- **NFR7.4**: UI must be responsive on mobile devices
- **NFR7.5**: System must work on Windows, Linux, and macOS servers

### NFR8: Accessibility
- **NFR8.1**: UI must have sufficient color contrast
- **NFR8.2**: Forms must have proper labels
- **NFR8.3**: Interactive elements must be keyboard accessible
- **NFR8.4**: Dark theme must maintain readability

### NFR9: Portability
- **NFR9.1**: System must be plug-and-play (no manual setup)
- **NFR9.2**: Database credentials must be easily configurable
- **NFR9.3**: System must work with default XAMPP/WAMP settings
- **NFR9.4**: No external dependencies required

---

## User Roles & Permissions

### Admin Role

| Feature                  | Permission |
|--------------------------|------------|
| View Products            | ✅ Yes     |
| Add Products             | ✅ Yes     |
| Edit Products            | ✅ Yes     |
| Delete Products          | ✅ Yes     |
| View Users               | ✅ Yes     |
| Add Users                | ✅ Yes     |
| Edit Users               | ✅ Yes     |
| Delete Users             | ✅ Yes     |
| View Activity Logs       | ✅ Yes     |
| Search Products          | ✅ Yes     |
| Edit Own Profile         | ✅ Yes     |
| Change Own Password      | ✅ Yes     |
| Access Admin Dashboard   | ✅ Yes     |
| Access User Dashboard    | ❌ No      |

### User Role

| Feature                  | Permission |
|--------------------------|------------|
| View Products            | ✅ Yes     |
| Add Products             | ❌ No      |
| Edit Products            | ❌ No      |
| Delete Products          | ❌ No      |
| View Users               | ❌ No      |
| Add Users                | ❌ No      |
| Edit Users               | ❌ No      |
| Delete Users             | ❌ No      |
| View Activity Logs       | ❌ No      |
| Search Products          | ✅ Yes     |
| Edit Own Profile         | ✅ Yes     |
| Change Own Password      | ✅ Yes     |
| Access Admin Dashboard   | ❌ No      |
| Access User Dashboard    | ✅ Yes     |

---

## API Endpoints

### Live Search API

**Endpoint**: `/app/api/live-search.php`

**Method**: GET

**Parameters**:
- `search` (string, optional): Search query
- `page` (int, optional): Page number (default: 1)
- `limit` (int, optional): Results per page (default: 10)

**Response** (JSON):
```json
{
  "success": true,
  "products": [
    {
      "id": 1,
      "name": "Product Name",
      "description": "Product description",
      "price": "99.99",
      "quantity": 10,
      "created_by": 1,
      "updated_by": 1,
      "creator_name": "Admin User",
      "updater_name": "Admin User",
      "created_at": "2024-01-01 12:00:00",
      "updated_at": "2024-01-01 12:00:00"
    }
  ],
  "pagination": {
    "current_page": 1,
    "total_pages": 5,
    "total_products": 50,
    "per_page": 10
  }
}
```

**Error Response**:
```json
{
  "success": false,
  "error": "Error message"
}
```

---

## Security Features

### 1. Password Security
- Passwords hashed using `password_hash()` with bcrypt
- Minimum password length: 6 characters
- Password verification using `password_verify()`

### 2. SQL Injection Prevention
- All queries use PDO prepared statements
- User inputs bound as parameters
- No direct SQL string concatenation

### 3. XSS Prevention
- All outputs escaped using `htmlspecialchars()`
- ENT_QUOTES flag for comprehensive escaping
- UTF-8 encoding specified

### 4. Session Security
- Session started on all authenticated pages
- Session variables used for user state
- Session destroyed on logout

### 5. Access Control
- Role-based authorization on every page
- `requireLogin()` and `requireAdmin()` guards
- Unauthorized access redirects to error page

### 6. Input Validation
- Server-side validation for all inputs
- Email validation using `filter_var()`
- Numeric validation for prices and quantities
- String length validation

### 7. Error Handling
- Database errors caught and handled gracefully
- User-friendly error messages
- Sensitive information not exposed in errors

---

## Default Credentials

### Admin Account
- **Username**: `admin`
- **Password**: `admin123`
- **Role**: Admin
- **Full Name**: System Administrator
- **Email**: admin@example.com

### Regular User Account
- **Username**: `user`
- **Password**: `user123`
- **Role**: User
- **Full Name**: John Doe
- **Email**: john.doe@example.com

### Manager Account
- **Username**: `manager`
- **Password**: `manager123`
- **Role**: Admin
- **Full Name**: Jane Smith
- **Email**: jane.smith@example.com

**⚠️ IMPORTANT**: Change these default passwords immediately in production!

---

## Usage Guide

### For Administrators

1. **Login** with admin credentials
2. **Dashboard** shows product catalog with full controls
3. **Add Product**: Click "Add Product" button
4. **Edit Product**: Click edit icon on any product
5. **Delete Product**: Click delete icon (with confirmation)
6. **Manage Users**: Navigate to "Users" in footer
7. **View Logs**: Navigate to "Activity Log" in footer
8. **Search**: Use search bar for real-time filtering

### For Regular Users

1. **Login** with user credentials
2. **Dashboard** shows read-only product catalog
3. **View Details**: Click on any product to see full details
4. **Search**: Use search bar to find products
5. **Profile**: Click username to edit profile
6. **Settings**: Access account settings from footer

---

## Development Notes

### Adding New Features

1. **New Page**: Create in appropriate `app/` subdirectory
2. **Include Auth**: Add `require_once` for auth.php
3. **Add Guards**: Use `requireLogin()` or `requireAdmin()`
4. **Include Components**: Use header.php and footer.php
5. **Log Actions**: Use `logActivity()` for audit trail

### Database Modifications

1. **Edit Schema**: Modify `initializeDatabase()` in database.php
2. **Drop Database**: Delete `product_management` database
3. **Restart**: Access application to auto-reinitialize
4. **Verify**: Check tables and data

### Styling Changes

1. **Edit CSS**: Modify `public/css/style.css`
2. **Use Variables**: Leverage CSS custom properties
3. **Test Themes**: Check both light and dark modes
4. **Responsive**: Test on mobile breakpoints

---

## Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check credentials in `src/config/database.php`
- Ensure MySQL port 3306 is not blocked

### Login Not Working
- Clear browser cookies and cache
- Verify users table has data
- Check password hashing in database

### Search Not Working
- Check browser console for JavaScript errors
- Verify `app/api/live-search.php` is accessible
- Check database connection

### Theme Not Persisting
- Enable browser localStorage
- Check browser console for errors
- Clear browser cache

### Styling Issues
- Hard refresh browser (Ctrl+F5)
- Check `public/css/style.css` is loading
- Verify file permissions

---

## Performance Optimization

### Database Optimization
- Indexes on frequently queried columns
- InnoDB engine for row-level locking
- Prepared statements for query caching

### Frontend Optimization
- CSS minification (production)
- JavaScript debouncing for search
- Request caching with Map object
- AbortController for request cancellation

### Caching Strategy
- Search results cached (20 entries)
- Theme preference in localStorage
- Session-based user state

---

## Future Enhancements

### Planned Features
- [ ] Product categories and tags
- [ ] Advanced filtering (price range, stock status)
- [ ] Product images upload
- [ ] Export data (CSV, PDF)
- [ ] Email notifications
- [ ] Password reset functionality
- [ ] Two-factor authentication
- [ ] API rate limiting
- [ ] Bulk product operations
- [ ] Advanced reporting and analytics

### Technical Improvements
- [ ] Implement proper MVC framework
- [ ] Add unit tests
- [ ] Implement CI/CD pipeline
- [ ] Add Docker support
- [ ] Implement Redis caching
- [ ] Add API documentation (Swagger)
- [ ] Implement WebSocket for real-time updates

---

## License

This project is open-source and available for educational purposes.

---

## Support

For issues, questions, or contributions, please contact the development team.

---

**Last Updated**: April 2026
**Version**: 1.0.0
**Author**: Development Team
