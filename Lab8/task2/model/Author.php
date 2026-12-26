<?php

class Author
{
    public int $id;
    public string $lastName;
    public string $firstName;
    public string $country;

    public function __construct(int $id, string $lastName, string $firstName, string $country)
    {
        $this->id = $id;
        $this->lastName = $lastName;
        $this->firstName = $firstName;
        $this->country = $country;
    }

    public function getFullName(): string
    {
        return "{$this->firstName} {$this->lastName}";
    }
}
