<?php

namespace app\controllers\v1;

use app\controllers\ApiController;
use app\enums\Currencies;
use app\exceptions\ValidationException;
use app\forms\v1\Exchange\ConvertForm;
use app\forms\v1\Exchange\RatesForm;
use app\services\Coinpaprika\CoinpaprikaService;
use Yii;
use yii\web\BadRequestHttpException;
use yii\web\MethodNotAllowedHttpException;

class ExchangeController extends ApiController
{
    private const METHODS = [
        'rates'   => 'GET',
        'convert' => 'POST',
    ];

    public function __construct(
        $id,
        $module,
        private readonly CoinpaprikaService $ratesService,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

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
        $form = new RatesForm();
        $form->load(Yii::$app->request->getQueryParams(), '');

        if (!$form->validate()) {
            throw new ValidationException($form->getErrors());
        }

        $rates = $this->ratesService->getRates($form->getCurrencies());

        $data = [];
        foreach ($rates as $rateDto) {
            $data[$rateDto->currency] = $this->formatDecimal($rateDto->rate);
        }

        return [
            'status' => 'success',
            'code'   => 200,
            'data'   => $data,
        ];
    }

    public function actionConvert(): array
    {
        $form = new ConvertForm();
        $form->load(Yii::$app->request->getBodyParams(), '');

        if (!$form->validate()) {
            throw new ValidationException($form->getErrors());
        }

        $isFromUsd = ($form->currency_from === Currencies::USD->value);

        $filterCoin = $isFromUsd ? $form->currency_to : $form->currency_from;
        $rates = $this->ratesService->getRates([$filterCoin]);

        if (!$rates) {
            throw new BadRequestHttpException("Unsupported currency: {$filterCoin}");
        }

        $rate = $rates[0]->rate;
        $amount = $form->value;

        $converted = $isFromUsd
            ? round($amount / $rate, 10)
            : round($amount * $rate, 2);

        return [
            'status' => 'success',
            'code'   => 200,
            'data'   => [
                'currency_from'   => $form->currency_from,
                'currency_to'     => $form->currency_to,
                'value'           => $amount,
                'converted_value' => $converted,
                'rate'            => $rate,
            ],
        ];
    }

    private function formatDecimal(float $number): string
    {
        $formatted = number_format($number, 10, '.', '');
        $withoutZeros = rtrim($formatted, '0');

        return rtrim($withoutZeros, '.');
    }
}
