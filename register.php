<?php
require "user.php";
session_start();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user = new User();
$message = '';
$messageType = 'success';

const HOME_PAGE = 'index.php';

function validatePassword(string $password): bool {
    return strlen($password) >= 8;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $message = "Invalid request. Please try again.";
        $messageType = 'error';

    } else {
        $username = trim($_POST["username"] ?? '');
        $password = $_POST["password"] ?? '';
        $email = trim($_POST["email"] ?? '');
        $contact = trim($_POST["contact"] ?? '');
        
        if (empty($username) || empty($password) || empty($email) || empty($contact)) {
            $message = "All fields are required.";
            $messageType = 'error';

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Invalid email format.";
            $messageType = 'error';

        } elseif (!preg_match('/^\d{11}$/', $contact)) {
            $message = "Contact number must be exactly 11 digits.";
            $messageType = 'error';

        } elseif (!validatePassword($password)) {
            $message = "Password must be at least 8 characters long.";
            $messageType = 'error';

        } else {
            $message = $user->register($username, $password, $email, $contact);
            if (stripos($message, 'success') !== false) { 
                $messageType = 'success';
                $message = "Registration successful! You can now login.";
            } else {
                $messageType = 'error';
            }
        }
    }
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Register</title>
</head>
<body class="register-body">

<h2 class="register-h2">REGISTRATION FORM</h2>

<?php if (!empty($message)): ?>
    <div class="register-message <?php echo $messageType === 'success' ? 'success' : ''; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<div class="register-form-container">
    <form method="POST" action="register.php" id="registerForm">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
        
        <label for="username">Username</label>
        <input type="text" id="username" class="register-input" placeholder="Username" name="username" autocomplete="off">
        
        <label for="password">Password</label>
        <input type="password" 
               id="password"
               class="register-input"
               placeholder="Password" 
               name="password" 
               autocomplete="off"
               minlength="8"
               title="Password must be at least 8 characters"
               >
        
        <div class="password-hint">
            Password must be at least 8 characters.
        </div>
        
        <label for="email">Email</label>
        <input type="email" id="email" class="register-input" placeholder="Email" name="email" autocomplete="off">
        
        <label for="contact">Contact Number</label>
        <input type="tel" id="contact" class="register-input" placeholder="Contact Number (11 digits)" name="contact" autocomplete="off">
        
        <button type="submit" class="register-btn">Register</button>
        <a href="index.php" class="return-home-btn-register">Return to Home Page</a>
    </form>
</div>

<h4 class="register-h4">Already have an account? <a href="login.php">Login</a></h4>

</body>
</html>