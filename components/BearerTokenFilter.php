<?php

namespace app\components;

use Yii;
use yii\base\ActionFilter;
use yii\web\ForbiddenHttpException;

class BearerTokenFilter extends ActionFilter
{
    /**
     * @throws ForbiddenHttpException
     */
    public function beforeAction($action): bool
    {
        $authHeader = (string)Yii::$app->request->headers->get('Authorization', '');
        $expectedToken = (string)(Yii::$app->params['apiToken'] ?? '');

        if ($expectedToken === '' || !hash_equals('Bearer ' . $expectedToken, $authHeader)) {
            throw new ForbiddenHttpException('Invalid token');
        }

        return true;
    }
}
