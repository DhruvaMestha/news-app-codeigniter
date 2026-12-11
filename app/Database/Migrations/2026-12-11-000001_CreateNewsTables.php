<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateNewsTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true, 'unsigned' => true],
            'username' => ['type' => 'VARCHAR', 'constraint' => 50],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('users');

        $this->forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true, 'unsigned' => true],
            'title' => ['type' => 'VARCHAR', 'constraint' => 255],
            'category' => ['type' => 'VARCHAR', 'constraint' => 50],
            'summary' => ['type' => 'TEXT'],
            'body' => ['type' => 'TEXT'],
            'image' => ['type' => 'VARCHAR', 'constraint' => 100],
            'image_alt' => ['type' => 'VARCHAR', 'constraint' => 255],
            'published_at' => ['type' => 'DATE'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('articles');
    }

    public function down()
    {
        $this->forge->dropTable('articles');
        $this->forge->dropTable('users');
    }
}
