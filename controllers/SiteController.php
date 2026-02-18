<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\Link;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\ErrorCorrectionLevel;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Создает короткую ссылку и QR-код
     * @return Response
     */
    public function actionCreateShortLink()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $url = Yii::$app->request->post('url');

        if (empty($url)) {
            return [
                'success' => false,
                'message' => 'URL не может быть пустым'
            ];
        }

        // Валидация URL
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            // Попробуем добавить http:// если его нет
            if (!preg_match('/^https?:\/\//', $url)) {
                $url = 'http://' . $url;
            }
            
            if (!filter_var($url, FILTER_VALIDATE_URL)) {
                return [
                    'success' => false,
                    'message' => 'Некорректный URL. Проверьте правильность введенного адреса.'
                ];
            }
        }

        // Проверка доступности URL
        if (!$this->checkUrlAvailability($url)) {
            return [
                'success' => false,
                'message' => 'Данный URL не доступен'
            ];
        }

        // Проверяем, существует ли уже такая ссылка
        $existingLink = Link::find()->where(['original_url' => $url])->one();
        
        if ($existingLink) {
            $link = $existingLink;
        } else {
            // Создаем новую ссылку
            $link = new Link();
            $link->original_url = $url;
            $link->short_code = Link::generateShortCode();
            $link->created_at = time();
            $link->click_count = 0;

            if (!$link->save()) {
                return [
                    'success' => false,
                    'message' => 'Ошибка при сохранении ссылки'
                ];
            }
        }

        // Генерируем QR-код
        $shortUrl = Yii::$app->urlManager->createAbsoluteUrl(['redirect/index', 'code' => $link->short_code]);
        $qrCodeUrl = $this->generateQrCode($shortUrl, $link->short_code);

        return [
            'success' => true,
            'shortUrl' => $shortUrl,
            'qrCode' => $qrCodeUrl,
            'message' => 'Ссылка успешно создана'
        ];
    }

    /**
     * Проверяет доступность URL
     * @param string $url
     * @return bool
     */
    private function checkUrlAvailability($url)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return $result !== false && $httpCode >= 200 && $httpCode < 400;
    }

    /**
     * Генерирует QR-код для URL
     * @param string $url
     * @param string $code
     * @return string Путь к файлу QR-кода
     */
    private function generateQrCode($url, $code)
    {
        $qrCode = QrCode::create($url)
            ->setSize(300)
            ->setMargin(10)
            ->setErrorCorrectionLevel(ErrorCorrectionLevel::HIGH);

        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        // Сохраняем QR-код в директорию web/qr-codes
        $qrDir = Yii::getAlias('@webroot/qr-codes');
        if (!is_dir($qrDir)) {
            mkdir($qrDir, 0755, true);
        }

        $filename = $code . '.png';
        $filePath = $qrDir . DIRECTORY_SEPARATOR . $filename;
        $result->saveToFile($filePath);

        return Yii::getAlias('@web/qr-codes/' . $filename);
    }
}
