<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$dbusername = "root";   // XAMPP default
$dbpassword = "";       // XAMPP default
$dbname = "crime_db";   // Your DB name

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$login_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Fetch stored password for given username
    $stmt = $conn->prepare("SELECT password FROM users WHERE username=?");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($db_password);
        $stmt->fetch();

        // If signup stored plain text passwords
        if ($password === $db_password) {
            $_SESSION['username'] = $username;
            echo "<script>
                    alert('Login Successful! Redirecting to Dashboard...');
                    window.location.href = 'dashboard.php';
                  </script>";
            exit();
        } 
        // If signup used password_hash()
        elseif (password_verify($password, $db_password)) {
            $_SESSION['username'] = $username;
            echo "<script>
                    alert('Login Successful! Redirecting to Dashboard...');
                    window.location.href = 'dashboard.php';
                  </script>";
            exit();
        } 
        else {
            $login_message = "Invalid password!";
        }
    } else {
        $login_message = "No user found with this username!";
    }

    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #f1f1f1ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: gradientShift 10s ease-in-out infinite;
    }
    @keyframes gradientShift {
            0%, 100% { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
            50% { background: linear-gradient(135deg, #764ba2 0%, #667eea 100%); }
        }

    .login-box {
      background-color: rgba(0, 0, 0, 0.6);
      padding: 40px;
      border-radius: 10px;
      color: white;
      width: 300px;
      box-shadow: 0 0 15px rgba(235, 232, 232, 0.5);
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 25px;
    }

    .login-box input[type="text"],
    .login-box input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: none;
      border-radius: 5px;
    }

    .login-box button {
      width: 100%;
      padding: 10px;
      background: #00bcd4;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-top: 15px;
    }

    .login-box button:hover {
      background: #0097a7;
      color:#fff;
    }
     .login-box a{
      color: #d8a0f1ff;
     }
    .error {
      color: #ff4444;
      font-size: 14px;
      text-align: center;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>
    <form method="POST" action="">
      <input type="text" placeholder="Username" name="username" required>
      <input type="password" placeholder="Password" name="password" required>
      <button type="submit">Login</button>
    </form>
    <?php if (!empty($login_message)) { echo "<p class='error'>$login_message</p>"; } ?>
    <div class="signup-link">
                        <p>Don't have an account?<a href="signn1.php">Signup</a></p>
                        </div>
  </div>
</body>
</html>