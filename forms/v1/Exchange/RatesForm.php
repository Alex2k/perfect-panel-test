<?php

namespace app\forms\v1\Exchange;

use yii\base\Model;

class RatesForm extends Model
{
    public mixed $currency = null;

    public function rules(): array
    {
        return [
            ['currency', 'string'],
            ['currency', 'match', 'pattern' => '/^[a-zA-Z0-9,]+$/'],
        ];
    }

    /**
     * @return string[]
     */
    public function getCurrencies(): array
    {
        if (empty($this->currency)) {
            return [];
        }

        $items = explode(',', strtoupper($this->currency));

        return array_values(array_filter($items));
    }
}
