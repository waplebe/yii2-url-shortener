<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "link_logs".
 *
 * @property int $id
 * @property int $link_id
 * @property string $ip_address
 * @property string|null $user_agent
 * @property int $created_at
 *
 * @property Link $link
 */
class LinkLog extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%link_logs}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['link_id', 'ip_address', 'created_at'], 'required'],
            [['link_id', 'created_at'], 'integer'],
            [['user_agent'], 'string'],
            [['ip_address'], 'string', 'max' => 45],
            [['link_id'], 'exist', 'skipOnError' => true, 'targetClass' => Link::class, 'targetAttribute' => ['link_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'link_id' => 'Link ID',
            'ip_address' => 'IP адрес',
            'user_agent' => 'User Agent',
            'created_at' => 'Дата перехода',
        ];
    }

    /**
     * Gets query for [[Link]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLink()
    {
        return $this->hasOne(Link::class, ['id' => 'link_id']);
    }
}
