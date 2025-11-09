<?php

namespace app\controllers;

use app\components\entities\CarCreateDto;
use app\components\services\CarServiceInterface;
use yii\rest\Controller;
use yii\web\BadRequestHttpException;
use yii\web\Response;

class CarController extends Controller
{
    private CarServiceInterface $carService;

    public function __construct($id, $module, CarServiceInterface $carService, $config = [])
    {
        $this->carService = $carService;
        parent::__construct($id, $module, $config);
    }

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
            'cors' => [
                'Origin' => ['*'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'OPTIONS'],
                'Access-Control-Request-Headers' => ['*'],
            ],
        ];

        $behaviors['contentNegotiator'] = [
            'class' => \yii\filters\ContentNegotiator::class,
            'formats' => [
                'application/json' => Response::FORMAT_JSON,
            ],
        ];

        return $behaviors;
    }

    //POST /car/create

    public function actionCreate()
    {
        $request = \Yii::$app->request;
        
        try {
            $carData = new CarCreateDto(
                $request->post('title'),
                (float)$request->post('price'),
                $request->post('contacts'),
                $request->post('description'),
                $request->post('photo_url'),
                $request->post('options')
            );

            $car = $this->carService->createCar($carData);

            \Yii::$app->response->setStatusCode(201);
            return $this->serializeCar($car);

        } catch (BadRequestHttpException $e) {
            \Yii::$app->response->setStatusCode(400);
            return ['error' => $e->getMessage()];
        } catch (\Exception $e) {
            \Yii::$app->response->setStatusCode(500);
            return ['error' => 'Внутренняя ошибка сервера'];
        }
    }

    //GET /car/{id}

    public function actionView($id)
    {
        try {
            $car = $this->carService->getCar((int)$id);

            if (!$car) {
                \Yii::$app->response->setStatusCode(404);
                return ['error' => 'Автомобиль не найден'];
            }

            return $this->serializeCar($car);

        } catch (BadRequestHttpException $e) {
            \Yii::$app->response->setStatusCode(400);
            return ['error' => $e->getMessage()];
        } catch (\Exception $e) {
            \Yii::$app->response->setStatusCode(500);
            return ['error' => 'Внутренняя ошибка сервера'];
        }
    }

    //GET /car/list

    public function actionList()
    {
        try {
            $page = (int)\Yii::$app->request->get('page', 1);
            $result = $this->carService->getCarsList($page);

            return [
                'data' => array_map([$this, 'serializeCar'], $result['cars']),
                'pagination' => $result['pagination'],
            ];

        } catch (BadRequestHttpException $e) {
            \Yii::$app->response->setStatusCode(400);
            return ['error' => $e->getMessage()];
        } catch (\Exception $e) {
            \Yii::$app->response->setStatusCode(500);
            return ['error' => 'Внутренняя ошибка сервера'];
        }
    }

    private function serializeCar($car)
    {
        return [
            'id' => $car->id,
            'title' => $car->title,
            'price' => $car->price,
            'contacts' => $car->contacts,
            'description' => $car->description,
            'photo_url' => $car->photo_url,
            'options' => $car->options,
        ];

        if ($car->options !== null) {
            $data['options'] = [
                'brand' => $car->options->brand,
                'model' => $car->options->model,
                'year' => $car->options->year,
                'body' => $car->options->body,
                'mileage' => $car->options->mileage,
            ];
        }

        return $data;
    }
}
