<?php

namespace app\controllers;

class ApiController extends JsonApiController
{
    public function actionPing(): array
    {
        return [
            'status' => 'ok',
            'time' => time(),
        ];
    }
}
