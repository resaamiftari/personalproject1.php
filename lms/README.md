# Library Management System

A comprehensive web-based library management system built with HTML, CSS, PHP, and MySQL.

## Features

- **User Authentication**
  - User registration
  - Login system with password hashing
  - Admin and regular user roles

- **Dashboard**
  - Welcome page with statistics
  - Quick access to all features
  - Different views for admin and regular users

- **Book Management (Admin Only)**
  - Add new books
  - Edit existing books
  - Delete books
  - Upload book cover images

- **Book Browsing**
  - View all books
  - Search by title, author, or category
  - Filter by category

- **Reservations**
  - Users can reserve books
  - View personal reservations
  - Check reservation status (pending, approved, returned)

- **Admin Reservation Management**
  - View all reservations
  - Update reservation status
  - Approve or mark books as returned

## Installation

### Prerequisites
- XAMPP or WAMP server
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Setup Steps

1. **Navigate to XAMPP/WAMP htdocs folder:**
   ```
   C:\xampp\htdocs\php (for XAMPP)
   C:\wamp\www (for WAMP)
   ```

2. **Copy the `lms` project folder to the above directory**

3. **Create the database:**
   - Start your XAMPP/WAMP server
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `lms`
   - Import the `database.sql` file from the project folder
   - Or run the SQL commands manually in phpMyAdmin

4. **Access the application:**
   ```
   http://localhost/php/lms
   ```

## Default Login Credentials

### Admin User
- **Username:** admin
- **Password:** admin123

### Regular User
- **Username:** user
- **Password:** user123

## Project Structure

```
lms/
├── css/
│   └── style.css           # All stylesheets
├── includes/
│   ├── db.php              # Database connection
│   └── session.php         # Session management
├── uploads/                # Book cover images storage
├── index.php               # Entry point (redirects to login/dashboard)
├── login.php               # Login page
├── register.php            # Registration page
├── logout.php              # Logout functionality
├── dashboard.php           # Main dashboard
├── books.php               # View all books
├── addBook.php             # Add new book (admin)
├── editBook.php            # Edit book (admin)
├── deleteBook.php          # Delete book (admin)
├── manageBooks.php         # Manage books list (admin)
├── reserveBook.php         # Reserve a book
├── myReservations.php      # View user's reservations
├── manageReservations.php  # Manage reservations (admin)
├── database.sql            # Database schema and sample data
└── README.md               # This file
```

## Database Schema

### users table
- `id` - Primary key
- `emri` - Full name
- `username` - Unique username
- `email` - Unique email
- `password` - Hashed password
- `confirm_password` - Confirm password
- `is_admin` - Admin flag (0 = user, 1 = admin)

### books table
- `id` - Primary key
- `title` - Book title
- `author` - Author name
- `category` - Book category
- `published_year` - Publication year
- `image` - Cover image filename

### reservations table
- `id` - Primary key
- `book_id` - Foreign key to books
- `user_id` - Foreign key to users
- `status` - Reservation status (pending, approved, returned)

## Usage Guide

### For Regular Users
1. Register or login with provided credentials
2. Browse available books
3. Search for books by title, author, or category
4. Reserve a book (one active reservation per book)
5. View your reservations and their status

### For Admins
1. Login with admin credentials
2. Add new books with cover images
3. Edit book information
4. Delete books (also removes related reservations)
5. View all user reservations
6. Update reservation status (pending → approved → returned)

## Security Features

- Password hashing using PHP's password_hash()
- Input validation and sanitization
- Prepared statements to prevent SQL injection
- Session-based authentication
- Role-based access control

## Browser Compatibility

- Chrome
- Firefox
- Safari
- Edge

## Notes

- The uploads folder must have write permissions for image uploads
- Maximum image size: 5MB
- Allowed image formats: JPG, JPEG, PNG, GIF

## License

This project is free to use and modify.

## Support

For issues or questions, please contact the development team.
