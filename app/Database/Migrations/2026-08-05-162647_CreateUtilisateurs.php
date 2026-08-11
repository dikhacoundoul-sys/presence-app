<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUtilisateurs extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'=> ['type'=> 'INT','unsigned'=>true,'auto_increment' => true],
            'nom' =>['type'=>'VARCHAR', 'constraint' => 100],
            'prenom' =>['type' =>'VARCHAR', 'constraint' => 100],
            'email' =>['type' =>'VARCHAR', 'constraint'=>100],
            'password' =>['type' =>'VARCHAR', 'constraint' =>255],
            'role' => ['type' => 'ENUM', 'constraint' =>['admin','participant']],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' =>['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' =>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('utilisateurs');
    }

    public function down()
    {
        $this->forge->dropTable('utilisateurs');
    }
}
