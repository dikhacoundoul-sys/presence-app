<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/connexion')->with('erreur', 'Connecte-toi pour continuer.');
        }
        if ($arguments && ! in_array(session()->get('utilisateurs_role'), $arguments)) {
            return redirect()->to('/connexion')->with('erreur', 'Accès non autorisé.');
        }
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}