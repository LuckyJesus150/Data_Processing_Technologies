<?php
/** @var ?Book $book */
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Деталі книги</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color: #222; }
        .card { display: flex; gap: 20px; align-items: flex-start; max-width: 700px; border: 1px solid #ccc; padding: 16px; border-radius: 6px; }
        img.cover { width: 120px; height: 160px; border-radius: 4px; }
    </style>
</head>
<body>
    <?php if ($book !== null): ?>
        <div class="card">
            <img class="cover" src="<?= htmlspecialchars($book->coverImage, ENT_QUOTES, 'UTF-8') ?>" alt="Обкладинка">
            <div>
                <h1><?= htmlspecialchars($book->title, ENT_QUOTES, 'UTF-8') ?></h1>
                <p><strong>Автор:</strong> <?= htmlspecialchars($book->author->getFullName(), ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($book->author->country, ENT_QUOTES, 'UTF-8') ?>)</p>
                <p><strong>Рік видання:</strong> <?= $book->publishYear ?></p>
                <p><strong>Кількість сторінок:</strong> <?= $book->pages ?></p>
                <p><strong>Опис:</strong> <?= htmlspecialchars($book->description, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>
    <?php else: ?>
        <p>Книгу не знайдено.</p>
    <?php endif; ?>

    <p><a href="index.php">&larr; Повернутися до каталогу</a></p>
</body>
</html>
