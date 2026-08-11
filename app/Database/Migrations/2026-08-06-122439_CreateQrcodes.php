<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQrcodes extends Migration
{
    public function up()
    {
         $this->forge->addField([
            'id'=> ['type'=> 'INT','unsigned'=>true,'auto_increment' => true],
            'participant_id' =>['type'=>'INT','constraint' =>11,'unsigned'=>true],
            'code' =>['type' => 'VARCHAR', 'constraint' =>100,'unique'=>true],
            'date_generation' =>['type' =>'DATE'],
            'created_at' => ['type'=>'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('participant_id','utilisateurs','id','CASCADE','CASCADE');
        $this->forge->createTable('qrcodes');
    }

    public function down()
    {
         $this->forge->dropTable('qrcodes');
    }
}
