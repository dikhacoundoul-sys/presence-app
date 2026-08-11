<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\M_EvenementModel;
use App\Models\M_PresenceModel;
use App\Models\M_UtilisateurModel;

class C_AdminController extends BaseController
{
    public function dashboard()
    {
        $evenementModel = new M_EvenementModel();
        $userModel      = new M_UtilisateurModel();
        $presenceModel  = new M_PresenceModel();

        $data = [
            'nbEvenements'   => $evenementModel->countAllResults(),
            'nbParticipants' => $userModel->where('role', 'participant')->countAllResults(),
            'nbPresences'    => $presenceModel->countAllResults(),
            'derniersEvenements' => $evenementModel->orderBy('date', 'DESC')->findAll(5),
        ];
        return view('admin/dashbord', $data);
    }
}