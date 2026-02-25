<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location:dash1.html");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
</head>
<body>
<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
  echo"<script>
            window.location='dash1.html';
            </script>";
</body>
</html>