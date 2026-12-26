<?php
include_once __DIR__ . '/Book.php';

class Model
{
    /**
     * @return array<string, Book>
     */
    public function getBookList(): array
    {
        return [
            'Jungle Book' => new Book('Jungle Book', 'R. Kipling', 'A classic book.'),
            'Moonwalker' => new Book('Moonwalker', 'J. Walker', ''),
            'PHP for Dummies' => new Book('PHP for Dummies', 'Some Smart Guy', ''),
        ];
    }

    public function getBook(string $title): ?Book
    {
        $allBooks = $this->getBookList();
        return $allBooks[$title] ?? null;
    }
}
