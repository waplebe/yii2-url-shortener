<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%link_logs}}`.
 */
class m240218_000002_create_link_logs_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%link_logs}}', [
            'id' => $this->primaryKey(),
            'link_id' => $this->integer()->notNull()->comment('ID ссылки'),
            'ip_address' => $this->string(45)->notNull()->comment('IP адрес'),
            'user_agent' => $this->text()->comment('User Agent'),
            'created_at' => $this->integer()->notNull()->comment('Дата перехода'),
        ]);

        $this->createIndex('idx-link_id', '{{%link_logs}}', 'link_id');
        $this->addForeignKey(
            'fk-link_logs-link_id',
            '{{%link_logs}}',
            'link_id',
            '{{%links}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-link_logs-link_id', '{{%link_logs}}');
        $this->dropTable('{{%link_logs}}');
    }
}
