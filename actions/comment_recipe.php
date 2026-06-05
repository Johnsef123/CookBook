<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id'])) exit;

$user_id = $_SESSION['user_id'];
$recipe_id = $_POST['recipe_id'];
$comment = trim($_POST['comment']);

$stmt = $pdo->prepare("INSERT INTO comments (user_id, recipe_id, comment) VALUES (?, ?, ?)");
$stmt->execute([$user_id, $recipe_id, $comment]);

header("Location: ../pages/recipe.php?id=$recipe_id");
exit;
?>