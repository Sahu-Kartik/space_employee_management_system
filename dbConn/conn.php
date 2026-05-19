<?php

$server = "localhost:3306";
$db = "snti";
$usr = "root";
$pw = "";

$conn = new mysqli($server,$usr,$pw,$db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Automatically create leaves table if it doesn't exist
$init_leaves_table = "CREATE TABLE IF NOT EXISTS leaves (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    email_id VARCHAR(100), 
    start_date DATE, 
    end_date DATE, 
    reason TEXT, 
    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending', 
    applied_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($init_leaves_table);

// Automatically create attendance and wages tables
$init_wages_table = "CREATE TABLE IF NOT EXISTS wages (
    email_id VARCHAR(100) PRIMARY KEY,
    daily_wage DECIMAL(10,2) DEFAULT 0.00
)";
$conn->query($init_wages_table);

$init_attendance_table = "CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email_id VARCHAR(100),
    att_date DATE,
    check_in TIME,
    check_out TIME,
    UNIQUE KEY emp_date (email_id, att_date)
)";
$conn->query($init_attendance_table);

$init_performance_table = "CREATE TABLE IF NOT EXISTS performance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email_id VARCHAR(100),
    project_name VARCHAR(255),
    stars INT,
    comments TEXT,
    awarded_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($init_performance_table);

?>