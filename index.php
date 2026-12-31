<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_books (title, pages) VALUES (?, ?)');
    $stmt->execute([$_POST['title'], $_POST['pages']]);
    header('Location: index.php');
    exit;
}

$books = $pdo->query('SELECT * FROM exam_books')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Books</h1>

    <form method="post">
        Title: <input type="text" name="title" required>
        Pages: <input type="number" name="pages" required>
        <button type="submit">Add</button>
    </form>

    <div class="cards">
        <?php foreach ($books as $book): ?>
            <div class="card">
                <p>ID: <?= (int) $book['bookID'] ?></p>
                <p>Title: <?= htmlspecialchars($book['title'] ?? '') ?></p>
                <p>Pages: <?= htmlspecialchars($book['pages'] ?? '') ?></p>
                <a href="edit.php?id=<?= (int) $book['bookID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $book['bookID'] ?>">Delete</a>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>