<?php

namespace app\services\Coinpaprika\dto;

readonly class TickerDto
{
    public string $symbol;
    public float $price;

    public function __construct(array $data)
    {
        $this->symbol = strtoupper(trim((string)($data['symbol'] ?? '')));
        $this->price = (float)($data['quotes']['USD']['price'] ?? 0);
    }
}
