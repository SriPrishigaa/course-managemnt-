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

// Get input safely
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$raw_password = $_POST['password'] ?? '';

// Validate inputs
if (!$username || !$email || !$raw_password) {
    $_SESSION['login_error'] = "Please fill all fields.";
    $_SESSION['old_username'] = $username;
    $_SESSION['old_email'] = $email;
    header("Location: login.php");
    exit();
}

// Check for existing user
$check = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
if (!$check) {
    die("Prepare failed: " . $conn->error);
}
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $check->bind_result($id, $fetched_username, $hashed_password);
    $check->fetch();

    if (password_verify($raw_password, $hashed_password)) {
        if ($username === $fetched_username) {
            $_SESSION['username'] = $fetched_username;
            // ✅ Redirect to courses.php after successful login
            header("Location: courses.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Incorrect username for this email.";
        }
    } else {
        $_SESSION['login_error'] = "Incorrect password.";
    }

    $_SESSION['old_username'] = $username;
    $_SESSION['old_email'] = $email;
    header("Location: login.php");
    exit();
} else {
    // Register new user
    $hashed_password = password_hash($raw_password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    if (!$stmt) {
        $_SESSION['login_error'] = "Registration error: " . $conn->error;
        $_SESSION['old_username'] = $username;
        $_SESSION['old_email'] = $email;
        header("Location: login.php");
        exit();
    }
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['username'] = $username;
        // ✅ Redirect to courses.php after successful registration
        header("Location: courses.php");
        exit();
    } else {
        $_SESSION['login_error'] = "Registration error: " . $stmt->error;
        $_SESSION['old_username'] = $username;
        $_SESSION['old_email'] = $email;
        header("Location: login.php");
        exit();
    }
    $stmt->close();
}

$check->close();
$conn->close();
?>
