<?php

namespace App\Models;

use CodeIgniter\Model;

class M_UtilisateurModel extends Model
{
    protected $table = 'utilisateurs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    //protected $useSoftDeletes = true;

    protected $allowedFields = ['nom', 'prenom', 'email', 'password', 'role',];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'nom'   => 'required|min_length[2]|max_length[30]',
        'email' => 'required|valid_email|is_unique[utilisateurs.email,id,{id}]',
        'role'  => 'required|in_list[admin,participant]',
    ];
    public function getParticipants()
    {
        return $this->where('role', 'participant')->findAll();
    }
}