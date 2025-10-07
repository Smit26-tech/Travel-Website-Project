<?php
<?php
session_start();
if (!isset($_SESSION['uname'])) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
</head>
<body>
  <h1>Welcome to your Dashboard, <?php echo htmlspecialchars($_SESSION['uname']); ?>!</h1>
  <form action="logout.php" method="post">
    <button type="submit">Logout</button>
  </form>
</body>
</html>