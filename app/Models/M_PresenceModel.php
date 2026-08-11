<?php

namespace App\Models;

use CodeIgniter\Model;

class M_PresenceModel extends Model
{
    protected $table ='presences';
    protected $primaryKey ='id';
    protected $useAutoIncrement = true;
    protected $returnType ='array';

    protected $allowedFields = ['participant_id', 'evenement_id', 'date', 'heure_arrivee', 'statut'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules = [
        'participant_id'=> 'required|integer',
        'evenement_id'=> 'required|integer',
    ];
    public function dejaEnregistre(int $participantId, int $evenementId): bool
    {
     return $this->where('participant_id', $participantId)->where('evenement_id', $evenementId)->first() !== null;
    }
    public function getPresencesParEvenement(int $evenementId)
    {
        return $this->db->table('presences p')
            ->select('p.id, p.heure_arrivee, p.statut, u.nom, u.prenom, u.email')
            ->join('utilisateurs u', 'u.id = p.participant_id')
            ->where('p.evenement_id', $evenementId)
            ->get()
            ->getResultArray();
    }
    public function enregistrer(int $participantId, int $evenementId): void
    {
        $this->insert([
            'participant_id' => $participantId,
            'evenement_id'   => $evenementId,
            'date'           => date('Y-m-d'),
            'heure_arrivee'  => date('H:i:s'),
            'statut'         => 'present',
        ]);
    }
}