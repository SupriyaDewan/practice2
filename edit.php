<?php
require 'connect.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM exam_novels WHERE novelID = ?');
$stmt->execute([$id]);
$novel = $stmt->fetch();

if (!$novel) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $pages    = (int) ($_POST['pages'] ?? 0);
    $authorID = (int) ($_POST['authorID'] ?? 0);

    if ($title !== '' && $pages > 0 && $authorID > 0) {
        $stmt = $pdo->prepare(
            'UPDATE exam_novels SET title = ?, pages = ?, authorID = ?
             WHERE novelID = ?'
        );
        $stmt->execute([$title, $pages, $authorID, $id]);
        header('Location: index.php');
        exit;
    }
}

$authors = $pdo->query('SELECT * FROM exam_authors ORDER BY name')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit novel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit novel</h1>

    <form method="post">
        Title: <input type="text" name="title" value="<?= htmlspecialchars($novel['title']) ?>" required>
        Pages: <input type="number" name="pages" min="1" value="<?= htmlspecialchars($novel['pages']) ?>" required>
        Author:
        <select name="authorID" required>
            <option value="">Choose</option>
            <?php foreach ($authors as $a): ?>
                <option value="<?= (int) $a['authorID'] ?>"
                    <?php if ($a['authorID'] == $novel['authorID']) echo 'selected'; ?>>
                    <?= htmlspecialchars($a['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Save</button>
    </form>

    <a href="index.php">Back</a>
</body>
</html>