<?php

namespace App\Controllers;

use App\Models\Models;

class Login extends BaseController
{
    protected $session;
    protected $model;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->session = session();
        $this->model   = new Models();
    }

    public function index()
    {
        return view('Login_viewO');
    }

    public function check_login()
    {
        $username = trim($this->request->getPost('email'));
        $passwordPlain = $this->request->getPost('passWord');

        if (empty($username) || empty($passwordPlain)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Veuillez remplir tous les champs.'
            ]);
        }

        // Vérifier l’utilisateur
        $user = $this->model->getOne('membres', [
            'USERNAME'       => $username,
            'STATUT_MEMBRES' => 1
        ]);

        if (!$user) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Utilisateur non trouvé.'
            ]);
        }

        // Vérification mot de passe
        if (!password_verify($passwordPlain, $user['PASSWORD'])) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Mot de passe incorrect.'
            ]);
        }

        // Stocker en session
        $this->session->set([
            'user_id'   => $user['ID_MEMBRES'],
            'username'  => $user['USERNAME'],
            'role_id'   => $user['ROLE_ID'],
            'coop_id'   => $user['COOPERATIVE_ID'],
            'nom'       => $user['NOM_MEMBRES'],
            'prenom'    => $user['PRENOM_MEMBRES'],
            'email'     => $user['EMAIL_MEMBRES'],
            'telephone' => $user['TELEPHONE'],
            'photo'     => $user['PHOTO_PATH'],
            'isLoggedIn'=> true,
        ]);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Connexion réussie avec succès.'
        ]);
    }

    public function go_submit()
    {
        return redirect()->to(base_url('dashboard'));
    }

    public function do_logout()
    {
        $this->session->destroy();
        return redirect()->to(site_url('/'));
    }

    public function session_expired()
    {
        return view('session_expired');
    }
}
