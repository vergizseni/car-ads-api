<?php

namespace app\components\services;

use app\components\entities\Car;
use app\components\entities\CarCreateDto;
use app\components\entities\CarOption;
use app\components\repositories\CarRepositoryInterface;
use yii\web\BadRequestHttpException;

class CarService implements CarServiceInterface
{
    private CarRepositoryInterface $carRepository;

    public function __construct(CarRepositoryInterface $carRepository)
    {
        $this->carRepository = $carRepository;
    }

    public function createCar(CarCreateDto $carData): Car
    {
       if($carData->price <= 0) {
           throw new BadRequestHttpException('Цена должна быть больше 0');
       }

       if(empty($carData->contacts)){
        throw new BadRequestHttpException('Контакты не могут быть пустыми');
       }

       $car = new Car(
            $carData->title,
            $carData->price,
            $carData->contacts,
            $carData->description,
            $carData->photo_url
       );

       if($carData->options !== null){
        $this->validateCarOption($carData->options);
        $car->options = $this->createCarOptions($carData->options);
       }

       return $this->carRepository->save($car);
    }

    public function getCar(int $id): ?Car
    {
       if($id <= 0){
        throw new BadRequestHttpException('Неверный id');
       }

       return $this->carRepository->findById($id);
    }

    public function getCarsList(int $page = 1): array
    {
        if($page <= 0){
            throw new BadRequestHttpException('Неверный номер страницы');
        }

        return $this->carRepository->findAll($page);
    }

    private function validateCarOption(array $options): void
    {
      $requiredFields = ['brand', 'model', 'year', 'body', 'mileage'];

      foreach($requiredFields as $filed){
        if(!isset($options[$filed]) || empty($options[$filed])){
            throw new BadRequestHttpException('Не все обязательные поля заполнены');
      }
    }

      if ($options['year'] < 1900 || $options['year'] > date('Y') + 1) {
            throw new BadRequestHttpException('Некорректный год выпуска');
        }

      if ($options['mileage'] < 0) {
            throw new BadRequestHttpException('Пробег не может быть отрицательным');
        }   
    }

    private function createCarOptions(array $options): CarOption
    {
        return new CarOption(
            $options['brand'],
            $options['model'],
            (int)$options['year'],
            $options['body'],
            (int)$options['mileage']
        );
    }
}