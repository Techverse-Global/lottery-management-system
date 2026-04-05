<?php
$conn = new mysqli('localhost', 'root', '');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS lottery_management";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select the database
$conn->select_db('lottery_management');

// Create admin table
$sql = "CREATE TABLE IF NOT EXISTS admins (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Admin table created successfully<br>";
} else {
    echo "Error creating admin table: " . $conn->error . "<br>";
}

// Check if admin exists
$result = $conn->query("SELECT * FROM admins WHERE username = 'admin'");

if ($result->num_rows == 0) {
    // Insert admin user
    $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO admins (username, password) VALUES ('admin', '$password_hash')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Admin user created successfully<br>";
    } else {
        echo "Error creating admin user: " . $conn->error . "<br>";
    }
} else {
    echo "Admin user already exists<br>";
}

// Drop tables in correct order
$drop_tables = [
    "DROP TABLE IF EXISTS winners",
    "DROP TABLE IF EXISTS lottery_entries",
    "DROP TABLE IF EXISTS users"
];

foreach ($drop_tables as $sql) {
    if (!$conn->query($sql)) {
        die("Error dropping table: " . $conn->error);
    }
}

// Create tables
$tables = [
    "users" => "CREATE TABLE users (
        user_id INT PRIMARY KEY AUTO_INCREMENT,
        student_id VARCHAR(20) UNIQUE NOT NULL,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        phone VARCHAR(20) NOT NULL,
        password VARCHAR(255) NOT NULL,
        date_registered TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "lotteries" => "CREATE TABLE IF NOT EXISTS lotteries (
        lottery_id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(100) NOT NULL,
        description TEXT,
        draw_date DATETIME NOT NULL,
        status ENUM('Open', 'Closed', 'Completed') DEFAULT 'Open',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",
    
    "lottery_entries" => "CREATE TABLE IF NOT EXISTS lottery_entries (
        entry_id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        lottery_id INT NOT NULL,
        entry_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(user_id),
        FOREIGN KEY (lottery_id) REFERENCES lotteries(lottery_id)
    )",
    
    "winners" => "CREATE TABLE IF NOT EXISTS winners (
        winner_id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        lottery_id INT NOT NULL,
        selected_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(user_id),
        FOREIGN KEY (lottery_id) REFERENCES lotteries(lottery_id)
    )"
];

foreach ($tables as $table => $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "$table table created successfully<br>";
    } else {
        echo "Error creating $table table: " . $conn->error . "<br>";
    }
}

$conn->close();
echo "<br>Setup complete. You can now <a href='admin/login.php'>login to admin panel</a>";
?>
