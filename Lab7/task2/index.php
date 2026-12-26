<?php
header('Content-Type: text/html; charset=utf-8');

abstract class AccountHandler
{
    protected ?AccountHandler $next = null;
    protected string $accountName;
    protected float $balance;

    public function __construct(string $accountName, float $balance)
    {
        $this->accountName = $accountName;
        $this->balance = $balance;
    }

    public function setNext(AccountHandler $next): AccountHandler
    {
        $this->next = $next;
        return $next;
    }

    public function pay(float $amount): void
    {
        if ($this->canPay($amount)) {
            $this->balance -= $amount;
            echo "Покупку на суму {$amount} грн буде оплачено з рахунку «{$this->accountName}». Залишок: {$this->balance} грн.<br>";
        } elseif ($this->next !== null) {
            echo "Недостатньо коштів на рахунку «{$this->accountName}» (баланс: {$this->balance} грн). Перевірка наступного рахунку...<br>";
            $this->next->pay($amount);
        } else {
            echo "Оплату на суму {$amount} грн відхилено внаслідок недостатньої кількості коштів на рахунку.<br>";
        }
    }

    protected function canPay(float $amount): bool
    {
        return $this->balance >= $amount;
    }
}

class MainAccountHandler extends AccountHandler
{
    public function __construct(float $balance)
    {
        parent::__construct('Основний рахунок', $balance);
    }
}

class CreditCardHandler extends AccountHandler
{
    public function __construct(float $balance)
    {
        parent::__construct('Кредитна картка', $balance);
    }
}

$mainAccount = new MainAccountHandler(1200.00);
$creditCard = new CreditCardHandler(5000.00);
$mainAccount->setNext($creditCard);

echo "<strong>Спроба 1 (800 грн):</strong><br>";
$mainAccount->pay(800.00);

echo "<br><strong>Спроба 2 (2500 грн):</strong><br>";
$mainAccount->pay(2500.00);

echo "<br><strong>Спроба 3 (4000 грн):</strong><br>";
$mainAccount->pay(4000.00);
