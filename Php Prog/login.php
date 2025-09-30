<?php
session_start();

// Dummy credentials (keep as you have)
$valid_username = "admin";
$valid_password = "1234";

$error = "";

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (empty($username) || empty($password)) {
        $error = "All fields are required!";
    } else {
        if ($username === $valid_username && $password === $valid_password) {
            $_SESSION["username"] = $username;

            // <-- REDIRECT TO YOUR HOSTED RESUME HERE
            header("Location: https://your-hosted-resume.com"); // replace with your actual resume URL
            exit();
        } else {
            $error = "Invalid username or password!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Resume</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* KEEP ALL YOUR ORIGINAL DESIGN */
    body {
      font-family: Arial, sans-serif;
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #0d1117, #161b22, #0d1117);
      background-size: 400% 400%;
      animation: gradient 15s ease infinite;
    }
    @keyframes gradient {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }
    .login-card {
      position: relative;
      width: 350px;
      padding: 40px 30px;
      border-radius: 20px;
      backdrop-filter: blur(12px);
      background: rgba(22, 27, 34, 0.85);
      box-shadow: 0 8px 32px rgba(0, 122, 204, 0.4);
      text-align: center;
      color: #e6edf3;
    }
    .avatar {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: #0d1117;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: -70px auto 20px auto;
      border: 3px solid #58a6ff;
    }
    .avatar i {
      font-size: 40px;
      color: #58a6ff;
    }
    .login-card input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 8px;
      background: #0d1117;
      color: #e6edf3;
      border: 1px solid #30363d;
    }
    .login-card input:focus {
      outline: none;
      border-color: #58a6ff;
      box-shadow: 0 0 6px #58a6ff;
    }
    .login-card button {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      border: none;
      border-radius: 8px;
      background: #58a6ff;
      color: #0d1117;
      font-weight: bold;
      cursor: pointer;
    }
    .login-card button:hover {
      background: #79c0ff;
    }
    .options {
      display: flex;
      justify-content: space-between;
      font-size: 13px;
      margin-top: 10px;
      color: #8b949e;
    }
    .options a {
      color: #58a6ff;
      text-decoration: none;
    }
    .error {
      color: #ff7b72;
      margin-top: 10px;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="avatar">
      <i class="fa fa-user"></i>
    </div>
    <form method="POST" action="">
      <input type="text" name="username" placeholder="Email ID" required>
      <input type="password" name="password" placeholder="Password" required>
      <div class="options">
        <label><input type="checkbox"> Remember me</label>
        <a href="#">Forgot Password?</a>
      </div>
      <button type="submit">LOGIN</button>
    </form>
    <?php if ($error): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>
  </div>
</body>
</html>
