<?php

namespace app\components\repositories;

use app\components\entities\Car;
use app\components\entities\CarCreateDto;

interface CarRepositoryInterface
{
    public function save(Car $car): Car;

    public function findById(int $id): ?Car;

    public function findAll(int $page = 1, int $prePage = 10): array;
    
    public function delete(int $id): bool;

}