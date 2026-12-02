<?php

namespace app\services\Coinpaprika;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use Yii;
use yii\web\ServerErrorHttpException;

class Client
{
    private const ENTRYPOINT = 'https://api.coinpaprika.com/v1';

    private GuzzleClient $httpClient;

    public function __construct(?GuzzleClient $httpClient = null)
    {
        $this->httpClient = $httpClient ?? new GuzzleClient([
            'timeout'         => 10.0,
            'connect_timeout' => 5.0,
            'headers'         => [
                'Accept' => 'application/json',
            ],
        ]);
    }

    public function getTickers(): array
    {
        try {
            $response = $this->httpClient->get(self::ENTRYPOINT . '/tickers');

            if ($response->getStatusCode() !== 200) {
                throw new ServerErrorHttpException('External rates service returned non-200 status');
            }

            $data = json_decode((string)$response->getBody(), true);

            if (!is_array($data)) {
                throw new ServerErrorHttpException('Invalid JSON received from external rates service');
            }

            return $data;
        } catch (GuzzleException $e) {
            Yii::error('Coinpaprika API request failed: ' . $e->getMessage(), __METHOD__);
            throw new ServerErrorHttpException('External rates service is temporarily unavailable');
        }
    }
}
