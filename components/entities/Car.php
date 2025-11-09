<?php

namespace app\components\entities;

//сущность авто

class Car 
{
    public ?int $id = null;
    public string $title;
    public ?string $description = null;
    public float $price;
    public ?string $photo_url = null;
    public string $contacts;
    public ?string $created_at = null;
    public ?CarOption $option = null;

    public function __construct(
         string $title,
         float $price,
         string $contacts,
         ?string $description = null,
         ?string $photo_url = null,
         ?CarOption $option = null
    )
    {
        $this->title = $title;
        $this->price = $price;
        $this->contacts = $contacts;
        $this->description = $description;
        $this->photo_url = $photo_url;
        $this->option = $option;

    }
}