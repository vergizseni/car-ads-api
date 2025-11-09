<?php

namespace app\components\entities;

// DTO для создания автомобиля

class CarCreateDto
{
    public string $title;
    public ?string $description;
    public float $price;
    public ?string $photo_url;
    public string $contacts;
    public ?array $options;

    public function __construct(
        string $title,
        float $price,
        string $contacts,
        ?string $description = null,
        ?string $photo_url = null,
        ?array $options = null
    ) {
        $this->title = $title;
        $this->description = $description;
        $this->price = $price;
        $this->photo_url = $photo_url;
        $this->contacts = $contacts;
        $this->options = $options;
    }
}