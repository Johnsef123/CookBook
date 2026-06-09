<?php

session_start();
require '../config/db.php';

$stmt = $pdo->query
("SELECT recipes.*, users.username 
FROM recipes 
JOIN users ON recipes.user_id = users.id 
ORDER BY recipes.created_at DESC");

$recipes = $stmt->fetchAll();
?>

<?php include '../components/header.php';?>
<div class="page-container">
    <div class="recipe-card-container">
        <?php foreach ($recipes as $recipe): ?>


            <div class="recipe-card">

                <div class="image-container">
                    <?php if ($recipe['image']): ?>
                        <img class="image" src="../assets/uploads/<?= $recipe['image'] ?>" width="300">
                    <?php endif; ?>
                    <?php if (!$recipe['image']): ?>
                        <img class="image" src="../assets/uploads/defaultfoodimage.png">
                    <?php endif; ?>
                </div>

                <div class="recipe-info-container">
                    <p class="recipe-title">
                        <?= htmlspecialchars($recipe['title']) ?>
                    </p>
                    <i>
                        <p class="recipe-creator">By
                            <?= htmlspecialchars($recipe['username']) ?>
                        </p>
                    </i>
                </div>



                <p class="recipe-description">
                    <?= nl2br(htmlspecialchars($recipe['description'])) ?>
                </p>
                <div class="recipe-link-container">
                    <a class="recipe-link" href="recipe.php?id=<?= $recipe['id'] ?>">View Recipe</a>
                </div>

            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include '../components/footer.php'; ?>