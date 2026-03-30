<?php 
session_start();

// Only grab “old” inputs if there was an error
if (isset($_SESSION['login_error'])) {
    $old_username = $_SESSION['old_username'] ?? '';
    $old_email    = $_SESSION['old_email'] ?? '';
} else {
    $old_username = '';
    $old_email    = '';
}

// In any case, clear them now so they don’t stick around
unset($_SESSION['old_username'], $_SESSION['old_email']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Course Management System</title>
  <style>
    body {
      background: linear-gradient(135deg, #74ebd5, #ACB6E5);
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      flex-direction: column;
    }
    h1.title {
      color: #333;
      margin-bottom: px;
      font-weight: 700;
      font-size: 40px;
    }
    .login-container {
      background: white;
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
      text-align: center;
      width: 350px;
    }
    input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
      box-sizing: border-box;
    }
    button {
      background-color: #4b6cb7;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      width: 100%;
      font-size: 16px;
      cursor: pointer;
      margin-top: 10px;
    }
    button:hover { background-color: #182848; }
    .error-message {
      color: red;
      margin-top: 15px;
      font-weight: bold;
      min-height: 24px;
    }
  </style>
  <script>
    function clearErrorOnInput() {
      document.getElementById('error-message').textContent = '';
    }
  </script>
</head>
<body>
  <h1 class="title">Enroll today, lead tomorrow!</h1>

  <div class="login-container">
    <h2>🔒 Login to LearnZone</h2>
    <form action="login_process.php" method="POST">
      <input
        type="text"
        name="username"
        placeholder="Username"
        required
        value="<?php echo htmlspecialchars($old_username); ?>"
      >
      <input
        type="email"
        name="email"
        placeholder="Email"
        required
        value="<?php echo htmlspecialchars($old_email); ?>"
      >
      <input
        type="password"
        name="password"
        placeholder="Password"
        required
        oninput="clearErrorOnInput()"
      >
      <button type="submit">Login</button>
    </form>

    <div id="error-message" class="error-message">
      <?php
        if (isset($_SESSION['login_error'])) {
          echo htmlspecialchars($_SESSION['login_error']);
          unset($_SESSION['login_error']);
        }
      ?>
    </div>
  </div>
</body>
</html>
