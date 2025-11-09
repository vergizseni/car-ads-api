<?php

namespace app\components\repositories;

use app\components\entities\Car;
use app\components\entities\CarOption;
use app\models\Car as CarModel;
use app\models\CarOption as CarOptionModel;
use yii\db\Connection;

class CarRepository implements CarRepositoryInterface
{
    private Connection $db;

    public function __construct(Connection $db)
    {
        $this->db = $db;
    }

    public function save(Car $car): Car
    {
        $this->db->transaction(function() use ($car) {
            $carModel = new CarModel();
            $carModel->title = $car->title;
            $carModel->description = $car->description;
            $carModel->price = $car->price;
            $carModel->photo_url = $car->photo_url;
            $carModel->contacts = $car->contacts;
            
            if (!$carModel->save()) {
                throw new \Exception('Ошибка сохранения автомобиля: ' . implode(', ', $carModel->getFirstErrors()));
            }

            $car->id = $carModel->id;
            $car->created_at = $carModel->created_at;

            if ($car->options !== null) {
                $optionModel = new CarOptionModel();
                $optionModel->car_id = $carModel->id;
                $optionModel->brand = $car->options->brand;
                $optionModel->model = $car->options->model;
                $optionModel->year = $car->options->year;
                $optionModel->body = $car->options->body;
                $optionModel->mileage = $car->options->mileage;
                
                if (!$optionModel->save()) {
                    throw new \Exception('Ошибка сохранения характеристик: ' . implode(', ', $optionModel->getFirstErrors()));
                }
            }
        });

        return $car;
    }

    public function findById(int $id): ?Car
    {
        $carModel = CarModel::find()->with('carOption')->where(['id' => $id])->one();

        if (!$carModel) {
            return null;
        }

        $car = new Car(
            $carModel->title,
            (float)$carModel->price,
            $carModel->contacts,
            $carModel->description,
            $carModel->photo_url
        );

        $car->id = $carModel->id;
        $car->created_at = $carModel->created_at;

        if ($carModel->carOption) {
            $car->options = new CarOption(
                $carModel->carOption->brand,
                $carModel->carOption->model,
                $carModel->carOption->year,
                $carModel->carOption->body,
                $carModel->carOption->mileage
            );
        }

        return $car;
    }

    public function findAll(int $page = 1, int $perPage = 10): array
    {
        $query = CarModel::find()->with('carOption');
        $total = $query->count();
        
        $carsModels = $query->offset(($page - 1) * $perPage)
                           ->limit($perPage)
                           ->all();

        $cars = [];
        foreach ($carsModels as $carModel) {
            $car = new Car(
                $carModel->title,
                (float)$carModel->price,
                $carModel->contacts,
                $carModel->description,
                $carModel->photo_url
            );
            
            $car->id = $carModel->id;
            $car->created_at = $carModel->created_at;

            if ($carModel->carOption) {
                $car->options = new CarOption(
                    $carModel->carOption->brand,
                    $carModel->carOption->model,
                    $carModel->carOption->year,
                    $carModel->carOption->body,
                    $carModel->carOption->mileage
                );
            }

            $cars[] = $car;
        }

        return [
            'cars' => $cars,
            'pagination' => [
                'page' => $page,
                'perPage' => $perPage,
                'total' => $total,
                'totalPages' => ceil($total / $perPage)
            ]
        ];
    }

    public function delete(int $id): bool
    {
        $carModel = CarModel::findOne($id);
        if (!$carModel) {
            return false;
        }
        
        return $carModel->delete() > 0;
    }
}