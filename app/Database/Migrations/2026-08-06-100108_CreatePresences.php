<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePresences extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'=> ['type'=> 'INT','unsigned'=>true, 'auto_increment' => true],
            'participant_id' =>['type'=>'INT','constraint' =>11,'unsigned'=>true],
            'evenement_id' =>['type'=>'INT','constraint' =>11,'unsigned'=>true],
            'date' =>['type' =>'DATE'],
            'heure_arrivee' =>['type' =>'TIME'],
            'statut' => ['type' => 'VARCHAR', 'constraint' =>20, 'default'=>'present'],
            'created_at' => ['type'=>'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('participant_id','utilisateurs','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('evenement_id','evenements','id','CASCADE','CASCADE');
        $this->forge->addUniqueKey(['evenement_id','participant_id']);
        $this->forge->createTable('presences');
    }

    public function down()
    {
        $this->forge->dropTable('presences');
    }
}
