<?php
header('Content-Type: text/html; charset=utf-8');

abstract class AbstractHandler
{
    protected ?AbstractHandler $_next = null;

    abstract public function sendRequest(mixed $message): void;

    public function setNext(AbstractHandler $next): AbstractHandler
    {
        $this->_next = $next;
        return $next;
    }

    public function getNext(): ?AbstractHandler
    {
        return $this->_next;
    }
}

class ConcreteHandlerA extends AbstractHandler
{
    public function sendRequest(mixed $message): void
    {
        if ($message == 1) {
            echo __CLASS__ . " process this message<br>";
        } elseif ($this->getNext() !== null) {
            $this->getNext()->sendRequest($message);
        }
    }
}

class ConcreteHandlerB extends AbstractHandler
{
    public function sendRequest(mixed $message): void
    {
        if ($message == 2) {
            echo __CLASS__ . " process this message<br>";
        } elseif ($this->getNext() !== null) {
            $this->getNext()->sendRequest($message);
        }
    }
}

$handler = new ConcreteHandlerA();
$handler->setNext(new ConcreteHandlerB());

$handler->sendRequest(1);
$handler->sendRequest(2);
