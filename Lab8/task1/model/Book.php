<?php

class Book
{
    public string $title;
    public string $author;
    public string $description;

    public function __construct(string $title, string $author, string $description)
    {
        $this->title = $title;
        $this->author = $author;
        $this->description = $description;
    }
}
