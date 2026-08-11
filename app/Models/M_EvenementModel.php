<?php

namespace App\Models;

use CodeIgniter\Model;

class M_EvenementModel extends Model
{
    protected $table = 'evenements';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = ['titre','date', 'lieu','created_by',];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'titre' => 'required|max_length[40]',
        'date'  => 'required|valid_date',
        'lieu'  => 'required|max_length[50]',
    ];
    public function countPresences(int $evenementId): int
    {
     return $this->db->table('presences')->where('evenement_id', $evenementId)->countAllResults();
    }
}