<?php

namespace app\components\repositories;

use app\components\entities\Car;
use app\components\entities\CarOption;
use yii\db\Connection;
use yii\db\Query;

class CarRepository implements CarRepositoryInterface
{
    private Connection $db;

    public function __construct(Connection $db)
    {
        $this->db = $db;
    }

    public function save(Car $car): Car
     {
         $this->db->transaction(function() use ($car){
             $this->db->createCommand()
              ->insert('car', [
                  'title' => $car->title,
                  'description' => $car->description,
                  'price' => $car->price,
                  'photo_url' => $car->photo_url,
                  'contacts' => $car->contacts,
       ])
       ->execute();

       $car->id = $this->db->getLastInsertID();

       if($car->option !== null){
          $this->saveCarOptions($car->id, $car->options);
       }
   });

        return $car;
    }

    public function findById(int $id): ?Car
    {
        $carData = (new Query())
            ->from('car')
            ->where(['id' => $id])
            ->one($this->db);

        if(!$carData){
            return null;
        }

        $car = $this->mapToCar($carData);
        $car->options = $this->findCarOptions($id);

        return $car;
    }

    public function findAll(int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;

        $carData = (new Query())
            ->from('car')
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($perPage)
            ->offset($offset)
            ->all($this->db);

        $cars = [];

        foreach ($carsData as $carData){
            $car = $this->mapToCar($carData);
            $cars[] = $car;
        }

        return [
            'cars' => $cars,
            'pagination' => [
                'page' => $page,
                'perPage' => $perPage,
                'total' => (new Query())
                    ->from('car')
                    ->count('*', $this->db)
            ]
        ];
    }

    public function delete(int $id): bool
    {
        $deleted = $this->db->createCommand()
            ->delete('car', ['id' => $id])
            ->execute();

        return $deleted > 0;
    }

    private function saveCarOptions(int $carId, CarOption $options): void 
    {
        $this->db->createCommand()
            ->insert('car_option', [
                'car_id' => $carId,
                'brand' => $options->brand,
                'model' => $options->model,
                'year' => $options->year,
                'body' => $options->body,
                'mileage' => $options->mileage,
            ])
            ->execute();
    }

    private function findCarOptions(int $carId): ?CarOption
    {
        $carOptionData = (new Query())
            ->from('car_option')
            ->where(['car_id' => $carId])
            ->one($this->db);

        if(!$carOptionData){
            return null;
        }

        return new CarOption(
            $carOptionData['brand'],
            $carOptionData['model'],
            $carOptionData['year'],
            $carOptionData['body'],
            $carOptionData['mileage']
        );
    }

    private function mapToCar(array $data): Car
    {
       $car = new Car(
            $data['title'],
            (float)$data['price'],
            $data['description'],
            $data['photo_url'],
            $data['contacts'],
        );

        $car->id = (int)$data['id'];
        $car->createdAt = $data['created_at'];

        return $car;
    }
}
