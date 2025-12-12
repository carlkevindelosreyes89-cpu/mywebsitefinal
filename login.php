<?php
session_start();
require "user.php";
$user = new User();
$message = '';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["username"];
    $password = $_POST["password"];

    $message = $user->login($username, $password);

    if($message == "Login Successful"){
        $_SESSION["username"] = $username;
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login</title>
</head>
<body class="register-body"> 

    <?php if (!empty($message)): ?>
        <div class="register-message <?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

<h2 class="page-header">LOGIN FORM</h2>

<div class="form-container">
    <form method="POST" action="login.php">
        <input type="text" class="login-input" placeholder="Username" name="username" required>
        <input type="password" class="login-input" placeholder="Password" name="password" required>
        <button type="submit" class="login-btn">Log In</button>
    </form>
    <a href="index.php" class="return-home-btn">Return to Home Page</a>
</div>

<h4 class="login-h4">Don't have an account? <a href="register.php">Register</a></h4>

</body>
</html>