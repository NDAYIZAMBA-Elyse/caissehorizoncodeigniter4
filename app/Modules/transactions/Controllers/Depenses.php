<?php

namespace App\Modules\transactions\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;

ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class Depenses extends BaseController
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
        $this->db = \Config\Database::connect();
        $this->session = session();
    }

    public function index()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }
        
        $coop_id = $this->session->get('coop_id');
        
        $data['membres'] = $this->globalModel->getRequete("SELECT ID_MEMBRES, NOM_MEMBRES, PRENOM_MEMBRES 
            FROM membres 
            WHERE COOPERATIVE_ID = '".$coop_id."' 
            AND STATUT_MEMBRES = 1
            ORDER BY NOM_MEMBRES, PRENOM_MEMBRES");
        
        return view('App\Modules\transactions\Views\Depenses_view', $data);
    }

    public function liste()
    {
        $draw   = $this->request->getPost('draw');
        $start  = $this->request->getPost('start');
        $length = $this->request->getPost('length');
        $search = $this->request->getPost('search')['value'] ?? '';
        $coop_id = $this->session->get('coop_id');

        $baseQuery = "SELECT 
            d.ID_DEPENSE,
            d.DATE_DEPENSE,
            d.MONTANT_DEPENSE,
            d.IS_ASSISTANCE,
            d.MOTIF_DEPENSE,
            d.STATUT,
            CONCAT(m.NOM_MEMBRES, ' ', m.PRENOM_MEMBRES) as NOM_MEMBRE,
            CONCAT(u.NOM_MEMBRES, ' ', u.PRENOM_MEMBRES) as FAIT_PAR_NOM
            FROM depenses d
            LEFT JOIN membres m ON d.ID_MEMBRE = m.ID_MEMBRES
            LEFT JOIN membres u ON d.FAIT_PAR = u.ID_MEMBRES
            WHERE u.COOPERATIVE_ID = '".$coop_id."'";

        $where = '';

        if (!empty($search)) {
            $escaped = $this->globalModel->db->escapeLikeString($search);
            $where .= " AND (d.MOTIF_DEPENSE LIKE '%$escaped%' 
                        OR d.MONTANT_DEPENSE LIKE '%$escaped%' 
                        OR m.NOM_MEMBRES LIKE '%$escaped%')";
        }

        $orderBy = " ORDER BY d.DATE_DEPENSE DESC, d.ID_DEPENSE DESC";
        $limit   = " LIMIT $start, $length";

        $queryData   = $baseQuery . $where . $orderBy . $limit;
        $queryFilter = $baseQuery . $where;

        $results = $this->globalModel->datatable($queryData);

        $data = [];
        foreach ($results as $index => $row) {
            $btnClass = $row->STATUT == 1 ? 'btn-danger' : 'btn-success';
            $btnTitle = $row->STATUT == 1 ? 'Désactiver' : 'Activer';
            $btnIcon  = $row->STATUT == 1 ? 'mdi mdi-close-circle' : 'mdi mdi-check-circle';
            
            $statutName = $row->STATUT == 1 
                ? '<span class="badge bg-success text-secondary">Actif</span>'
                : '<span class="badge bg-danger text-secondary">Inactif</span>';

            $typeBadge = $row->IS_ASSISTANCE == 1 
                ? '<span class="badge bg-primary text-secondary">Assistance</span>'
                : '<span class="badge bg-info text-secondary">Dépense</span>';

            $actions = '<div class="text-nowrap">
                <a class="btn btn-sm btn-info" title="Modifier" onclick="edit_depense(' . $row->ID_DEPENSE . ')">
                    <i class="mdi mdi-pencil"></i>
                </a>
                <a class="btn btn-sm '.$btnClass.'" title="'.$btnTitle.'" onclick="changerStatut(' . $row->ID_DEPENSE .','. $row->STATUT. ')">
                    <i class="'.$btnIcon.'"></i>
                </a>
            </div>';

            $data[] = [
                $index + 1,
                $row->DATE_DEPENSE,
                number_format($row->MONTANT_DEPENSE, 0, ',', ' ') . ' FBU',
                $typeBadge,
                $row->NOM_MEMBRE ?: '-',
                substr($row->MOTIF_DEPENSE, 0, 50) . (strlen($row->MOTIF_DEPENSE) > 50 ? '...' : ''),
                $row->FAIT_PAR_NOM ?: '-',
                $statutName,
                $actions,
            ];
        }

        return $this->response->setJSON([
            'draw' => intval($draw),
            'recordsTotal' => $this->globalModel->allData($baseQuery),
            'recordsFiltered' => $this->globalModel->filtrer($queryFilter),
            'data' => $data
        ]);
    }

    public function add()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('');
        }

        $id_user = $this->session->get('user_id');
        $coop_id = $this->session->get('coop_id');
        $todays  = date("Y-m-d H:i:s");
        $donne = $this->request->getPost();

        $rules = [
            'date_depense' => [
                'label' => 'Date',
                'rules' => 'required',
                'errors' => ['required' => 'Ce champ est obligatoire.']
            ],
            'montant_depense' => [
                'label' => 'Montant',
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => 'Ce champ est obligatoire.',
                    'numeric' => 'Le montant doit être un nombre.',
                    'greater_than' => 'Le montant doit être supérieur à 0.'
                ]
            ],
            'is_assistance' => [
                'label' => 'Type',
                'rules' => 'required|in_list[0,1]',
                'errors' => ['required' => 'Ce champ est obligatoire.']
            ],
            'motif_depense' => [
                'label' => 'Motif',
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Ce champ est obligatoire.',
                    'min_length' => 'Le motif doit contenir au moins 3 caractères.'
                ]
            ]
        ];

        if ($donne['is_assistance'] == 1) {
            $rules['id_membre'] = [
                'label' => 'Bénéficiaire',
                'rules' => 'required',
                'errors' => ['required' => 'Veuillez sélectionner un bénéficiaire.']
            ];
        }

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $errors
            ]);
        }

        $dataDepense = [
            'DATE_DEPENSE' => $donne['date_depense'],
            'MONTANT_DEPENSE' => $donne['montant_depense'],
            'IS_ASSISTANCE' => $donne['is_assistance'],
            'ID_MEMBRE' => $donne['id_membre'] ?: null,
            'MOTIF_DEPENSE' => $donne['motif_depense'],
            'FAIT_PAR' => $id_user,
            'DATE_ACTION' => $todays,
            'STATUT' => 1
        ];

        $this->globalModel->create('depenses', $dataDepense);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Dépense enregistrée avec succès.'
        ]);
    }

    public function getOne($id)
    {
        $row = $this->globalModel->getOne('depenses', ['ID_DEPENSE' => $id]);
        return $this->response->setJSON($row);
    }

    public function update()
    {
        $id_user = $this->session->get('user_id');
        $coop_id = $this->session->get('coop_id');
        $todays  = date("Y-m-d H:i:s");
        $donne = $this->request->getPost();

        $rules = [
            'date_depense' => [
                'label' => 'Date',
                'rules' => 'required',
                'errors' => ['required' => 'Ce champ est obligatoire.']
            ],
            'montant_depense' => [
                'label' => 'Montant',
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => 'Ce champ est obligatoire.',
                    'numeric' => 'Le montant doit être un nombre.',
                    'greater_than' => 'Le montant doit être supérieur à 0.'
                ]
            ],
            'is_assistance' => [
                'label' => 'Type',
                'rules' => 'required|in_list[0,1]',
                'errors' => ['required' => 'Ce champ est obligatoire.']
            ],
            'motif_depense' => [
                'label' => 'Motif',
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Ce champ est obligatoire.',
                    'min_length' => 'Le motif doit contenir au moins 3 caractères.'
                ]
            ]
        ];

        if ($donne['is_assistance'] == 1) {
            $rules['id_membre'] = [
                'label' => 'Bénéficiaire',
                'rules' => 'required',
                'errors' => ['required' => 'Veuillez sélectionner un bénéficiaire.']
            ];
        }

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $errors
            ]);
        }

        $dataDepense = [
            'DATE_DEPENSE' => $donne['date_depense'],
            'MONTANT_DEPENSE' => $donne['montant_depense'],
            'IS_ASSISTANCE' => $donne['is_assistance'],
            'ID_MEMBRE' => $donne['id_membre'] ?: null,
            'MOTIF_DEPENSE' => $donne['motif_depense'],
            'FAIT_PAR' => $id_user,
            'DATE_ACTION' => $todays,
            'STATUT' => $donne['statut'] ?? 1
        ];

        $this->globalModel->updateData('depenses', ['ID_DEPENSE' => $donne['id_depense']], $dataDepense);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Dépense modifiée avec succès.'
        ]);
    }

    public function changerStatut()
    {
        $post = $this->request->getPost();

        if (!isset($post['depense_id']) || !isset($post['statut'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Les données requises sont manquantes.'
            ]);
        }

        $depense_id = (int) $post['depense_id'];
        $statut = (int) $post['statut'];
        $statut = $statut == 1 ? 0 : 1;
        
        $updated = $this->globalModel->updateData('depenses', ['ID_DEPENSE' => $depense_id], ['STATUT' => $statut]);

        if ($updated) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Statut modifié avec succès.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Échec de l\'opération.'
            ]);
        }
    }

    public function statistiques()
    {
        if (!$this->session->get('isLoggedIn')) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Session expirée'
            ]);
        }

        $coop_id = $this->session->get('coop_id');
        
        $stats = $this->globalModel->getRequeteOne("
            SELECT 
                COALESCE(SUM(MONTANT_DEPENSE), 0) as total,
                COALESCE(SUM(CASE WHEN IS_ASSISTANCE = 1 THEN MONTANT_DEPENSE ELSE 0 END), 0) as total_assistance,
                COALESCE(SUM(CASE WHEN IS_ASSISTANCE = 0 THEN MONTANT_DEPENSE ELSE 0 END), 0) as total_autres,
                COUNT(*) as nombre_depenses
            FROM depenses 
            WHERE STATUT = 1
        ");

        return $this->response->setJSON([
            'status' => true,
            'data' => $stats
        ]);
    }
}
?>