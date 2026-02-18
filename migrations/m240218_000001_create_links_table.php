<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%links}}`.
 */
class m240218_000001_create_links_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%links}}', [
            'id' => $this->primaryKey(),
            'original_url' => $this->text()->notNull()->comment('Оригинальный URL'),
            'short_code' => $this->string(10)->notNull()->unique()->comment('Короткий код'),
            'created_at' => $this->integer()->notNull()->comment('Дата создания'),
            'click_count' => $this->integer()->defaultValue(0)->comment('Количество переходов'),
        ]);

        $this->createIndex('idx-short_code', '{{%links}}', 'short_code');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%links}}');
    }
}
