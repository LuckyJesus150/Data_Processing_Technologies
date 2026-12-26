<?php
include_once __DIR__ . '/Author.php';

class Book
{
    public int $id;
    public string $title;
    public string $description;
    public int $publishYear;
    public int $pages;
    public string $coverImage;
    public Author $author;

    public function __construct(
        int $id,
        string $title,
        string $description,
        int $publishYear,
        int $pages,
        string $coverImage,
        Author $author
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->publishYear = $publishYear;
        $this->pages = $pages;
        $this->coverImage = $coverImage;
        $this->author = $author;
    }
}
