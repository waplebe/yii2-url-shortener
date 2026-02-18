<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "links".
 *
 * @property int $id
 * @property string $original_url
 * @property string $short_code
 * @property int $created_at
 * @property int $click_count
 *
 * @property LinkLog[] $linkLogs
 */
class Link extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%links}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['original_url', 'short_code', 'created_at'], 'required'],
            [['original_url'], 'string'],
            [['created_at', 'click_count'], 'integer'],
            [['short_code'], 'string', 'max' => 10],
            [['short_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'original_url' => 'Оригинальный URL',
            'short_code' => 'Короткий код',
            'created_at' => 'Дата создания',
            'click_count' => 'Количество переходов',
        ];
    }

    /**
     * Gets query for [[LinkLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLinkLogs()
    {
        return $this->hasMany(LinkLog::class, ['link_id' => 'id']);
    }

    /**
     * Генерирует уникальный короткий код
     * @return string
     */
    public static function generateShortCode()
    {
        $length = 6;
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $maxAttempts = 100;
        
        for ($i = 0; $i < $maxAttempts; $i++) {
            $code = '';
            for ($j = 0; $j < $length; $j++) {
                $code .= $characters[random_int(0, strlen($characters) - 1)];
            }
            
            if (!self::find()->where(['short_code' => $code])->exists()) {
                return $code;
            }
        }
        
        // Если не удалось сгенерировать за 100 попыток, увеличиваем длину
        return self::generateShortCodeWithLength($length + 1);
    }

    /**
     * Генерирует код заданной длины
     * @param int $length
     * @return string
     */
    private static function generateShortCodeWithLength($length)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';
        for ($j = 0; $j < $length; $j++) {
            $code .= $characters[random_int(0, strlen($characters) - 1)];
        }
        return $code;
    }

    /**
     * Увеличивает счетчик переходов
     */
    public function incrementClickCount()
    {
        $this->updateCounters(['click_count' => 1]);
    }
}
