<?php
require '../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $image = "default-user-image.jpg";

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, profile_image ) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password , $image]);
        header("Location: login.php");
        exit;
    } catch (PDOException $e) {
        $error = "Username or email already exists.";
    }
}
?>
<?php include '../components/header.php'; ?>
<div class="page-container">
    <div class="sign-up-form-container">
        <h1>Sign Up</h1>
        <form class="sign-up-form" method="POST" id="registerForm">
            <label for="username_field">Username</label>
            <input type="text" id="username_field" name="username" required placeholder="Username">
            <label for="email_field">Email</label>
            <input type="email" id="email_field" name="email" required placeholder="Email">
            <label for="password_field">Password</label>
            <input type="password" id="password_field" name="password" required placeholder="Password">

            <div class="show-password-container">
                <div class="checkbox-container">
                    <input type="checkbox" class="checkbox" onclick="changePasswordVisibility()">

                </div>
                Show Password

            </div>

            <button class="sign-up-btn" type="submit">Register</button>
        </form>
        <p class="error-message">
            <?= $error ?? '' ?>
        </p>
    </div>

</div>
<?php include '../components/footer.php'; ?>