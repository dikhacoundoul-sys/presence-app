<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\M_EvenementModel;
use App\Models\M_PresenceModel;
use App\Models\M_QRCodeModel;

class C_ScanController extends BaseController
{
    protected M_QrCodeModel $qrcodeModel;
    protected M_PresenceModel $presenceModel;
    protected M_EvenementModel $evenementModel;

    public function __construct()
    {
        $this->qrcodeModel    = new M_QRCodeModel();
        $this->presenceModel  = new M_PresenceModel();
        $this->evenementModel = new M_EvenementModel();
    }
    public function scan($evenementId)
    {
        $evenement = $this->evenementModel->find($evenementId);
        if (! $evenement) {
            return redirect()->to('/admin/evenements')->with('erreur', 'Événement introuvable.');
        }
        return view('admin/scan/scan', ['evenement' => $evenement]);
    }
    public function process()
    {
        $code         = $this->request->getPost('code');
        $evenementId  = $this->request->getPost('evenement_id');
        $qrcode = $this->qrcodeModel->findByCode($code);
        if (! $qrcode) {
            return $this->response->setJSON([
                'status'  => 'erreur',
                'message' => 'QR code invalide.',
            ]);
        }
        $participantId = $qrcode['participant_id'];
        if ($this->presenceModel->dejaEnregistre($participantId, $evenementId)) {
            return $this->response->setJSON([
                'status'  => 'warning',
                'message' => 'Ce participant est déjà enregistré pour cet événement.',
            ]);
        }
        $this->presenceModel->enregistrer($participantId, $evenementId);
        $userModel   = new \App\Models\M_UtilisateurModel();
        $participant = $userModel->find($participantId);
        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Présence enregistrée : ' . $participant['nom'] . ' ' . $participant['prenom'],
        ]);
    }
}