<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeletedEmailToUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'deleted_email' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'email',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'deleted_email');
    }
}