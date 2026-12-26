<?php

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $dbPath = __DIR__ . '/../database.sqlite';
            $pdo = new Pdo\Sqlite('sqlite:' . $dbPath);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->exec('PRAGMA foreign_keys = ON;');

            $pdo->createFunction('lower_utf8', static function (?string $value): string {
                $str = (string)$value;
                return function_exists('mb_strtolower') ? mb_strtolower($str, 'UTF-8') : strtolower($str);
            }, 1);

            self::$connection = $pdo;
            self::initializeSchemaAndSeed($pdo);
        }

        return self::$connection;
    }

    private static function initializeSchemaAndSeed(PDO $pdo): void
    {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS authors (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                last_name TEXT NOT NULL,
                first_name TEXT NOT NULL,
                country TEXT NOT NULL
            );

            CREATE TABLE IF NOT EXISTS books (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                author_id INTEGER NOT NULL,
                title TEXT NOT NULL,
                description TEXT NOT NULL,
                publish_year INTEGER NOT NULL,
                pages INTEGER NOT NULL,
                cover_image TEXT NOT NULL,
                FOREIGN KEY (author_id) REFERENCES authors(id) ON DELETE CASCADE
            );
        ");

        $count = (int)$pdo->query('SELECT COUNT(*) FROM authors')->fetchColumn();
        if ($count > 0) {
            return;
        }

        self::generateSampleCovers();

        $authors = [
            ['Шевченко', 'Тарас', 'Україна'],
            ['Коцюбинський', 'Михайло', 'Україна'],
            ['Мартін', 'Роберт', 'США'],
            ['Оруелл', 'Джордж', 'Велика Британія'],
        ];

        $insertAuthor = $pdo->prepare('INSERT INTO authors (last_name, first_name, country) VALUES (?, ?, ?)');
        foreach ($authors as $author) {
            $insertAuthor->execute($author);
        }

        $books = [
            [1, 'Кобзар', 'Збірка поетичних творів, що стала символом української літератури.', 1840, 720, 'images/kobzar.svg'],
            [2, 'Тіні забутих предків', 'Повість про кохання Івана та Марічки на тлі карпатських традицій.', 1911, 144, 'images/tini.svg'],
            [3, 'Чистий код', 'Посібник зі створення зрозумілого та підтримуваного програмного коду.', 2008, 464, 'images/clean_code.svg'],
            [3, 'Чиста архітектура', 'Принципи проєктування масштабованих програмних систем.', 2017, 432, 'images/clean_arch.svg'],
            [4, '1984', 'Роман-антиутопія про тоталітарне суспільство та контроль над свідомістю.', 1949, 328, 'images/1984.svg'],
        ];

        $insertBook = $pdo->prepare('
            INSERT INTO books (author_id, title, description, publish_year, pages, cover_image)
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        foreach ($books as $book) {
            $insertBook->execute($book);
        }
    }

    private static function generateSampleCovers(): void
    {
        $imagesDir = __DIR__ . '/../images';
        if (!is_dir($imagesDir)) {
            mkdir($imagesDir, 0777, true);
        }

        $covers = [
            'kobzar.svg' => ['#1f4e79', 'Кобзар', 'Т. Шевченко'],
            'tini.svg' => ['#2e6b4e', 'Тіні забутих', 'М. Коцюбинський'],
            'clean_code.svg' => ['#3d348b', 'Чистий код', 'Р. Мартін'],
            'clean_arch.svg' => ['#5c2c6d', 'Чиста архітектура', 'Р. Мартін'],
            '1984.svg' => ['#8b1e3f', '1984', 'Дж. Оруелл'],
        ];

        foreach ($covers as $file => [$bg, $title, $author]) {
            $path = $imagesDir . '/' . $file;
            if (!file_exists($path)) {
                $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="120" height="160" viewBox="0 0 120 160">
  <rect width="120" height="160" rx="6" fill="{$bg}"/>
  <rect x="8" y="8" width="104" height="144" rx="4" fill="none" stroke="#ffffff" stroke-opacity="0.4" stroke-width="1.5"/>
  <text x="60" y="72" fill="#ffffff" font-family="Arial, sans-serif" font-size="13" font-weight="bold" text-anchor="middle">{$title}</text>
  <text x="60" y="102" fill="#e5e7eb" font-family="Arial, sans-serif" font-size="10" text-anchor="middle">{$author}</text>
</svg>
SVG;
                file_put_contents($path, $svg);
            }
        }
    }
}
