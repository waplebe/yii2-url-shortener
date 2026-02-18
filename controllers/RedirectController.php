<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\Link;
use app\models\LinkLog;

class RedirectController extends Controller
{
    /**
     * Обрабатывает переход по короткой ссылке
     * @param string $code Короткий код ссылки
     * @return \yii\web\Response
     * @throws NotFoundHttpException
     */
    public function actionIndex($code)
    {
        $link = Link::find()->where(['short_code' => $code])->one();

        if (!$link) {
            throw new NotFoundHttpException('Ссылка не найдена');
        }

        // Получаем IP адрес пользователя
        $ipAddress = Yii::$app->request->userIP;
        if (empty($ipAddress) || $ipAddress === '::1') {
            $ipAddress = '127.0.0.1';
        }

        // Логируем переход
        $log = new LinkLog();
        $log->link_id = $link->id;
        $log->ip_address = $ipAddress;
        $log->user_agent = Yii::$app->request->userAgent;
        $log->created_at = time();
        $log->save();

        // Увеличиваем счетчик переходов
        $link->incrementClickCount();

        // Выполняем редирект на оригинальный URL
        return $this->redirect($link->original_url, 301);
    }
}
