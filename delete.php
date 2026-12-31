<?php
require 'connect.php';

$id = (int) ($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM exam_novels WHERE novelID = ?');
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delete novel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Delete novel</h1>
    <p>Are you sure?</p>
    <form method="post">
        <button type="submit">Yes, delete</button>
    </form>
    <a href="index.php">Cancel</a>
</body>
</html>