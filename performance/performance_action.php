<?php
session_start();
require "../dbConn/conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"] ?? '';

    if ($action == "add_stars") {
        if (!isset($_SESSION["User"])) { header("Location: ../auth/admin_login.php"); exit(); }
        
        $email_id = $_POST["emp_email"];
        $project_name = mysqli_real_escape_string($conn, $_POST["project_name"]);
        $stars = intval($_POST["stars"]);
        $comments = mysqli_real_escape_string($conn, $_POST["comments"]);
        
        if ($stars < 1) $stars = 1;
        if ($stars > 5) $stars = 5;
        
        $query = "INSERT INTO performance (email_id, project_name, stars, comments) VALUES ('$email_id', '$project_name', '$stars', '$comments')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Stars awarded successfully!'); window.location.href='admin_performance.php';</script>";
        } else {
            echo "<script>alert('Error awarding stars.'); window.location.href='admin_performance.php';</script>";
        }
        exit();
    }
} else {
    header("Location: ../index.html");
    exit();
}
?>
