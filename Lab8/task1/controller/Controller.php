<?php
include_once __DIR__ . '/../model/Model.php';

class Controller
{
    public Model $model;

    public function __construct()
    {
        $this->model = new Model();
    }

    public function invoke(): void
    {
        if (!isset($_GET['book'])) {
            $books = $this->model->getBookList();
            include __DIR__ . '/../view/booklist.php';
        } else {
            $book = $this->model->getBook((string)$_GET['book']);
            include __DIR__ . '/../view/viewbook.php';
        }
    }
}
