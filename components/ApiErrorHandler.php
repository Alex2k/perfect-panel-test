<?php

namespace app\components;

use yii\web\ErrorHandler;
use yii\web\HttpException;
use yii\web\UnprocessableEntityHttpException;

class ApiErrorHandler extends ErrorHandler
{
    protected function convertExceptionToArray($exception): array
    {
        $statusCode = ($exception instanceof HttpException) ? $exception->statusCode : 500;

        if ($exception instanceof UnprocessableEntityHttpException) {
            $array = [
                'status'  => 'error',
                'code'    => 422,
                'message' => 'Validation failed',
                'errors'  => json_decode($exception->getMessage(), true) ?: [],
            ];
        } else {
            $array = [
                'status'  => 'error',
                'code'    => $statusCode,
                'message' => $exception->getMessage() ?: 'Internal Server Error',
            ];
        }

        if (YII_DEBUG) {
            $array['file'] = $exception->getFile();
            $array['line'] = $exception->getLine();
        }

        return $array;
    }
}
