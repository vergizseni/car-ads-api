<?php

namespace app\controllers;

use yii\web\Controller;
use yii\web\Response;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;

class CarController extends Controller
{
    private $carService;

    public function __construct($id, $module, $config = [])
    {
        parent::__construct($id, $module, $config);
        $this->carService = new class {
            public function getCar($id) { 
                if ($id > 10) {
                    return null;
                }
                
                return [
                    'id' => $id,
                    'title' => "Toyota Camry $id",
                    'description' => "Отличное состояние, один владелец",
                    'price' => 25000.50 + ($id * 1000),
                    'photo_url' => "https://example.com/car$id.jpg",
                    'contacts' => "+7999123456$id",
                    'created_at' => date('Y-m-d H:i:s'),
                    'options' => [
                        'brand' => 'Toyota',
                        'model' => 'Camry',
                        'year' => 2020 + $id,
                        'body' => 'sedan',
                        'mileage' => 15000 + ($id * 5000)
                    ]
                ];
            }
            
            public function createCar($carData) { 
              
                if (empty($carData->title)) {
                    throw new BadRequestHttpException('Поле "title" обязательно для заполнения');
                }
                if (empty($carData->price) || $carData->price <= 0) {
                    throw new BadRequestHttpException('Поле "price" должно быть положительным числом');
                }
                if (empty($carData->contacts)) {
                    throw new BadRequestHttpException('Поле "contacts" обязательно для заполнения');
                }
                
                
                if (isset($carData->options) && $carData->options !== null) {
                    $requiredOptions = ['brand', 'model', 'year', 'body', 'mileage'];
                    foreach ($requiredOptions as $field) {
                        if (empty($carData->options[$field])) {
                            throw new BadRequestHttpException("Поле '{$field}' в options обязательно для заполнения");
                        }
                    }
                    
                    if ($carData->options['year'] < 1900 || $carData->options['year'] > date('Y') + 1) {
                        throw new BadRequestHttpException('Некорректный год выпуска');
                    }
                    
                    if ($carData->options['mileage'] < 0) {
                        throw new BadRequestHttpException('Пробег не может быть отрицательным');
                    }
                }
                
                
                return [
                    'id' => rand(1, 1000),
                    'title' => $carData->title,
                    'description' => $carData->description ?? null,
                    'price' => (float)$carData->price,
                    'photo_url' => $carData->photo_url ?? null,
                    'contacts' => $carData->contacts,
                    'created_at' => date('Y-m-d H:i:s'),
                    'options' => $carData->options ?? null
                ];
            }
            
            public function getCarsList($page) { 
                if ($page <= 0) {
                    throw new BadRequestHttpException('Номер страницы должен быть положительным числом');
                }
                
                $perPage = 10;
                $totalCars = 25; 
                
             
                $cars = [];
                $startId = ($page - 1) * $perPage + 1;
                
                for ($i = 0; $i < $perPage; $i++) {
                    $carId = $startId + $i;
                    if ($carId > $totalCars) break;
                    
                    $cars[] = [
                        'id' => $carId,
                        'title' => "Car $carId",
                        'description' => "Description for car $carId",
                        'price' => 20000.00 + ($carId * 1000),
                        'photo_url' => "https://example.com/photo$carId.jpg",
                        'contacts' => "+7999000" . sprintf('%04d', $carId),
                        'created_at' => date('Y-m-d H:i:s', time() - ($carId * 3600))
                    ];
                }
                
                return [
                    'cars' => $cars,
                    'pagination' => [
                        'page' => $page,
                        'perPage' => $perPage,
                        'total' => $totalCars,
                        'totalPages' => ceil($totalCars / $perPage)
                    ]
                ];
            }
        };
    }

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        
        if (isset($behaviors['csrf'])) {
            unset($behaviors['csrf']);
        }
        
        $behaviors['contentNegotiator'] = [
            'class' => \yii\filters\ContentNegotiator::class,
            'formats' => [
                'application/json' => Response::FORMAT_JSON,
            ],
        ];

        return $behaviors;
    }

    public function actionView($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                throw new BadRequestHttpException('Некорректный ID автомобиля');
            }
            
            $car = $this->carService->getCar((int)$id);
            
            if (!$car) {
                throw new NotFoundHttpException('Автомобиль не найден');
            }
            
            return $car;
            
        } catch (BadRequestHttpException $e) {
            \Yii::$app->response->setStatusCode(400);
            return ['error' => $e->getMessage()];
        } catch (NotFoundHttpException $e) {
            \Yii::$app->response->setStatusCode(404);
            return ['error' => $e->getMessage()];
        } catch (\Exception $e) {
            \Yii::$app->response->setStatusCode(500);
            return ['error' => 'Внутренняя ошибка сервера'];
        }
    }

    public function actionCreate()
    {
        try {
            $request = \Yii::$app->request;
            
            $car = $this->carService->createCar((object)[
                'title' => $request->post('title'),
                'description' => $request->post('description'),
                'price' => $request->post('price'),
                'photo_url' => $request->post('photo_url'),
                'contacts' => $request->post('contacts'),
                'options' => $request->post('options')
            ]);

            \Yii::$app->response->setStatusCode(201);
            return $car;

        } catch (BadRequestHttpException $e) {
            \Yii::$app->response->setStatusCode(400);
            return ['error' => $e->getMessage()];
        } catch (\Exception $e) {
            \Yii::$app->response->setStatusCode(500);
            return ['error' => 'Внутренняя ошибка сервера'];
        }
    }

    public function actionList()
    {
        try {
            $page = (int)\Yii::$app->request->get('page', 1);
            
            $result = $this->carService->getCarsList($page);
            return $result;
            
        } catch (BadRequestHttpException $e) {
            \Yii::$app->response->setStatusCode(400);
            return ['error' => $e->getMessage()];
        } catch (\Exception $e) {
            \Yii::$app->response->setStatusCode(500);
            return ['error' => 'Внутренняя ошибка сервера'];
        }
    }
}