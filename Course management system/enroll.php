<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$database = "learnzone";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_SESSION['username'] ?? "Guest";
$course = $_POST['course'] ?? null;

if ($course) {
    $stmt = $conn->prepare("INSERT INTO enrollments (username, course_name) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $course);
    $stmt->execute();
    $stmt->close();
}

// Redirect back to dashboard
header("Location: dashboard.php"); // or whatever your dashboard filename is
exit();
