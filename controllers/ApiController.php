<?php

namespace app\controllers;

use app\components\BearerTokenFilter;
use yii\rest\Controller;
use yii\web\Response;

class ApiController extends Controller
{
    public function behaviors(): array
    {
        $behaviors = parent::behaviors();

        $behaviors['contentNegotiator']['formats'] = [
            'application/json' => Response::FORMAT_JSON,
        ];

        $behaviors['bearerAuth'] = [
            'class' => BearerTokenFilter::class,
        ];

        return $behaviors;
    }
}
