<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $car_id
 * @property string $brand
 * @property string $model
 * @property int $year
 * @property string $body
 * @property int $mileage
 * 
 * @property Car $car
 */
class CarOption extends ActiveRecord
{
    public static function tableName()
    {
        return 'car_option';
    }

    public function rules()
    {
        return [
            [['car_id', 'brand', 'model', 'year', 'body', 'mileage'], 'required'],
            [['car_id', 'year', 'mileage'], 'integer'],
            [['brand', 'model', 'body'], 'string', 'max' => 255],
            [['car_id'], 'exist', 'skipOnError' => true, 'targetClass' => Car::class, 'targetAttribute' => ['car_id' => 'id']],
        ];
    }

    public function getCar()
    {
        return $this->hasOne(Car::class, ['id' => 'car_id']);
    }
}