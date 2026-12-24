<?php

class Vehicle
{
    private string $brand;
    private string $model;
    private int $year;

    public function __construct(string $brand, string $model, int $year)
    {
        if ($year < 1886) {
            throw new InvalidArgumentException('Invalid year');
        } else {
            $this->brand = $brand;
            $this->model = $model;
            $this->year = $year;
        }
    }

    public function getDetails(): string
    {
        return "Brand: " . $this->brand . 
        ", Model: " . $this->model . 
        ", Year: " . $this->year;

    }
}
