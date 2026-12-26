<?php
header('Content-Type: text/html; charset=utf-8');

abstract class LibraryPrototype
{
    protected string $bookTitle;
    protected string $readerCardNumber = '';
    protected string $issueDate = '';
    protected string $section;

    public function __construct(string $bookTitle)
    {
        $this->bookTitle = $bookTitle;
    }

    public function setBookTitle(string $bookTitle): void
    {
        $this->bookTitle = $bookTitle;
    }

    public function setReaderCardNumber(string $readerCardNumber): void
    {
        $this->readerCardNumber = $readerCardNumber;
    }

    public function setIssueDate(string $issueDate): void
    {
        $this->issueDate = $issueDate;
    }

    public function getBookTitle(): string
    {
        return $this->bookTitle;
    }

    public function getReaderCardNumber(): string
    {
        return $this->readerCardNumber;
    }

    public function getIssueDate(): string
    {
        return $this->issueDate;
    }

    public function show(): void
    {
        echo "Відділ: {$this->section} | Книга: «{$this->bookTitle}» | Читацький квиток: {$this->readerCardNumber} | Дата видачі: {$this->issueDate}<br>";
    }

    abstract public function __clone(): void;
}

class TechnicalBookPrototype extends LibraryPrototype
{
    public function __construct(string $bookTitle)
    {
        parent::__construct($bookTitle);
        $this->section = 'Технічна література';
    }

    public function __clone(): void
    {
        $this->readerCardNumber = '';
        $this->issueDate = date('Y-m-d');
    }
}

class FictionBookPrototype extends LibraryPrototype
{
    public function __construct(string $bookTitle)
    {
        parent::__construct($bookTitle);
        $this->section = 'Художня література';
    }

    public function __clone(): void
    {
        $this->readerCardNumber = '';
        $this->issueDate = date('Y-m-d');
    }
}

$techPrototype = new TechnicalBookPrototype('Патерни об’єктно-орієнтованого проєктування');
$fictionPrototype = new FictionBookPrototype('Тіні забутих предків');

$loan1 = clone $techPrototype;
$loan1->setReaderCardNumber('RC-1042');
$loan1->setIssueDate('2026-12-20');

$loan2 = clone $techPrototype;
$loan2->setReaderCardNumber('RC-2085');
$loan2->setIssueDate('2026-12-26');

$loan3 = clone $fictionPrototype;
$loan3->setReaderCardNumber('RC-1190');

$loan1->show();
$loan2->show();
$loan3->show();
