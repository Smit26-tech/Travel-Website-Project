<?php
<?php
session_start();

$uname = 'admin';
$pass = 'admin';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);
    if ($username === $uname && $password === $pass) {
        $_SESSION['logged_in'] = true;
        $_SESSION['uname'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: error.html");
        exit();
    }
}
?>  