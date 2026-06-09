<?php
session_start();
require '../actions/auth.php';
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $ingredients = $_POST['ingredients'];
    $instructions = $_POST['instructions'];
    $user_id = $_SESSION['user_id'];

    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/" . $imageName);
    }

    $stmt = $pdo->prepare("INSERT INTO recipes (user_id, title, description, ingredients, instructions, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $title, $description, $ingredients, $instructions, $imageName]);

    header("Location: index.php");
    exit;
}
?>


<?php include '../components/header.php'; ?>
<div class="page-container">
    <div class="upload-form-container">
        <h1>Upload a new Recipe</h1>
        <form class="upload-recipe-form" method="POST" enctype="multipart/form-data">
            <label for="title_field">Recipe Title:</label>
            <input id="title_field" type="text" name="title" required placeholder="Recipe Title">

            <label for="description_field">Description:</label>
            <textarea id="description_field" name="description" required placeholder="Description"></textarea>

            <label for="ingredients_field">Ingredients:</label>
            <textarea id="ingredients_field" name="ingredients" required placeholder="Ingredients"></textarea>

            <label for="instructions_field">Instructions:</label>
            <textarea id="instructions_field" name="instructions" required placeholder="Instructions"></textarea>

            <label for="file_field">Choose a picture for your recipe:</label>
            <input id="file_field" type="file" name="image">

            <button class="upload-recipe-btn" type="submit">Upload</button>
        </form>
    </div>

</div>
<?php include '../components/footer.php'; ?>