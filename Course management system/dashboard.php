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

// Fetch all enrollments
$all_enrollments = [];
$stmt = $conn->prepare("SELECT username, course_name FROM enrollments ORDER BY username");
$stmt->execute();
$result = $stmt->get_result();
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $all_enrollments[] = $row;
    }
}
$stmt->close();
$conn->close();

// Hardcoded course list
$hardcodedCourses = [
    "HTML & CSS Basics" => "Learn the building blocks of web design using HTML and CSS.",
    "JavaScript Essentials" => "Master the core concepts of JavaScript for dynamic websites.",
    "Python for Beginners" => "Start coding with Python, perfect for absolute beginners.",
    "C Programming" => "Understand the fundamentals of the powerful C language.",
    "Java Fundamentals" => "Dive into Java with OOP concepts and real-world examples.",
    "React.js Crash Course" => "Create fast, modern web apps using React.js.",
    "SQL & Database Design" => "Design and query relational databases using SQL.",
    "Cybersecurity Basics" => "Understand threats and learn how to secure systems.",
    "Mobile App Development" => "Build apps for Android and iOS using modern tools.",
    "Machine Learning Intro" => "Explore AI through supervised and unsupervised learning.",
    "Data Structures in C" => "Implement stacks, queues, and trees in C.",
    "Operating Systems" => "Learn how OSes manage hardware and processes.",
    "Cloud Computing Basics" => "Introduction to AWS, Azure, and cloud architecture.",
    "Artificial Intelligence" => "Study AI models, agents, and intelligent behavior.",
    "Git & GitHub Essentials" => "Manage code with Git and collaborate using GitHub.",
    "Django for Web Development" => "Build secure, scalable web apps with Django.",
    "Bootstrap Design Mastery" => "Design responsive websites with Bootstrap 5.",
    "Advanced Java Programming" => "Take your Java skills to the next level.",
    "Linux Command Line" => "Master file handling and scripting in Linux CLI.",
    "Ethical Hacking Basics" => "Learn legal and ethical hacking techniques.",
    "Unity Game Development" => "Create 2D/3D games using Unity Engine.",
    "NoSQL with MongoDB" => "Work with flexible document-based NoSQL databases.",
    "Natural Language Processing" => "Teach machines to understand human language.",
    "Firebase for Beginners" => "Use Firebase for real-time databases and hosting.",
    "Flask Python Web Apps" => "Build lightweight web applications with Flask.",
    "Excel for Data Analysis" => "Use Excel for sorting, filtering, and charts.",
    "Power BI Essentials" => "Visualize data and create dashboards in Power BI.",
    "IoT with Raspberry Pi" => "Connect sensors and create IoT projects with Pi.",
    "Data Science with R" => "Analyze and visualize data using R programming.",
    "Deep Learning with TensorFlow" => "Build deep neural networks with TensorFlow."
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Course Management System</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background:rgb(175, 175, 187);
            scroll-behavior: smooth;
        }
        header {
            position: fixed;
            top: 0; left: 0; right: 0;
            background:rgb(119, 148, 216);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        header h1 { margin: 0; font-size: 24px; }
        nav a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        nav a:hover, nav a.active {
            text-decoration: underline;
            color: #a9c1f3;
        }
        .container {
            padding: 100px 30px 30px 30px;
            max-width: 1000px;
            margin: auto;
        }
        section { margin-bottom: 60px; }
        h2 { color: #333; margin-bottom: 10px; }
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        .course-card {
            background: white;
            border: 2px solidrgb(142, 168, 230);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .course-card:hover { transform: scale(1.05); background-color: #e8f0fe; }
        .course-title { font-size: 18px; font-weight: bold; color:rgb(30, 95, 238); }
        .course-desc { font-size: 14px; color: #333; margin: 10px 0; }
        .course-card form { margin-top: 10px; }
        .course-card button {
            background-color: #4CAF50;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .course-card button:hover { background-color: #388E3C; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        .anchor-offset {
            display: block;
            position: relative;
            top: -85px;
            visibility: hidden;
        }
    </style>
</head>
<body>

<header>
    <h1>Course Management System </h1>
    <nav>
        <a href="#home" class="active">Home</a>
        <a href="#courses">Available Courses</a>
        <a href="#enrolled_students">Enrolled Students</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<div class="container">
    <span id="home" class="anchor-offset"></span>    
    <section>
  <div style="
    margin-top: -50px;
    width: 100vw;
    position: relative;
    left: 50%;
    margin-left: -50vw;
    overflow: visible;
    padding-bottom: 10px;">
    
    <img src="front.PNG" alt="Banner" 
      style="
        width: 100%;
  max-height: 400px;
  object-fit: cover;
  border-radius: 8px;
  filter: brightness(70%);">
  </div>
</section>


    <span id="courses" class="anchor-offset"></span>
    <section>
        <h2>📘 Available Courses</h2>
        <div class="course-grid">
            <?php foreach ($hardcodedCourses as $course => $desc): ?>
                <div class="course-card">
                    <div class="course-title"><?php echo htmlspecialchars($course); ?></div>
                    <div class="course-desc"><?php echo htmlspecialchars($desc); ?></div>
                
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <span id="enrolled_students" class="anchor-offset"></span>
    <section>
        <h2>👥 Enrolled Students</h2>
        <?php
// Group courses by username
$grouped = [];
foreach ($all_enrollments as $entry) {
    $user = $entry['username'];
    $course = $entry['course_name'];
    if (!isset($grouped[$user])) {
        $grouped[$user] = [];
    }
    $grouped[$user][] = $course;
}
?>

<?php if (!empty($grouped)): ?>
    <table>
        <thead>
            <tr><th>Student Username</th><th>Enrolled Courses</th></tr>
        </thead>
        <tbody>
            <?php foreach ($grouped as $username => $courses): ?>
                <tr>
                    <td><?php echo htmlspecialchars($username); ?></td>
                    <td><?php echo htmlspecialchars(implode(', ', $courses)); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No students have enrolled yet.</p>
<?php endif; ?>

    </section>
</div>

</body>
</html>
