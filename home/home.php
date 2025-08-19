<?php
session_start();

// ✅ If session data is NOT available → redirect to login
if (!isset($_SESSION['user_id']) || !isset($_SESSION['email'])) {
    header("Location: ../login/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HOME</title>
</head>
<body>
  <h1>HOME</h1>
  <p>Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?>!</p>
</body>
</html>
