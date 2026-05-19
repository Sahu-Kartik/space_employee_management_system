<?php
session_start();
require "../dbConn/conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"] ?? '';

    // Employee Actions
    if ($action == "check_in") {
        if (!isset($_SESSION["Email_Id"])) { header("Location: ../auth/login.php"); exit(); }
        $email_id = $_SESSION["Email_Id"];
        $date = date("Y-m-d");
        $time = date("H:i:s");
        
        $query = "INSERT INTO attendance (email_id, att_date, check_in) VALUES ('$email_id', '$date', '$time') ON DUPLICATE KEY UPDATE check_in = VALUES(check_in)";
        mysqli_query($conn, $query);
        header("Location: employee_attendance.php");
        exit();
    } 
    elseif ($action == "check_out") {
        if (!isset($_SESSION["Email_Id"])) { header("Location: ../auth/login.php"); exit(); }
        $email_id = $_SESSION["Email_Id"];
        $date = date("Y-m-d");
        $time = date("H:i:s");
        
        $query = "UPDATE attendance SET check_out = '$time' WHERE email_id = '$email_id' AND att_date = '$date'";
        mysqli_query($conn, $query);
        header("Location: employee_attendance.php");
        exit();
    }
    // Admin Actions
    elseif ($action == "update_wage") {
        if (!isset($_SESSION["User"])) { header("Location: ../auth/admin_login.php"); exit(); }
        $email_id = $_POST["emp_email"];
        $daily_wage = floatval($_POST["daily_wage"]);
        
        $query = "INSERT INTO wages (email_id, daily_wage) VALUES ('$email_id', '$daily_wage') ON DUPLICATE KEY UPDATE daily_wage = VALUES(daily_wage)";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Wage updated successfully.'); window.location.href='admin_attendance.php';</script>";
        } else {
            echo "<script>alert('Error updating wage.'); window.location.href='admin_attendance.php';</script>";
        }
        exit();
    }
} else {
    header("Location: ../index.html");
    exit();
}
?>
