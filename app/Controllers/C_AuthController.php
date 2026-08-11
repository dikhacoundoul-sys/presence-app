<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\M_UtilisateurModel;

class C_AuthController extends BaseController
{
    protected M_UtilisateurModel $userModel;
    public function __construct()
    {
        $this->userModel = new M_UtilisateurModel();
    }
    public function showRegister()
    {
        return view('inscription');
    }
    public function inscription()
    {
        $rules = [
            'nom'=> 'required|min_length[2]|max_length[30]',
            'prenom'=> 'required|min_length[2]|max_length[30]',
            'email'=> 'required|valid_email|is_unique[utilisateurs.email]',
            'password'=> 'required|min_length[6]',
            'password_confirm'=> 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return view('inscription', ['validation' => $this->validator]);
        }
        $this->userModel->insert([
            'nom'=> $this->request->getPost('nom'),
            'prenom'=> $this->request->getPost('prenom'),
            'email'=> $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'=> 'participant',
        ]);
        session()->setFlashdata('success', 'Compte créé avec succès. Connecte-toi.');
        return redirect()->to('/connexion');
    }
    public function showLogin()
    {
        return view('connexion');
    }
    public function connexion()
    {
        $rules = [
            'email'=> 'required|valid_email',
            'password'=> 'required',
        ];
        if (! $this->validate($rules)) {
            return view('connexion', ['validation' => $this->validator]);
        }
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $user = $this->userModel->where('email', $email)->first();
        if (! $user || ! password_verify($password, $user['password'])) {
            session()->setFlashdata('erreur', 'Email ou mot de passe incorrect.');
            return redirect()->to('/connexion');
        }
        session()->set([
            'utilisateurs_id' => $user['id'],
            'utilisateurs_nom'=> $user['nom'] .' '. $user['prenom'],
            'utilisateurs_role'=> $user['role'],
            'isLoggedIn' => true,
        ]);
        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/dashboard');
        }
        return redirect()->to('/participant/dashboard');
    }
    public function deconnexion()
    {
        session()->destroy();
        return redirect()->to('/connexion');
    }
}