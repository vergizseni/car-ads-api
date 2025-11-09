<?php

namespace app\components\services;

use app\components\entities\Car;
use app\components\entities\CarCreateDto;

interface CarServiceInterface
{
    public function createCar(CarCreateDto $carData): Car;

    public function getCar(int $id): ?Car;

    public function getCarsList(int $page = 1): array;
}