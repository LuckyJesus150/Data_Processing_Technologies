<?php
/** @var ?Book $book */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Details</title>
</head>
<body>
    <?php if ($book !== null): ?>
        <p>Title: <?= htmlspecialchars($book->title, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Author: <?= htmlspecialchars($book->author, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Description: <?= htmlspecialchars($book->description, ENT_QUOTES, 'UTF-8') ?></p>
    <?php else: ?>
        <p>Book not found.</p>
    <?php endif; ?>
    <p><a href="index.php">&larr; Back to list</a></p>
</body>
</html>
