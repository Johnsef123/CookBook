<?php
require '../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();



    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Wrong Email or Password";
    }


}
?>
<?php include '../components/header.php'; ?>

<div class="page-container">

    <div class="form-container">
        <h1>Sign In</h1>
        <form class="login-form" method="POST">
            <label for="email_field">Email</label>
            <input type="email" id="email_field" name="email" placeholder="Email" required>
            <label for="password_field">Password</label>
            <input type="password" id="password_field" name="password" placeholder="Password" required>
            <div class="show-password-container">
                <div class="checkbox-container">
                    <input type="checkbox" class="checkbox" onclick="changePasswordVisibility()">

                </div>
                Show Password

            </div>
            
            <button class="sign-in-btn" type="submit">Sign In</button>
        </form>
        <p class="error-message">
            <?= $error ?? '' ?>
        </p>
    </div>
</div>
<?php include '../components/footer.php'; ?>