<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEvenements extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'=> ['type'=> 'INT','unsigned'=>true,'auto_increment' => true],
            'date' =>['type' =>'DATETIME'],
            'lieu' =>['type' =>'VARCHAR', 'constraint'=>100],
            'created_by' =>['type'=> 'INT', 'constraint'=>11,'unsigned'=>true],
            'created_at' => ['type'=>'DATETIME', 'null' => true],
            'updated_at' =>['type'=>'DATETIME', 'null' => true],
            'deleted_at' => ['type'=>'DATETIME', 'null' =>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('created_by','utilisateurs','id','CASCADE','CASCADE');
        $this->forge->createTable('evenements');
    }

    public function down()
    {
        $this->forge->dropTable('evenements');
    }
}
