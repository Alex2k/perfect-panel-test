<?php

namespace app\exceptions;

use yii\web\UnprocessableEntityHttpException;

class ValidationException extends UnprocessableEntityHttpException
{
    public function __construct(
        private readonly array $errors = [],
        string $message = 'Validation failed',
        int $code = 0
    ) {
        parent::__construct($message, $code);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
