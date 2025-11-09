
# Car Ads REST API

REST API сервис для управления объявлениями о продаже автомобилей, разработанный на PHP8 и Yii2 Framework с использованием PostgreSQL.

##  Функциональность

- **POST /api/cars** - Создание нового объявления об автомобиле
- **GET /api/cars** - Получение списка объявлений с пагинацией  
- **GET /api/cars/{id}** - Получение конкретного объявления по ID

##  Технологии

- PHP 8.0+
- Yii2 Framework
- PostgreSQL

##  Установка и запуск

### 1. Клонирование репозитория
```bash
git clone <url-репозитория>
cd car-ads-api
```

### 2. Установка зависимостей
```bash
composer install
```

### 3. Настройка базы данных

Настройте подключение к PostgreSQL в `config/db.php`:

```php
return [
    'class' => 'yii\db\Connection',
    'dsn' => 'pgsql:host=localhost;dbname=car_ads',
    'username' => 'your_username',
    'password' => 'your_password',
    'charset' => 'utf8',
];
```

### 4. Выполнение миграций
```bash
php yii migrate/up
```

### 5. Запуск приложения
```bash
php yii serve
```

Приложение будет доступно по адресу: `http://localhost:8080`

##  API Endpoints

### Создание объявления
**POST** `/api/cars`
```json
{
  "title": "Toyota Camry",
  "description": "Отличное состояние, один владелец",
  "price": 25000.50,
  "photo_url": "https://example.com/car1.jpg",
  "contacts": "+79991234567",
  "options": {
    "brand": "Toyota",
    "model": "Camry", 
    "year": 2021,
    "body": "sedan",
    "mileage": 20000
  }
}
```

### Получение списка объявлений
**GET** `/api/cars?page=1`

### Получение конкретного объявления  
**GET** `/api/cars/{id}`

##  Архитектура

Проект реализован по многослойной архитектуре с использованием паттернов:

- **Service** - Бизнес-логика
- **Repository** - Работа с данными  
- **Entity** - Бизнес-сущности
- **DTO** - Data Transfer Objects

##  Структура БД

### Таблица `car`
- `id` (serial, PK)
- `title` (varchar)
- `description` (text) 
- `price` (decimal)
- `photo_url` (varchar)
- `contacts` (varchar)
- `created_at` (timestamp)

### Таблица `car_option`
- `id` (serial, PK)
- `car_id` (integer, FK)
- `brand` (varchar)
- `model` (varchar)
- `year` (integer)
- `body` (varchar) 
- `mileage` (integer)

---

## Примечание

Тесты и Docker контейнеризация отмечены как опциональные требования и могут быть добавлены в будущем.

