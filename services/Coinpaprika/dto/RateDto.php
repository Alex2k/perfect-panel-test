<?php

namespace app\services\Coinpaprika\dto;

readonly class RateDto
{
    public function __construct(
        public string $currency,
        public float $rate,
    ) {
    }
}
