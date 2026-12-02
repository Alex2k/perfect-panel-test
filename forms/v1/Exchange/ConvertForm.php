<?php

namespace app\forms\v1\Exchange;

use app\enums\Currencies;
use yii\base\Model;

class ConvertForm extends Model
{
    public mixed $currency_from = null;
    public mixed $currency_to = null;
    public mixed $value = null;

    public function rules(): array
    {
        return [
            [['currency_from', 'currency_to', 'value'], 'required'],
            [['currency_from', 'currency_to'], 'string'],
            [['currency_from', 'currency_to'], 'filter', 'filter' => fn($v) => strtoupper(trim($v)), 'skipOnError' => true],
            ['value', 'number', 'min' => 0.01, 'tooSmall' => 'Minimum exchange value is 0.01'],
            ['value', 'filter', 'filter' => 'floatval', 'skipOnError' => true],
            ['currency_to', 'validateUsdPair'],
        ];
    }

    public function validateUsdPair(string $attribute): void
    {
        if ($this->hasErrors()) {
            return;
        }

        if ($this->currency_from === $this->currency_to) {
            $this->addError($attribute, 'Currencies must be different');
            return;
        }

        $baseCurrency = Currencies::USD->value;

        if ($this->currency_from !== $baseCurrency && $this->currency_to !== $baseCurrency) {
            $this->addError($attribute, "Exchange is supported only relative to {$baseCurrency}");
        }
    }
}
