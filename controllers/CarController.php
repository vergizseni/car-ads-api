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
    
        \Yii::info("=== CarController constructor ===");

        try {
            $this->carService = \Yii::$container->get(\app\components\services\CarServiceInterface::class);
            \Yii::info("✓ Using REAL Service from DI");
            
        } catch (\Exception $e) {
            \Yii::error("DI Service FAILED: " . $e->getMessage());
            
            try {
                $repository = new \app\components\repositories\CarRepository(\Yii::$app->db);
                $this->carService = new \app\components\services\CarService($repository);
                \Yii::info("✓ Using REAL Service created manually");
                
            } catch (\Exception $e2) {
                \Yii::error("Manual Service FAILED: " . $e2->getMessage());
                throw new \yii\web\ServerErrorHttpException('Service initialization failed: ' . $e2->getMessage());
            }
        }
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