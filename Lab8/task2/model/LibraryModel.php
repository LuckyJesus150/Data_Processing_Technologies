<?php
include_once __DIR__ . '/../config/Database.php';
include_once __DIR__ . '/Author.php';
include_once __DIR__ . '/Book.php';

class LibraryModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * @return Book[]
     */
    public function getBooks(string $titleQuery = '', string $authorQuery = ''): array
    {
        $sql = "
            SELECT
                b.id AS book_id,
                b.title,
                b.description,
                b.publish_year,
                b.pages,
                b.cover_image,
                a.id AS author_id,
                a.last_name,
                a.first_name,
                a.country
            FROM books b
            INNER JOIN authors a ON b.author_id = a.id
            WHERE 1 = 1
        ";

        $params = [];

        if ($titleQuery !== '') {
            $sql .= " AND lower_utf8(b.title) LIKE lower_utf8(:title)";
            $params[':title'] = '%' . $titleQuery . '%';
        }

        if ($authorQuery !== '') {
            $sql .= " AND (
                lower_utf8(a.last_name) LIKE lower_utf8(:author)
                OR lower_utf8(a.first_name) LIKE lower_utf8(:author)
                OR lower_utf8(a.first_name || ' ' || a.last_name) LIKE lower_utf8(:author)
                OR lower_utf8(a.last_name || ' ' || a.first_name) LIKE lower_utf8(:author)
            )";
            $params[':author'] = '%' . $authorQuery . '%';
        }

        $sql .= " ORDER BY b.id ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $books = [];
        foreach ($stmt->fetchAll() as $row) {
            $author = new Author(
                (int)$row['author_id'],
                (string)$row['last_name'],
                (string)$row['first_name'],
                (string)$row['country']
            );

            $books[] = new Book(
                (int)$row['book_id'],
                (string)$row['title'],
                (string)$row['description'],
                (int)$row['publish_year'],
                (int)$row['pages'],
                (string)$row['cover_image'],
                $author
            );
        }

        return $books;
    }

    public function getBookById(int $id): ?Book
    {
        $stmt = $this->pdo->prepare("
            SELECT
                b.id AS book_id,
                b.title,
                b.description,
                b.publish_year,
                b.pages,
                b.cover_image,
                a.id AS author_id,
                a.last_name,
                a.first_name,
                a.country
            FROM books b
            INNER JOIN authors a ON b.author_id = a.id
            WHERE b.id = :id
        ");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        $author = new Author(
            (int)$row['author_id'],
            (string)$row['last_name'],
            (string)$row['first_name'],
            (string)$row['country']
        );

        return new Book(
            (int)$row['book_id'],
            (string)$row['title'],
            (string)$row['description'],
            (int)$row['publish_year'],
            (int)$row['pages'],
            (string)$row['cover_image'],
            $author
        );
    }

    /**
     * @return Author[]
     */
    public function getAuthors(): array
    {
        $stmt = $this->pdo->query('SELECT id, last_name, first_name, country FROM authors ORDER BY id ASC');
        $authors = [];

        foreach ($stmt->fetchAll() as $row) {
            $authors[] = new Author(
                (int)$row['id'],
                (string)$row['last_name'],
                (string)$row['first_name'],
                (string)$row['country']
            );
        }

        return $authors;
    }
}
