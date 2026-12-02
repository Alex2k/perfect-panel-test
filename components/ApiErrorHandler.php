<?php

namespace app\components;

use app\exceptions\ValidationException;
use yii\web\ErrorHandler;
use yii\web\HttpException;

class ApiErrorHandler extends ErrorHandler
{
    protected function convertExceptionToArray($exception): array
    {
        $statusCode = ($exception instanceof HttpException) ? $exception->statusCode : 500;

        $array = [
            'status'  => 'error',
            'code'    => $statusCode,
            'message' => $exception->getMessage() ?: 'Internal Server Error',
        ];

        if ($exception instanceof ValidationException && $exception->getErrors()) {
            $array['errors'] = $exception->getErrors();
        }

        if (YII_DEBUG) {
            $array['file'] = $exception->getFile();
            $array['line'] = $exception->getLine();
        }

        return $array;
    }
}
