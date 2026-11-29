<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateServiceFeaturesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'service_id' => [
                'type' => 'INT',
                'unsigned' => true,
            ],
            'feature' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'sort_order' => [
                'type' => 'INT',
                'default' => 0,
            ],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('service_id');

        $this->forge->addForeignKey(
            'service_id',
            'services',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('service_features');
    }

    public function down()
    {
        $this->forge->dropTable('service_features', true);
    }
}