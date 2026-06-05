<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']))
    exit;

$user_id = $_SESSION['user_id'];
$recipe_id = $_POST['recipe_id'];



$stmt = $pdo->prepare("SELECT * FROM likes WHERE user_id = ? AND recipe_id = ?");
$stmt->execute([$user_id, $recipe_id]);
$isLiked = $stmt->fetch();

if ($isLiked) {
    $stmt = $pdo->prepare("DELETE FROM likes WHERE user_id = ? AND recipe_id = ?");
    $stmt->execute([$user_id, $recipe_id]);
} else {
    $stmt = $pdo->prepare("INSERT IGNORE INTO likes (user_id, recipe_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $recipe_id]);

}
?>