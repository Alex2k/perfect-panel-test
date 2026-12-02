<?php

namespace app\services\Coinpaprika;

use app\services\Coinpaprika\dto\RateDto;
use app\services\Coinpaprika\dto\TickerDto;

class CoinpaprikaService
{
    private const COMMISSION = 1.02;

    public function __construct(
        private readonly Client $client
    ) {
    }

    /**
     * @param string[] $filterCurrencies
     * @return RateDto[]
     */
    public function getRates(array $filterCurrencies = []): array
    {
        $rawRates = [];

        foreach ($this->client->getTickers() as $ticker) {
            $tickerDto = new TickerDto($ticker);

            if ($tickerDto->symbol === '' || isset($rawRates[$tickerDto->symbol]) || $tickerDto->price <= 0) {
                continue;
            }

            if ($filterCurrencies && !in_array($tickerDto->symbol, $filterCurrencies, true)) {
                continue;
            }

            $rawRates[$tickerDto->symbol] = $this->applyCommission($tickerDto->price);
        }

        asort($rawRates, SORT_NUMERIC);

        $result = [];
        foreach ($rawRates as $currency => $rate) {
            $result[] = new RateDto($currency, $rate);
        }

        return $result;
    }

    private function applyCommission(float $price): float
    {
        return round($price * self::COMMISSION, 10);
    }
}
