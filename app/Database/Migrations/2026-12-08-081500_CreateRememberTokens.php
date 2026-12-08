<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRememberTokens extends Migration
{
public function up()
{
    $this->forge->addField([
        'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
        'user_id'    => ['type' => 'INT', 'unsigned' => true],
        'selector'   => ['type' => 'VARCHAR', 'constraint' => 32],
        'token_hash' => ['type' => 'VARCHAR', 'constraint' => 64],
        'expires_at' => ['type' => 'DATETIME'],
        'created_at' => ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->addUniqueKey('selector');
    $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
    $this->forge->createTable('remember_tokens');
}

public function down()
{
    $this->forge->dropTable('remember_tokens');
}
}
