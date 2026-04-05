-- Create the database
CREATE DATABASE IF NOT EXISTS lottery_management;
USE lottery_management;

-- Create admin table
CREATE TABLE IF NOT EXISTS admins (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    date_registered TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create lotteries table
CREATE TABLE IF NOT EXISTS lotteries (
    lottery_id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    draw_date DATETIME NOT NULL,
    status ENUM('Open', 'Closed', 'Completed') DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create lottery_entries table
CREATE TABLE IF NOT EXISTS lottery_entries (
    entry_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    lottery_id INT NOT NULL,
    entry_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (lottery_id) REFERENCES lotteries(lottery_id)
);

-- Create winners table
CREATE TABLE IF NOT EXISTS winners (
    winner_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    lottery_id INT NOT NULL,
    selected_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (lottery_id) REFERENCES lotteries(lottery_id)
);

-- Insert default admin account (password: admin123)
INSERT INTO admins (username, password) VALUES ('admin', '$2y$10$8K1p/bFhBDKv.5nD.GO4/.H.NTP0ZxbqNs5q4r1fvHm.kJVGJ2W8a');
