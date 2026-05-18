<?php

namespace App\Modules\transactions\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;
ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");
class Cotisation extends BaseController
{
    protected $globalModel;
    protected $request;
    protected $validation;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->globalModel = new Models();
        $this->request = \Config\Services::request();
        $this->validation = \Config\Services::validation();
        $this->db=\Config\Database::connect();
         $this->session = session();
    }

    public function index()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        
        $coop_id = $this->session->get('coop_id');

        // Récupération des rôles actifs
        $data['roles'] = $this->globalModel->getRequete("SELECT * FROM `roles` WHERE `STATUT_ROLE`=1");
    
        // Date du jour (format YYYY-MM-DD)
        $today = date('Y-m-d');
    
        // Récupération des membres actifs qui n’ont pas encore cotisé aujourd’hui
        $sql = "SELECT m.* 
                FROM membres m
                WHERE m.COOPERATIVE_ID= '".$coop_id."' AND m.STATUT_MEMBRES = 1
                  AND m.ID_MEMBRES NOT IN (
                      SELECT c.MEMBRE_ID 
                      FROM cotisations c 
                      WHERE DATE(c.DATE_COTISE) = ?
                  )
                ORDER BY m.NOM_MEMBRES, m.PRENOM_MEMBRES ASC";
    
        $data['membre'] = $this->db->query($sql, [$today])->getResultArray();
    
        return view('App\Modules\transactions\Views\Cotisation_view', $data);
    }
    

    public function add()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('');
        }

        $id_user = $this->session->get('user_id');
        $todays  = date("H:i:s");

        $donne = $this->request->getPost();

        // Validation côté serveur
        $rules = [
            'MEMBRE_ID' => [
                'label' => 'Membre',
                'rules' => 'required',
                'errors' => ['required' => 'Veuillez sélectionner un membre.']
            ],
            'MONTANT_COTISE' => [
                'label' => 'Montant Cotisé',
                'rules' => 'required',
                'errors' => ['required' => 'Montant obligatoire.']
            ],
            'ASSISATANCE' => [
                'label' => 'Assistance',
                'rules' => 'required',
                'errors' => ['required' => 'Assistance obligatoire.']
            ],
            'DATE_COTISE' => [
                'label' => 'Date Cotisation',
                'rules' => 'required',
                'errors' => ['required' => 'Date obligatoire.']
            ],
            'PRESENCE_ID' => [
                'label' => 'Présence',
                'rules' => 'required',
                'errors' => ['required' => 'Présence obligatoire.']
            ]
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $errors
            ]);
        }
        $date_cotise = $donne['DATE_COTISE'].' '.$todays;
        // print_r($date_cotise);die;
        // Préparer les données pour insertion
        $dataCotisation = [
            'MEMBRE_ID'          => $donne['MEMBRE_ID'],
            'MONTANT_COTISE'     => $donne['MONTANT_COTISE'],
            'ASSISATANCE'        => $donne['ASSISATANCE'],
            'DATE_COTISE'        => $donne['DATE_COTISE'],
            'CUMURE_COTISATION'  => $donne['CUMURE_COTISATION'],
            'CUMURE_ASSISTANCE'  => $donne['CUMURE_ASSISTANCE'],
            'PRESENCE_ID'        => $donne['PRESENCE_ID'],
            'COMMENT'            => $donne['COMMENTAIRE'],
            'FAIT_PAR'           => $id_user,
            'DATE_ACTION'        => $date_cotise,
            'STATUT_COTISE'      => 1 // validé par défaut
        ];

        $insertedId = $this->globalModel->create('cotisations', $dataCotisation);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Cotisation enregistrée avec succès.'
        ]);
    }


    public function getDataMembre()
    {
        $id_membre = $this->request->getPost('MEMBRE_ID');

        if (!$id_membre) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Membre non spécifié.'
            ]);
        }

        $db = \Config\Database::connect();
        $builder = $db->table('cotisations');
        $builder->select('SUM(MONTANT_COTISE) AS CUMURE_COTISATION, SUM(ASSISATANCE) AS CUMURE_ASSISTANCE');
        $builder->where('MEMBRE_ID', $id_membre);
        $query = $builder->get();
        $result = $query->getRowArray();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $result ?? ['CUMURE_COTISATION' => 0, 'CUMURE_ASSISTANCE' => 0]
        ]);
    }


}?>