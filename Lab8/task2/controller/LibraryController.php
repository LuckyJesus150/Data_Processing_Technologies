<?php
include_once __DIR__ . '/../model/LibraryModel.php';

class LibraryController
{
    private LibraryModel $model;

    public function __construct()
    {
        $this->model = new LibraryModel();
    }

    public function invoke(): void
    {
        if (isset($_GET['id'])) {
            $book = $this->model->getBookById((int)$_GET['id']);
            include __DIR__ . '/../view/viewbook.php';
            return;
        }

        $titleQuery = trim((string)($_GET['title'] ?? ''));
        $authorQuery = trim((string)($_GET['author'] ?? ''));

        $books = $this->model->getBooks($titleQuery, $authorQuery);
        $authors = $this->model->getAuthors();

        include __DIR__ . '/../view/booklist.php';
    }
}
