<?php

use app\components\repositories\CarRepository;
use app\components\repositories\CarRepositoryInterface;
use app\components\services\CarService;
use app\components\services\CarServiceInterface;

return [
    CarRepositoryInterface::class => CarRepository::class,
    CarServiceInterface::class => CarService::class,
    
    CarRepository::class => function () {
        return new CarRepository(\Yii::$app->db);
    },
    
    CarService::class => function ($container) {
        return new CarService(
            $container->get(CarRepositoryInterface::class)
        );
    },
];