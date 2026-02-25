<?php
// signup.php

// show errors for development (remove or disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB connection
$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "crime_db";

$conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$message = "";
// Preserve posted values on validation error
$old = [
    'fullname' => '',
    'phone'    => '',
    'email'    => '',
    'position' => '',
    'username' => ''
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect + sanitize inputs
    $fullname    = trim($_POST['fullname']?:'');
    $phone       = preg_replace('/\D/', '', $_POST['phone'] ?:''); // digits only
    $email       = trim($_POST['email'] ?:'');
    $designation = trim($_POST['position'] ?:'');
    $username    = trim($_POST['username'] ?:'');
    $password    = $_POST['password'] ?:'';
    $cpass       = $_POST['confirm_password'] ?:'';

    // Save old values to re-populate form on error
    $old['fullname'] = htmlspecialchars($fullname, ENT_QUOTES);
    $old['phone']    = htmlspecialchars($phone, ENT_QUOTES);
    $old['email']    = htmlspecialchars($email, ENT_QUOTES);
    $old['position'] = htmlspecialchars($designation, ENT_QUOTES);
    $old['username'] = htmlspecialchars($username, ENT_QUOTES);

    // Server-side validations
    if (!preg_match("/^[A-Za-z\s]+$/", $fullname)) {
        $message = "Name should only contain letters and spaces.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $message = "Please enter a valid 10-digit phone number.";
    } elseif (!preg_match("/^[a-z0-9._%+-]+@(gmail|yahoo)\.com$/i", $email)) {
        $message = "Please enter a valid Gmail or Yahoo email address.";
    } elseif (strlen($username) < 4) {
        $message = "Username must be at least 4 characters.";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
    } elseif ($password !== $cpass) {
        $message = "Passwords do not match.";
    } else {
        // Check duplicates: username
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $message = "Username already exists. Please choose another.";
            $stmt->close();
        } else {
            $stmt->close();
            // Check duplicates: email (case-insensitive)
            $stmt = $conn->prepare("SELECT id FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $message = "Email is already registered. Try logging in or use a different email.";
                $stmt->close();
            } else {
                $stmt->close();
                // All good — insert user with hashed password
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO users (name, phone, email, designation, username, password) VALUES (?, ?, ?, ?, ?, ?)");
                if (!$stmt) {
                    // prepare failed
                    $message = "Database error (prepare): " . $conn->error;
                } else {
                    $stmt->bind_param("ssssss", $fullname, $phone, $email, $designation, $username, $hash);
                    if ($stmt->execute()) {
                        // success — redirect to login page
                        header("Location: logg.php?signup=success");
                        exit;
                    } else {
                        // handle rare race-duplicate or other DB error
                        if ($conn->errno === 1062) {
                            $message = "Duplicate entry detected. Please use a different username or email.";
                        } else {
                            $message = "Database error: " . $conn->error;
                        }
                    }
                    $stmt->close();
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Officer Signup | E-Crime Sentinel Hub</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<style>
  /* Compact, single-screen form (no dragging) + attractive animated background */
  @keyframes gradientAnimation {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }
  body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(-45deg, #0d47a1, #1e88e5, #6a11cb, #2575fc);
    background-size: 400% 400%;
    animation: gradientAnimation 12s ease infinite;
  }

  .signup-box {
    width: 360px;
    background: rgba(255,255,255,0.98);
    border-radius: 10px;
    padding: 18px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    display: flex;
    flex-direction: column;
  }

  .signup-box h2 {
    margin: 0 0 10px 0;
    font-size: 1.2rem;
    color: #0d47a1;
    text-align:center;
  }

  .msg {
    color: #a33;
    font-size: 0.85rem;
    text-align: center;
    margin-bottom: 8px;
    min-height: 20px;
  }

  label { font-size: 0.82rem; font-weight: 600; margin-top: 6px; margin-bottom: 4px; }
  input, select {
    padding: 7px 8px;
    font-size: 0.88rem;
    border-radius: 6px;
    border: 1px solid #cfd8e3;
    width: 100%;
    box-sizing: border-box;
  }
  input:focus, select:focus { outline: none; border-color: #4a90e2; box-shadow: 0 2px 8px rgba(74,144,226,0.12); }

  .two-col { display:flex; gap:8px; }
  .two-col input { flex:1; }

  .small-note { font-size:0.78rem; color:#666; margin-top:6px; text-align:center; }

  button {
    margin-top: 10px;
    padding: 9px 10px;
    background: linear-gradient(90deg,#6a11cb 0%,#2575fc 100%);
    color: #fff;
    border: none;
    border-radius: 7px;
    font-weight: 700;
    cursor: pointer;
    font-size: 0.95rem;
  }
  button:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(0,0,0,0.18); }

  .link { margin-top:8px; text-align:center; font-size:0.85rem; }
  .link a { color:#6a11cb; text-decoration:none; font-weight:600; }

  /* reduce vertical spacing so the whole form fits */
  .signup-box label, .signup-box input, .signup-box select, .signup-box button { line-height:1.1; }

  @media (max-height:700px) {
    .signup-box { transform: scale(0.96); }
  }
</style>
</head>
<body>

<div class="signup-box" role="main" aria-labelledby="signupTitle">
  <h2 id="signupTitle">Officer Signup</h2>

  <div class="msg"><?= htmlspecialchars($message) ?></div>

  <form method="post" action="" onsubmit="return validateForm();">
    <label for="fullname">Full Name</label>
    <input id="fullname" name="fullname" type="text" required value="<?= $old['fullname'] ?>" />

    <label for="phone">Phone</label>
    <input id="phone" name="phone" type="tel" maxlength="10" required value="<?= $old['phone'] ?>" />

    <label for="email">Email</label>
    <input id="email" name="email" type="email" required value="<?= $old['email'] ?>" />

    <label for="position">Position</label>
    <select id="position" name="position" required>
      <option value="">Select</option>
      <option value="Inspector" <?= ($old['position']==='Inspector')?'selected':'' ?>>Inspector</option>
      <option value="Sub-Inspector" <?= ($old['position']==='Sub-Inspector')?'selected':'' ?>>Sub-Inspector</option>
      <option value="Head Constable" <?= ($old['position']==='Head Constable')?'selected':'' ?>>Head Constable</option>
      <option value="Constable" <?= ($old['position']==='Constable')?'selected':'' ?>>Constable</option>
    </select>

    <label for="username">Username</label>
    <input id="username" name="username" type="text" minlength="4" required value="<?= $old['username'] ?>" />

    <div class="two-col" style="margin-top:6px;">
      <div style="flex:1;">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" minlength="6" required />
      </div>
      <div style="flex:1;">
        <label for="confirm_password">Confirm Password</label>
        <input id="confirm_password" name="confirm_password" type="password" minlength="6" required />
      </div>
    </div>

    <div class="small-note">We accept Gmail and Yahoo addresses only.</div>

    <button type="submit">Register</button>

    <div class="link">Already registered? <a href="logg.php">Login here</a></div>
  </form>
</div>

<script>
  // Prevent numbers in fullname
  document.getElementById('fullname').addEventListener('keypress', function(e){
    if (/[0-9]/.test(e.key)) e.preventDefault();
  });

  // Allow only digits in phone
  document.getElementById('phone').addEventListener('input', function(e){
    this.value = this.value.replace(/\D/g,'').slice(0,10);
  });

  function validateForm() {
    const fullname = document.getElementById('fullname').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;

    if (!/^[A-Za-z\s]+$/.test(fullname)) {
      alert('Name should contain letters and spaces only.');
      return false;
    }
    if (!/^[0-9]{10}$/.test(phone)) {
      alert('Please enter a valid 10-digit phone number.');
      return false;
    }
    if (!/^[a-z0-9._%+-]+@(gmail|yahoo)\.com$/i.test(email)) {
      alert('Please enter a Gmail or Yahoo email address.');
      return false;
    }
    if (password.length < 6) {
      alert('Password must be at least 6 characters.');
      return false;
    }
    if (password !== confirm) {
      alert('Passwords do not match.');
      return false;
    }
    return true;
  }
</script>
</body>
</html>


