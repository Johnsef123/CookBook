<?php
session_start();
require '../actions/auth.php';
require '../config/db.php';

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bio = $_POST['bio'];
    $imageName = null;

    if (!empty($_FILES['profile_image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['profile_image']['name']);
        move_uploaded_file($_FILES['profile_image']['tmp_name'], "../assets/uploads/" . $imageName);

        $stmt = $pdo->prepare("UPDATE users SET bio=?, profile_image=? WHERE id=?");
        $stmt->execute([$bio, $imageName, $user_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET bio=? WHERE id=?");
        $stmt->execute([$bio, $user_id]);
    }
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>


<?php include '../components/header.php'; ?>


<div class="page-container">
    <div class="profile-container">
        <h1 class="user-name">
            <?= htmlspecialchars($user['username']) ?>'s Profile
        </h1>
        <div class="image-form-container">
            <img class="profile-image" src="../assets/uploads/<?= $user['profile_image'] ?>" width="150">
            <form class="profile-form" method="POST" enctype="multipart/form-data">
                <label for="bio">Bio:</label>
                <textarea id="bio" name="bio"><?= htmlspecialchars($user['bio']) ?></textarea>
                <label class="update-profile-picture" for="profile-pic">Choose a profile Picture:</label>
                <input id="profile-pic" type="file" name="profile_image">
                <button class="update-btn" type="submit">Update Profile</button>
            </form>
        </div>

    </div>

</div>
<?php include '../components/footer.php'; ?>