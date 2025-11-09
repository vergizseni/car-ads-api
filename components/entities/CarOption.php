<?php

namespace app\components\entities;

//сущность характеристик авто

class CarOption 
{
    public ?int $id = null;
    public int $car_id;
    public string $brand;
    public string $model;
    public int $year;
    public string $body;
    public int $mileage;

    public function __construct(
        string $brand,
        string $model,
        int $year,
        string $body,
        int $mileage
    )
    {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
        $this->body = $body;
        $this->mileage = $mileage;
    }
}