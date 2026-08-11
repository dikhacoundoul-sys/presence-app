<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\M_QRCodeModel;
use App\Models\M_UtilisateurModel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class C_ParticipantController extends BaseController
{
    protected M_UtilisateurModel $userModel;
    protected M_QRCodeModel $qrcodeModel;
    public function __construct()
    {
        $this->userModel   = new M_UtilisateurModel();
        $this->qrcodeModel = new M_QRCodeModel();
    }
    public function dashboard()
    {
        $participant = $this->userModel->find(session()->get('utilisateurs_id'));
        return view('participant/dashboard', ['participant' => $participant]);
    }
    public function index()
    {
        $participants = $this->userModel->getParticipants();
        return view('admin/participants/index', ['participants' => $participants]);
    }
    public function create()
    {
        return view('admin/participants/createParticipants');
    }
    public function store()
    {
        $rules = [
            'nom'      => 'required|min_length[2]|max_length[30]',
            'prenom'   => 'required|min_length[2]|max_length[30]',
            'email'    => 'required|valid_email|is_unique[utilisateurs.email]',
        ];
        if (! $this->validate($rules)) {
            return view('admin/participants/createParticipants', ['validation' => $this->validator]);
        }
        $motDePasseTemp = bin2hex(random_bytes(4));
        $participantId = $this->userModel->insert([
            'nom'      => $this->request->getPost('nom'),
            'prenom'   => $this->request->getPost('prenom'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($motDePasseTemp, PASSWORD_DEFAULT),
            'role'     => 'participant',
        ], true);
        $this->qrcodeModel->genererCodePourParticipant($participantId);
        session()->setFlashdata('success', "Participant ajouté. Mot de passe temporaire : {$motDePasseTemp}");
        return redirect()->to('/admin/participants');
    }
    public function show($id)
    {
        $participant = $this->userModel->find($id);
        $qrcode      = $this->qrcodeModel->where('participant_id', $id)->first();
        if (! $participant || ! $qrcode) {
            return redirect()->to('/admin/participants')->with('erreur', 'Participant introuvable.');
        }
        return view('admin/participants/showParticipants', [
            'participant' => $participant,
            'qrcode'      => $qrcode,
        ]);
    }
    public function qrcode($id)
    {
        $qrcode = $this->qrcodeModel
            ->where('participant_id', $id)
            ->first();
        if (! $qrcode) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $qrCode = new QrCode($qrcode['code']);
        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        return $this->response
            ->setContentType($result->getMimeType())
            ->setBody($result->getString());
    }
}