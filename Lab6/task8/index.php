<?php
header('Content-Type: text/html; charset=utf-8');

class TwitterService
{
    protected array $_data = [];

    public function setMessage(string $text): void
    {
        $this->_data['message'] = $text;
    }

    public function setSendTime(string $time): void
    {
        $this->_data['send_time'] = $time;
    }

    public function sendTweet(): void
    {
        echo "[Twitter | {$this->_data['send_time']}] {$this->_data['message']}<br>";
        echo "I sent a tweet<br><br>";
    }
}

class SmsService
{
    protected array $_data = [];

    public function setRecipient(string $recipient): void
    {
        $this->_data['recipient'] = $recipient;
    }

    public function setMessage(string $text): void
    {
        $this->_data['message'] = $text;
    }

    public function setSendTime(string $time): void
    {
        $this->_data['send_time'] = $time;
    }

    public function sendText(): void
    {
        echo "[SMS | {$this->_data['send_time']}] Отримувач: {$this->_data['recipient']} | Текст: {$this->_data['message']}<br>";
        echo "I sent an SMS<br><br>";
    }
}

interface NotificationInterface
{
    public function setData(array $data): void;
    public function sendNotification(): void;
}

class TwitterAdapter implements NotificationInterface
{
    protected array $_data = [];

    public function setData(array $data): void
    {
        $this->_data = $data;
    }

    public function sendNotification(): void
    {
        $twitterClient = new TwitterService();
        $twitterClient->setMessage($this->_data['message']);
        $twitterClient->setSendTime($this->_data['send_time'] ?? date('Y-m-d H:i:s'));
        $twitterClient->sendTweet();
    }
}

class SmsAdapter implements NotificationInterface
{
    protected array $_data = [];

    public function setData(array $data): void
    {
        $this->_data = $data;
    }

    public function sendNotification(): void
    {
        $smsClient = new SmsService();
        $smsClient->setRecipient($this->_data['recipient']);
        $smsClient->setMessage($this->_data['message']);
        $smsClient->setSendTime($this->_data['send_time'] ?? date('Y-m-d H:i:s'));
        $smsClient->sendText();
    }
}

interface INotificationManager
{
    public function sendNotification(string $type = '', array $data = []);
}

class NotificationManager implements INotificationManager
{
    public function sendNotification(string $type = '', array $data = [])
    {
        switch ($type) {
            case 'twitter':
                $notification = new TwitterAdapter();
                break;
            case 'sms':
                $notification = new SmsAdapter();
                break;
            default:
                echo "error<br>";
                return false;
        }

        $notification->setData($data);
        $notification->sendNotification();
        return true;
    }
}

$manager = new NotificationManager();

$manager->sendNotification('twitter', [
    'message' => 'This is tweet',
    'send_time' => '2026-12-26 15:00:00'
]);

$manager->sendNotification('sms', [
    'recipient' => '+380501234567',
    'message' => 'Нагадування про повернення книги до бібліотеки',
    'send_time' => '2026-12-26 16:30:00'
]);
