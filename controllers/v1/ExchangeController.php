<?php

namespace app\controllers\v1;

use app\controllers\ApiController;
use app\forms\v1\Exchange\ConvertForm;
use Yii;
use yii\base\InvalidConfigException;
use yii\web\BadRequestHttpException;
use yii\web\MethodNotAllowedHttpException;
use yii\web\UnprocessableEntityHttpException;

class ExchangeController extends ApiController
{
    private const METHODS = [
        'rates'   => 'GET',
        'convert' => 'POST',
    ];

    /**
     * Единая точка входа: /api/v1?method=<method_name>
     * @throws BadRequestHttpException|MethodNotAllowedHttpException|InvalidConfigException
     */
    public function actionIndex(): array
    {
        $request = Yii::$app->request;
        $method = (string)$request->get('method', '');

        if (!isset(self::METHODS[$method])) {
            throw new BadRequestHttpException('Unknown or missing method parameter');
        }

        $expectedHttpMethod = self::METHODS[$method];

        if ($request->getMethod() !== $expectedHttpMethod) {
            throw new MethodNotAllowedHttpException("Method {$method} allows only {$expectedHttpMethod}");
        }

        return match ($method) {
            'rates'   => $this->actionRates(),
            'convert' => $this->actionConvert(),
        };
    }

    public function actionRates(): array
    {
        $currencyParam = (string)Yii::$app->request->get('currency', '');

        return [
            'status' => 'success',
            'code'   => 200,
            'data'   => [
                'USD' => 1.02,
                'BTC' => 60557.87,
            ],
        ];
    }

    public function actionConvert(): array
    {
        $form = new ConvertForm();
        $form->load(Yii::$app->request->getBodyParams(), '');

        if (!$form->validate()) {
            throw new UnprocessableEntityHttpException(json_encode($form->getErrors()));
        }

        return [
            'status' => 'success',
            'code'   => 200,
            'data'   => [
                'currency_from'   => $form->currency_from,
                'currency_to'     => $form->currency_to,
                'value'           => $form->value,
                'converted_value' => 1.00,
                'rate'            => 1.00,
            ],
        ];
    }
}
