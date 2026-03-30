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

// User must be logged in
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

$username = $_SESSION['username'];

// ✅ Courses with duration
$courses = [
  "HTML & CSS Basics" => "3 weeks",
  "JavaScript Essentials" => "4 weeks",
  "Python for Beginners" => "5 weeks",
  "C Programming" => "4 weeks",
  "Java Fundamentals" => "4 weeks",
  "React.js Crash Course" => "3 weeks",
  "SQL & Database Design" => "2 weeks",
  "Cybersecurity Basics" => "3 weeks",
  "Mobile App Development" => "4 weeks",
  "Machine Learning Intro" => "6 weeks",
  "Data Structures in C" => "4 weeks",
  "Operating Systems" => "3 weeks",
  "Cloud Computing Basics" => "2 weeks",
  "Artificial Intelligence" => "5 weeks",
  "Git & GitHub Essentials" => "1 week",
  "Django for Web Development" => "3 weeks",
  "Bootstrap Design Mastery" => "2 weeks",
  "Advanced Java Programming" => "5 weeks",
  "Linux Command Line" => "2 weeks",
  "Ethical Hacking Basics" => "3 weeks",
  "Unity Game Development" => "4 weeks",
  "NoSQL with MongoDB" => "3 weeks",
  "Natural Language Processing" => "4 weeks",
  "Firebase for Beginners" => "2 weeks",
  "Flask Python Web Apps" => "2 weeks",
  "Excel for Data Analysis" => "2 weeks",
  "Power BI Essentials" => "2 weeks",
  "IoT with Raspberry Pi" => "3 weeks",
  "Data Science with R" => "4 weeks",
  "Deep Learning with TensorFlow" => "6 weeks"
];

// Handle enroll form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['course_name'])) {
  $course_name = $_POST['course_name'];

  $check = $conn->prepare("SELECT id FROM enrollments WHERE username = ? AND course_name = ?");
  if (!$check) die("Prepare failed: " . $conn->error);
  $check->bind_param("ss", $username, $course_name);
  $check->execute();
  $check->store_result();

  if ($check->num_rows === 0) {
    $stmt = $conn->prepare("INSERT INTO enrollments (username, course_name) VALUES (?, ?)");
    if (!$stmt) die("Prepare failed: " . $conn->error);
    $stmt->bind_param("ss", $username, $course_name);
    $stmt->execute();
    $stmt->close();
  }
  $check->close();

  header("Location: courses.php");
  exit();
}

// Fetch enrolled courses
$enrolled_courses = [];
$result = $conn->prepare("SELECT course_name FROM enrollments WHERE username = ?");
if (!$result) die("Prepare failed: " . $conn->error);
$result->bind_param("s", $username);
$result->execute();
$result->bind_result($course);
while ($result->fetch()) {
  $enrolled_courses[] = $course;
}
$result->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Courses - LearnZone</title>
  <style>
    body {
      background: linear-gradient(to right, rgb(182, 223, 247), rgb(165, 209, 230));
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 20px;
    }
    h1 {
      text-align: center;
      color: #333;
    }
    h2 {
      margin-top: 40px;
      color: #222;
    }
    .course-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    .course-card {
      background-color: #fff;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      text-align: center;
      transition: transform 0.3s;
    }
    .course-card:hover {
      transform: scale(1.05);
    }
    .course-title {
      font-weight: bold;
      margin-bottom: 10px;
      color: #4b4b4b;
    }
    .course-duration {
      font-size: 14px;
      color: #666;
      margin-bottom: 10px;
    }
    .enroll-btn {
      background-color: #4CAF50;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }
    .enroll-btn:hover {
      background-color: #388E3C;
    }
    .enrolled-label {
      background-color: #aaa;
      color: white;
      padding: 10px;
      border-radius: 8px;
      display: inline-block;
    }
  </style>
</head>
<body>
  <h1>📚 Welcome, <?php echo htmlspecialchars($username); ?>!</h1>

  <?php if (!empty($enrolled_courses)) : ?>
    <h2>✅ Enrolled Courses</h2>
    <div class="course-grid">
      <?php foreach ($enrolled_courses as $course): ?>
        <div class="course-card">
          <div class="course-title"><?php echo htmlspecialchars($course); ?></div>
          <div class="course-duration">⏱ Duration: <?php echo htmlspecialchars($courses[$course]); ?></div>
          <div class="enrolled-label">Enrolled</div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <h2>📘 Available Courses</h2>
  <div class="course-grid">
    <?php foreach ($courses as $course => $duration): ?>
      <?php if (!in_array($course, $enrolled_courses)): ?>
        <div class="course-card">
          <div class="course-title"><?php echo htmlspecialchars($course); ?></div>
          <div class="course-duration">⏱ Duration: <?php echo htmlspecialchars($duration); ?></div>
          <form method="POST" style="margin:0;">
            <input type="hidden" name="course_name" value="<?php echo htmlspecialchars($course); ?>">
            <button class="enroll-btn" type="submit">Enroll</button>
          </form>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</body>
</html>
