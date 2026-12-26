<?php
/** @var Book[] $books */
/** @var Author[] $authors */
/** @var string $titleQuery */
/** @var string $authorQuery */
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Каталог книг (MVC + БД)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color: #222; }
        form { margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        input[type="text"] { padding: 7px 10px; width: 220px; border: 1px solid #bbb; border-radius: 4px; }
        button, .reset-link { padding: 7px 14px; border-radius: 4px; text-decoration: none; cursor: pointer; }
        button { background: #1f4e79; color: #fff; border: none; }
        .reset-link { background: #eee; color: #222; border: 1px solid #ccc; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 30px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; vertical-align: middle; }
        th { background: #f4f6f8; }
        img.cover { width: 64px; height: 85px; object-fit: cover; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Каталог книг (MVC + SQLite)</h1>

    <form method="get" action="index.php">
        <input type="text" name="title" placeholder="Пошук за назвою книги" value="<?= htmlspecialchars($titleQuery, ENT_QUOTES, 'UTF-8') ?>">
        <input type="text" name="author" placeholder="Пошук за автором" value="<?= htmlspecialchars($authorQuery, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Шукати</button>
        <a class="reset-link" href="index.php">Скинути</a>
    </form>

    <h2>Книги</h2>
    <?php if (count($books) === 0): ?>
        <p>За вашим запитом книг не знайдено.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Обкладинка</th>
                    <th>Назва</th>
                    <th>Автор</th>
                    <th>Країна автора</th>
                    <th>Рік видання</th>
                    <th>Сторінок</th>
                    <th>Опис</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td>
                            <img class="cover" src="<?= htmlspecialchars($book->coverImage, ENT_QUOTES, 'UTF-8') ?>" alt="Обкладинка">
                        </td>
                        <td>
                            <a href="index.php?id=<?= $book->id ?>">
                                <?= htmlspecialchars($book->title, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($book->author->getFullName(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($book->author->country, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $book->publishYear ?></td>
                        <td><?= $book->pages ?></td>
                        <td><?= htmlspecialchars($book->description, ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h2>Автори (таблиця authors)</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Прізвище</th>
                <th>Ім'я</th>
                <th>Країна</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($authors as $author): ?>
                <tr>
                    <td><?= $author->id ?></td>
                    <td><?= htmlspecialchars($author->lastName, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($author->firstName, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($author->country, ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
