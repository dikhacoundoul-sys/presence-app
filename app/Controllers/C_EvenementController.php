<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\M_EvenementModel;

class C_EvenementController extends BaseController
{
    protected M_EvenementModel $evenementModel;
    public function __construct()
    {
        $this->evenementModel = new M_EvenementModel();
    }
    public function index()
    {
        $evenements = $this->evenementModel->orderBy('date', 'DESC')->findAll();
        return view('admin/evenements/index', ['evenements' => $evenements]);
    }
    public function create()
    {
        return view('admin/evenements/createEvenements');
    }
    public function store()
    {
        $rules = [
            'titre' => 'required|max_length[40]',
            'date'  => 'required|valid_date',
            'lieu'  => 'required|max_length[50]',
        ];
        if (! $this->validate($rules)) {
            return view('admin/evenements/createEvenements', ['validation' => $this->validator]);
        }
        $this->evenementModel->insert([
            'titre'=> $this->request->getPost('titre'),
            'date'=> $this->request->getPost('date'),
            'lieu'=> $this->request->getPost('lieu'),
            'created_by'=> session()->get('utilisateurs_id'),
        ]);
        session()->setFlashdata('success', 'Événement créé avec succès.');
        return redirect()->to('/admin/evenements');
    }
    public function edit($id)
    {
        $evenement = $this->evenementModel->find($id);
        if (! $evenement) {
            return redirect()->to('/admin/evenements')->with('erreur', 'Événement introuvable.');
        }
        return view('admin/evenements/editEvenements', ['evenement' => $evenement]);
    }
    public function update($id)
    {
        $evenement = $this->evenementModel->find($id);
        if (! $evenement) {
            return redirect()->to('/admin/evenements')->with('erreur', 'Événement introuvable.');
        }
        $rules = [
            'titre' => 'required|max_length[40]',
            'date'  => 'required|valid_date',
            'lieu'  => 'required|max_length[50]',
        ];
        if (! $this->validate($rules)) {
            return view('admin/evenements/editEvenements', [
                'evenement'  => $evenement,
                'validation' => $this->validator,
            ]);
        }
        $this->evenementModel->update($id, [
            'titre'=> $this->request->getPost('titre'),
            'date'=> $this->request->getPost('date'),
            'lieu'=> $this->request->getPost('lieu'),
        ]);
        session()->setFlashdata('success', 'Événement modifié avec succès.');
        return redirect()->to('/admin/evenements');
    }
    public function delete($id)
    {
        $evenement = $this->evenementModel->find($id);
        if (! $evenement) {
            return redirect()->to('/admin/evenements')->with('erreur', 'Événement introuvable.');
        }
        $this->evenementModel->delete($id);
        session()->setFlashdata('success', 'Événement supprimé.');
        return redirect()->to('/admin/evenements');
    }
    public function presences($id)
    {
        $evenement = $this->evenementModel->find($id);
        if (! $evenement) {
            return redirect()->to('/admin/evenements')->with('erreur', 'Événement introuvable.');
        }
        return view('admin/evenements/presences', ['evenement' => $evenement]);
    }
    public function presencesJson($id)
    {
        $presenceModel = new \App\Models\M_PresenceModel();
        $presences = $presenceModel->getPresencesParEvenement($id);
        return $this->response->setJSON(['presences' => $presences]);
    }
}