<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class BaseController extends Controller
{
    protected $session;
    protected $userId;
    protected $username;
    protected $roleId;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, 
                                   \CodeIgniter\HTTP\ResponseInterface $response, 
                                   \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // Démarrer la session
        $this->session = session();

        // Récupérer les informations de l'utilisateur connecté
        $this->userId   = $this->session->get('user_id');
        $this->username = $this->session->get('username');
        $this->roleId   = $this->session->get('role_id');
    }

    /**
     * Vérifie si l'utilisateur est connecté
     */
    protected function isLoggedIn()
    {
        return !empty($this->userId);
    }

    /**
     * Retourne l'utilisateur connecté ou renvoie JSON d'erreur
     */
    protected function requireLogin()
    {
        if (!$this->isLoggedIn()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Utilisateur non authentifié.'
            ])->send();
        }
        return true;
    }
}
