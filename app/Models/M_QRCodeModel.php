<?php

namespace App\Models;

use CodeIgniter\Model;

class M_QRCodeModel extends Model
{
    protected $table = 'qrcodes';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = ['participant_id', 'code', 'date_generation'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $validationRules = [
        'participant_id' => 'required|integer',
        'code' => 'required|is_unique[qrcodes.code]',
    ];
    public function genererCodePourParticipant(int $participantId): string
    {
        $code = 'PRES-'.$participantId.'-'.bin2hex(random_bytes(6));
        $this->insert([
            'participant_id'=> $participantId,
            'code'=> $code,
            'date_generation'=> date('Y-m-d H:i:s'),
        ]);
        return $code;
    }
    public function findByCode(string $code)
    {
        return $this->where('code', $code)->first();
    }
}