CREATE DATABASE IF NOT EXISTS society_db;
USE society_db;

-- Table for users (Admins/Staff)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('admin', 'staff') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for society members (Residents)
CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flat_no VARCHAR(20) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    contact_no VARCHAR(15),
    email VARCHAR(100),
    occupants_count INT DEFAULT 1,
    status ENUM('owner', 'tenant') DEFAULT 'owner',
    join_date DATE
);

-- Table for notices
CREATE TABLE IF NOT EXISTS notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    expiry_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for maintenance bills
CREATE TABLE IF NOT EXISTS maintenance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT,
    amount DECIMAL(10, 2) NOT NULL,
    due_date DATE,
    status ENUM('paid', 'unpaid') DEFAULT 'unpaid',
    payment_date DATE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);

-- Insert a default admin user (password: admin123)
INSERT INTO users (username, password, full_name, role) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin');

-- Sample Data
INSERT INTO members (flat_no, full_name, contact_no, email, occupants_count, status, join_date) 
VALUES 
('A-101', 'John Doe', '9876543210', 'john@example.com', 4, 'owner', '2023-01-15'),
('B-202', 'Jane Smith', '9123456789', 'jane@example.com', 2, 'tenant', '2023-05-10');

INSERT INTO notices (title, content, expiry_date) 
VALUES 
('Annual General Meeting', 'The AGM will be held on Sunday at 10 AM in the clubhouse.', '2026-05-20'),
('Water Tank Cleaning', 'Water supply will be interrupted on Tuesday from 10 AM to 2 PM.', '2026-05-15');

INSERT INTO maintenance (member_id, amount, due_date, status) 
VALUES 
(1, 1500.00, '2026-05-30', 'unpaid'),
(2, 1200.00, '2026-05-30', 'paid');
