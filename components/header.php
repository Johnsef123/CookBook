<html>

<head>
    <title>Recipe Social Network</title>
    <link rel="stylesheet" href="/CookBook/assets/css/header.css">
    <link rel="stylesheet" href="/CookBook/assets/css/style.css">
    <link rel="stylesheet" href="/CookBook/assets/css/footer.css">
    <link rel="stylesheet" href="../assets/css/index.css">
    <link rel="stylesheet" href="/CookBook/assets/css/login.css">
    <link rel="stylesheet" href="/CookBook/assets/css/register.css">

    <link rel="stylesheet" href="/CookBook/assets/css/recipe.css">
    <link rel="stylesheet" href="/CookBook/assets/css/upload_recipe.css">
    <link rel="stylesheet" href="/CookBook/assets/css/profile.css">
</head>

<body>
    <header>
        <nav>
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="first-list">
                    <a href="index.php">CookBook</a>


                </div>
                <div class="second-list">
                    <a href="upload_recipe.php">Upload Recipe</a>
                    <a href="profile.php">Profile</a>
                    <a class="logout" href="../actions/logout.php">Sign Out</a>
                </div>

            <?php else: ?>
                <div class="first-list">
                    <a href="index.php">CookBook</a>
                </div>
                <div class="second-list">
                    <a class="login" href="login.php">Sign In</a>
                    <a class="register" href="register.php">Sign Up</a>
                </div>

            <?php endif; ?>
        </nav>
    </header>