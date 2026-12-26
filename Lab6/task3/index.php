<?php
header('Content-Type: text/html; charset=utf-8');

abstract class Car
{
    protected string $brand;
    protected string $model;
    protected int $serialNumber = 0;

    public function setSerialNumber(int $serialNumber): void
    {
        $this->serialNumber = $serialNumber;
    }

    public function getInfo(): string
    {
        return "Легковий автомобіль: {$this->brand} {$this->model} (#{$this->serialNumber})";
    }

    abstract public function __clone(): void;
}

abstract class Truck
{
    protected string $brand;
    protected string $model;
    protected int $serialNumber = 0;

    public function setSerialNumber(int $serialNumber): void
    {
        $this->serialNumber = $serialNumber;
    }

    public function getInfo(): string
    {
        return "Вантажівка: {$this->brand} {$this->model} (#{$this->serialNumber})";
    }

    abstract public function __clone(): void;
}

abstract class Bus
{
    protected string $brand;
    protected string $model;
    protected int $serialNumber = 0;

    public function setSerialNumber(int $serialNumber): void
    {
        $this->serialNumber = $serialNumber;
    }

    public function getInfo(): string
    {
        return "Автобус: {$this->brand} {$this->model} (#{$this->serialNumber})";
    }

    abstract public function __clone(): void;
}

class UaCar extends Car
{
    public function __construct()
    {
        $this->brand = 'ЗАЗ';
        $this->model = 'Lanos';
    }

    public function __clone(): void
    {
        $this->serialNumber = 0;
    }
}

class UaTruck extends Truck
{
    public function __construct()
    {
        $this->brand = 'КрАЗ';
        $this->model = '6510';
    }

    public function __clone(): void
    {
        $this->serialNumber = 0;
    }
}

class UaBus extends Bus
{
    public function __construct()
    {
        $this->brand = 'Богдан';
        $this->model = 'А092';
    }

    public function __clone(): void
    {
        $this->serialNumber = 0;
    }
}

class ForeignCar extends Car
{
    public function __construct()
    {
        $this->brand = 'Toyota';
        $this->model = 'Corolla';
    }

    public function __clone(): void
    {
        $this->serialNumber = 0;
    }
}

class ForeignTruck extends Truck
{
    public function __construct()
    {
        $this->brand = 'Volvo';
        $this->model = 'FH16';
    }

    public function __clone(): void
    {
        $this->serialNumber = 0;
    }
}

class ForeignBus extends Bus
{
    public function __construct()
    {
        $this->brand = 'Mercedes-Benz';
        $this->model = 'Tourismo';
    }

    public function __clone(): void
    {
        $this->serialNumber = 0;
    }
}

abstract class FleetPrototypeFactory
{
    protected Car $carPrototype;
    protected Truck $truckPrototype;
    protected Bus $busPrototype;

    public function createCar(int $serialNumber): Car
    {
        $car = clone $this->carPrototype;
        $car->setSerialNumber($serialNumber);
        return $car;
    }

    public function createTruck(int $serialNumber): Truck
    {
        $truck = clone $this->truckPrototype;
        $truck->setSerialNumber($serialNumber);
        return $truck;
    }

    public function createBus(int $serialNumber): Bus
    {
        $bus = clone $this->busPrototype;
        $bus->setSerialNumber($serialNumber);
        return $bus;
    }
}

class UaFleetFactory extends FleetPrototypeFactory
{
    public function __construct()
    {
        $this->carPrototype = new UaCar();
        $this->truckPrototype = new UaTruck();
        $this->busPrototype = new UaBus();
    }
}

class ForeignFleetFactory extends FleetPrototypeFactory
{
    public function __construct()
    {
        $this->carPrototype = new ForeignCar();
        $this->truckPrototype = new ForeignTruck();
        $this->busPrototype = new ForeignBus();
    }
}

function buildFleet(array $config): array
{
    $factory = match ($config['factory']) {
        'ua' => new UaFleetFactory(),
        'foreign' => new ForeignFleetFactory(),
        default => throw new InvalidArgumentException('Невідомий тип фабрики'),
    };

    $fleet = [];

    for ($i = 1; $i <= (int)$config['carNum']; $i++) {
        $fleet[] = $factory->createCar($i);
    }

    for ($i = 1; $i <= (int)$config['truckNum']; $i++) {
        $fleet[] = $factory->createTruck($i);
    }

    for ($i = 1; $i <= (int)$config['busNum']; $i++) {
        $fleet[] = $factory->createBus($i);
    }

    return $fleet;
}

$config = parse_ini_file(__DIR__ . '/config.ini');

echo "<h3>Вітчизняна фабрика (з config.ini)</h3>";
foreach (buildFleet($config) as $vehicle) {
    echo $vehicle->getInfo() . "<br>";
}

$foreignConfig = $config;
$foreignConfig['factory'] = 'foreign';

echo "<h3>Зарубіжна фабрика</h3>";
foreach (buildFleet($foreignConfig) as $vehicle) {
    echo $vehicle->getInfo() . "<br>";
}
