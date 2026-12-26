<?php
header('Content-Type: text/html; charset=utf-8');

class ExternalCatalogService
{
    private array $records = [];

    public function storeArchiveEntry(array $payload): void
    {
        $this->records[] = $payload;
    }

    public function fetchArchiveEntries(): array
    {
        return $this->records;
    }
}

interface LibraryInterface
{
    public function issueBook(string $bookTitle, string $readerCardNumber, string $issueDate): void;
    public function showRecords(): void;
}

class LibraryArchiveAdapter implements LibraryInterface
{
    private ExternalCatalogService $archiveService;

    public function __construct(ExternalCatalogService $archiveService)
    {
        $this->archiveService = $archiveService;
    }

    public function issueBook(string $bookTitle, string $readerCardNumber, string $issueDate): void
    {
        $this->archiveService->storeArchiveEntry([
            'item_name' => $bookTitle,
            'member_id' => $readerCardNumber,
            'issued_timestamp' => strtotime($issueDate)
        ]);
    }

    public function showRecords(): void
    {
        foreach ($this->archiveService->fetchArchiveEntries() as $entry) {
            $formattedDate = date('d.m.Y', $entry['issued_timestamp']);
            echo "Книга: «{$entry['item_name']}» | Читацький квиток: {$entry['member_id']} | Дата видачі: {$formattedDate}<br>";
        }
    }
}

$externalService = new ExternalCatalogService();
$library = new LibraryArchiveAdapter($externalService);

$library->issueBook('Алгоритми: побудова та аналіз', 'RC-3014', '2026-12-18');
$library->issueBook('Чиста архітектура', 'RC-4120', '2026-12-26');

$library->showRecords();
