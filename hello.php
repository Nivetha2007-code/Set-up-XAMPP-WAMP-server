<?php
$name = "Student";
$today = date("d M Y, h:i A");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>XAMPP works</title>
</head>
<body style="font-family: sans-serif; text-align: center; margin-top: 80px">
  <h1>Hello, <?php echo htmlspecialchars($name); ?>!</h1>
  <p>PHP <?php echo phpversion(); ?> is running on my local server.</p>
  <p>Server time: <?php echo $today; ?></p>
</body>
</html>
