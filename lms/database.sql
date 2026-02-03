-- Create Database
CREATE DATABASE IF NOT EXISTS lms;
USE lms;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emri VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    confirm_password VARCHAR(255) NOT NULL,
    is_admin INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Books Table
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    published_year INT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Reservations Table
CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    status ENUM('pending', 'approved', 'returned') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Create Admin User (username: admin, password: admin123)
INSERT INTO users (emri, username, email, password, confirm_password, is_admin) 
VALUES ('Administrator', 'admin', 'admin@library.local', '$2y$10$0rvCQ5.UT2KxqjxHi8RHmOLsH6j0cXlVH/nsfULaL6N6pDKxjTj6W', '$2y$10$0rvCQ5.UT2KxqjxHi8RHmOLsH6j0cXlVH/nsfULaL6N6pDKxjTj6W', 1);

-- Create Sample User (username: user, password: user123)
INSERT INTO users (emri, username, email, password, confirm_password, is_admin) 
VALUES ('Test User', 'user', 'user@library.local', '$2y$10$3EQj2u5XlVm5V5vWb8J4XOH8d5YvOjX2GlE6Kzw7Vk8X9V0xXZOcK', '$2y$10$3EQj2u5XlVm5V5vWb8J4XOH8d5YvOjX2GlE6Kzw7Vk8X9V0xXZOcK', 0);

-- Sample Books
INSERT INTO books (title, author, category, published_year) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', 'Fiction', 1925),
('To Kill a Mockingbird', 'Harper Lee', 'Fiction', 1960),
('1984', 'George Orwell', 'Science Fiction', 1949),
('Pride and Prejudice', 'Jane Austen', 'Romance', 1813),
('The Catcher in the Rye', 'J.D. Salinger', 'Fiction', 1951),
('Sapiens', 'Yuval Noah Harari', 'Non-Fiction', 2011),
('A Brief History of Time', 'Stephen Hawking', 'Science', 1988),
('The Art of War', 'Sun Tzu', 'Strategy', -500);

-- Sample Reservations
INSERT INTO reservations (book_id, user_id, status) VALUES
(1, 2, 'pending'),
(2, 2, 'approved'),
(3, 2, 'returned');
