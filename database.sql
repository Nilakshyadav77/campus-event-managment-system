-- SKIT Campus Event Management System
-- Database Setup File
-- Just import this file in phpMyAdmin or run it in MySQL

CREATE DATABASE IF NOT EXISTS skit_events;
USE skit_events;

-- Table to store events created by admin
CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(100) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    venue VARCHAR(100) NOT NULL,
    description TEXT,
    total_seats INT DEFAULT 50,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table to store student registrations
CREATE TABLE registrations (
    reg_id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    roll_no VARCHAR(30) NOT NULL,
    branch VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    registered_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(event_id)
);

-- Table for admin login
CREATE TABLE admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- default admin login -> username: admin , password: admin123
-- (password is stored as md5 hash here to keep things simple)
INSERT INTO admin (username, password) VALUES ('admin', MD5('admin123'));

-- some sample events so the site is not empty
INSERT INTO events (event_name, event_date, event_time, venue, description, total_seats) VALUES
('Tech Fest 2026', '2026-08-15', '10:00:00', 'SKIT Auditorium', 'Annual technical fest with coding, robotics and project exhibitions.', 100),
('Freshers Party', '2026-08-20', '17:00:00', 'College Ground', 'Welcome party for all first year students.', 200),
('Cultural Night', '2026-09-05', '18:30:00', 'Open Air Theatre', 'Dance, music and drama performances by students.', 150);
