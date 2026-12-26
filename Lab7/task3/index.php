<?php
header('Content-Type: text/html; charset=utf-8');

class LibraryRecord
{
    public string $bookTitle;
    public string $readerCardNumber;
    public string $issueDate;

    public function __construct(string $bookTitle, string $readerCardNumber, string $issueDate)
    {
        $this->bookTitle = $bookTitle;
        $this->readerCardNumber = $readerCardNumber;
        $this->issueDate = $issueDate;
    }
}

abstract class LibraryDepartmentHandler
{
    protected ?LibraryDepartmentHandler $next = null;
    protected string $departmentName;
    /** @var string[] */
    protected array $availableBooks;

    /**
     * @param string[] $availableBooks
     */
    public function __construct(string $departmentName, array $availableBooks)
    {
        $this->departmentName = $departmentName;
        $this->availableBooks = $availableBooks;
    }

    public function setNext(LibraryDepartmentHandler $next): LibraryDepartmentHandler
    {
        $this->next = $next;
        return $next;
    }

    public function processIssue(LibraryRecord $record): void
    {
        if (in_array($record->bookTitle, $this->availableBooks, true)) {
            echo "[{$this->departmentName}] Видано книгу «{$record->bookTitle}» | Читацький квиток: {$record->readerCardNumber} | Дата видачі: {$record->issueDate}<br>";
        } elseif ($this->next !== null) {
            $this->next->processIssue($record);
        } else {
            echo "Книгу «{$record->bookTitle}» не знайдено в жодному відділі бібліотеки (запит за квитком {$record->readerCardNumber} від {$record->issueDate} відхилено).<br>";
        }
    }
}

class SubscriptionFundHandler extends LibraryDepartmentHandler
{
    public function __construct()
    {
        parent::__construct('Абонемент', [
            'Чистий код',
            'Патерни об’єктно-орієнтованого проєктування',
        ]);
    }
}

class ReadingRoomHandler extends LibraryDepartmentHandler
{
    public function __construct()
    {
        parent::__construct('Читальний зал', [
            'Алгоритми: побудова та аналіз',
            'Мистецтво програмування',
        ]);
    }
}

class ElectronicArchiveHandler extends LibraryDepartmentHandler
{
    public function __construct()
    {
        parent::__construct('Електронний архів', [
            'Тіні забутих предків',
            'Кобзар',
        ]);
    }
}

$subscription = new SubscriptionFundHandler();
$readingRoom = new ReadingRoomHandler();
$archive = new ElectronicArchiveHandler();

$subscription->setNext($readingRoom)->setNext($archive);

$requests = [
    new LibraryRecord('Чистий код', 'RC-1042', '2026-12-26'),
    new LibraryRecord('Алгоритми: побудова та аналіз', 'RC-2085', '2026-12-26'),
    new LibraryRecord('Тіні забутих предків', 'RC-3014', '2026-12-26'),
    new LibraryRecord('Невідома книга', 'RC-4120', '2026-12-26'),
];

foreach ($requests as $request) {
    $subscription->processIssue($request);
}
