<?php

use app\components\repositories\CarRepository;
use app\components\repositories\CarRepositoryInterface;
use app\components\services\CarService;
use app\components\services\CarServiceInterface;
use yii\db\Connection;

return [
    CarRepositoryInterface::class => CarRepository::class,
    CarServiceInterface::class => CarService::class,
    CarRepository::class => function ($container){
        return new CarRepository(
            $container->get(Connection::class)
        );
    },
    CarService::class => function ($container){
        return new CarService(
            $container->get(CarRepositoryInterface::class)
        );
    },
];