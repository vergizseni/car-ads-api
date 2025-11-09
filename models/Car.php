<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property float $price
 * @property string|null $photo_url
 * @property string $contacts
 * @property string $created_at
 * 
 * @property CarOption $carOption
 */
class Car extends ActiveRecord
{
    public static function tableName()
    {
        return 'car';
    }

    public function rules()
    {
        return [
            [['title', 'price', 'contacts'], 'required'],
            [['description'], 'string'],
            [['price'], 'number'],
            [['created_at'], 'safe'],
            [['title', 'photo_url', 'contacts'], 'string', 'max' => 255],
        ];
    }

    public function getCarOption()
    {
        return $this->hasOne(CarOption::class, ['car_id' => 'id']);
    }
}