<?php

namespace App\Modules\transactions\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;
ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class ListeCotisation extends BaseController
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
        $data['roles'] = $this->globalModel->getRequete("SELECT * FROM roles WHERE STATUT_ROLE=1");
        $data['date'] = $this->globalModel->getRequete("SELECT DISTINCT DATE_FORMAT(c.DATE_COTISE, '%Y-%m-%d') AS DATE_COTISE
            FROM cotisations c
            JOIN membres m ON m.ID_MEMBRES = c.MEMBRE_ID
            WHERE m.COOPERATIVE_ID = '".$coop_id."'
            ORDER BY DATE_COTISE DESC
        ");
        return view('App\Modules\transactions\Views\ListeCotisation_view', $data);
    }


    public function liste()
    {
        $draw   = intval($this->request->getPost('draw'));
        $start  = intval($this->request->getPost('start') ?? 0);
        $length = intval($this->request->getPost('length') ?? 10);
        $profil = $this->session->get('role_id');
        $id_user= $this->session->get('user_id');
        $coop_id = $this->session->get('coop_id');
        $filterDate = $this->request->getPost('filterDate');
        $today = date('Y-m-d');
        
        $searchArray = $this->request->getPost('search');
        $search = is_array($searchArray) ? $searchArray['value'] : '';

        $baseQuery = "SELECT c.ID_COTISATION, c.MEMBRE_ID, c.MONTANT_COTISE, c.ASSISATANCE,
                c.DATE_COTISE, c.CUMURE_COTISATION, c.CUMURE_ASSISTANCE,
                c.PRESENCE_ID, c.FAIT_PAR, c.DATE_ACTION, c.STATUT_COTISE,
                m.NOM_MEMBRES, m.PRENOM_MEMBRES,u.NOM_MEMBRES as USERS_NOM, u.PRENOM_MEMBRES as USERS_PRENOM, m.PHOTO_PATH
            FROM cotisations c
            JOIN membres m ON m.ID_MEMBRES = c.MEMBRE_ID
            JOIN membres u ON u.ID_MEMBRES = c.FAIT_PAR
            WHERE c.STATUT_COTISE = 1 AND m.COOPERATIVE_ID =".$coop_id;

        // if ($profil == 2) {
        //     $baseQuery .= ' AND DATE_FORMAT(c.DATE_COTISE, "%Y-%m-%d") = "' . $today . '"';
        // } else {
            if (!empty($filterDate)) {
                $baseQuery .= ' AND DATE_FORMAT(c.DATE_COTISE, "%Y-%m-%d") = "' . $filterDate . '"';
            }
        // }

        $where = '';
        if (!empty($search)) {
            $escaped = $this->globalModel->db->escapeLikeString($search);
            $where .= " AND (
                m.NOM_MEMBRES LIKE '%$escaped%' 
                OR m.PRENOM_MEMBRES LIKE '%$escaped%' 
                OR c.DATE_COTISE LIKE '%$escaped%'
            )";
        }

        $orderBy = " ORDER BY c.DATE_COTISE DESC";
        $limit   = " LIMIT $start, $length";

        $queryData   = $baseQuery . $where . $orderBy . $limit;
        $queryFilter = $baseQuery . $where;

        $results = $this->globalModel->datatable($queryData);

        $data = [];
        foreach ($results as $index => $row) {

            $photo = (!empty($row->PHOTO_PATH) && file_exists(FCPATH . $row->PHOTO_PATH))
                    ? $row->PHOTO_PATH : "assets/images/faces/user.png";

            $presence = ($row->PRESENCE_ID == 1) ? "Présent" :
                        (($row->PRESENCE_ID == 2) ? "Absent" : "Justifié");

            $statut = ($row->STATUT_COTISE == 1)
                ? '<span class="badge bg-success">Validé</span>'
                : '<span class="badge bg-warning">En attente</span>';

            $actions = '
                <div class="text-nowrap">
                    <a class="btn btn-sm btn-info" onclick="edit_cotisation('.$row->ID_COTISATION.')">
                        <i class="mdi mdi-pencil"></i>
                    </a>
                    <a class="btn btn-sm btn-danger" onclick="delete_cotisation('.$row->ID_COTISATION.')">
                        <i class="mdi mdi-delete"></i>
                    </a>
                </div>';

            $data[] = [
                $index + 1,
                '<div style="display:flex; align-items:center; gap:8px;">
                        <img src="' . $photo . '" alt="photo" style="width:50px;height:50px;border-radius:50%;object-fit:cover;"/>
                        <span><strong>' . $row->NOM_MEMBRES. '&nbsp;' . $row->PRENOM_MEMBRES. '</strong></span>
                </div>',
                number_format($row->MONTANT_COTISE, 0, ',', ' ').' BIF',
                number_format($row->ASSISATANCE, 0, ',', ' ').' BIF',
                $row->DATE_COTISE,
                number_format($row->CUMURE_COTISATION, 0, ',', ' ').' BIF',
                number_format($row->CUMURE_ASSISTANCE, 0, ',', ' ').' BIF',
                $presence,
                $row->USERS_PRENOM,
                $row->DATE_ACTION,
                $statut,
                $actions
            ];
        }

        return $this->response->setJSON([
            'draw'            => $draw,
            'recordsTotal'    => $this->globalModel->allData($baseQuery),
            'recordsFiltered' => $this->globalModel->filtrer($queryFilter),
            'data'            => $data
        ]);
    }

    public function getCountDataCards()
    {
        $date1 = $this->request->getPost('date1');
        $date2 = $this->request->getPost('date2');
        $coop_id = $this->session->get('coop_id');
        $filterDate = $this->request->getPost('filterDate');

        $whereDate = $condDateA = $condDateR = '';
   
        if (!empty($filterDate))
        {
            $whereDate .= ' AND DATE_FORMAT(c.DATE_COTISE, "%Y-%m-%d") = "' . $filterDate . '"';
            $condDateA .= ' AND DATE_FORMAT(a.DATE_ACTION, "%Y-%m-%d") = "' . $filterDate . '"';
            $condDateR .= ' AND DATE_FORMAT(r.DATE_ACTION, "%Y-%m-%d") = "' . $filterDate . '"';
        }

        // Cotisations
        $cotisation = $this->globalModel->getRequeteOne("
            SELECT 
                IFNULL(SUM(c.MONTANT_COTISE),0) AS total_cotisation,
                IFNULL(SUM(c.ASSISATANCE),0) AS total_assistance
            FROM cotisations c
            JOIN membres m ON m.ID_MEMBRES = c.MEMBRE_ID
            WHERE m.COOPERATIVE_ID = '".$coop_id."'
            ".$whereDate."
        ");
    
        // Amendes
        $amende = $this->globalModel->getRequeteOne("
            SELECT IFNULL(SUM(a.MONTANT_PAYER),0) AS total_amende
            FROM amande a
            LEFT JOIN cotisations c ON c.ID_COTISATION = a.COTISATION_ID
            LEFT JOIN presence_reunion p ON p.ID_REUNION = a.PRESENCE_ID
            LEFT JOIN interets i ON i.ID_INTERET = a.INTERET_ID
            LEFT JOIN credits cr ON cr.ID_CREDIT = i.CREDIT_ID
            LEFT JOIN membres m ON m.ID_MEMBRES = 
                COALESCE(c.MEMBRE_ID, p.MEMBRE_ID, cr.MEMBRE_ID)
            WHERE m.COOPERATIVE_ID = '".$coop_id."'
            ".$condDateA."
        ");
    
        // Remboursements
        $rembourse = $this->globalModel->getRequeteOne("
            SELECT IFNULL(SUM(r.MONTANT_REMBOURSSE),0) AS total_rembourse
            FROM remboursements r
            JOIN credits c ON c.ID_CREDIT = r.CREDIT_ID
            JOIN membres m ON m.ID_MEMBRES = c.MEMBRE_ID
            WHERE m.COOPERATIVE_ID = '".$coop_id."'
            ".$condDateR."
        ");
    
        return $this->response->setJSON([
            'cotisation' => (float) $cotisation['total_cotisation'],
            'assistance' => (float) $cotisation['total_assistance'],
            'amende'     => (float) $amende['total_amende'],
            'rembourse'  => (float) $rembourse['total_rembourse']
        ]);
    }
    
    public function genererAmendesCotisations()
    {
        $today   = date('Y-m-d');
        $user_id = $this->session->get('user_id');

        // Récupérer les cotisations où le membre est absent
        $cotisations = $this->globalModel->getRequete("
            SELECT ID_COTISATION, MEMBRE_ID, MONTANT_COTISE, ASSISATANCE, PRESENCE_ID
            FROM cotisations
            WHERE ASSISATANCE = 0
            AND PRESENCE_ID = 2
            AND STATUT_COTISE = 1
        ");

        foreach ($cotisations as $cotisation) {
            // Vérifier si une amende existe déjà pour cette cotisation
            $amendeExist = $this->globalModel->getRequeteOne("
                SELECT ID_AMANDE 
                FROM amande 
                WHERE COTISATION_ID = {$cotisation['ID_COTISATION']} 
                AND STATUT_AMANDE = 1
            ");

            $membrePunie = $this->globalModel->getRequeteOne("
                SELECT ID_MEMBRES,STATUT_MEMBRES, COOPERATIVE_ID
                FROM membres 
                WHERE ID_MEMBRES = {$cotisation['MEMBRE_ID']} 
                AND STATUT_MEMBRES = 1
            ");

            // print_r($membrePunie['COOPERATIVE_ID']); exit;
            $amendeAPaye = $this->globalModel->getRequeteOne("SELECT ID_COOPERATIVE,INTERET, AMANDE_INT, 
                AMANDE_COTISATION, AMANDE_ABS_REUNION, AMANDE_RETAR_REUNION, REPRESENTANT_COOP, STATUT_COOPER 
                FROM cooperatives 
                WHERE STATUT_COOPER=1 AND ID_COOPERATIVE= {$membrePunie['COOPERATIVE_ID']}");

            if (!$amendeExist) {
                // Exemple : pénalité fixe ou calculée (ici 10% du montant cotisé attendu)
                $penalite = $amendeAPaye['AMANDE_COTISATION'];

                $dataAmande = [
                    'INTERET_ID'      => null,
                    'COTISATION_ID'   => $cotisation['ID_COTISATION'],
                    'PRESENCE_ID'     => null,
                    'MONTANT_A_PAYER' => $penalite,
                    'MONTANT_PAYER'   => 0,
                    'MONTANT_RESTANT' => $penalite,
                    'TYPE_AMANDE'     => 4, // par exemple type 4 = amende cotisation
                    'IS_PAID'         => 0,
                    'DATE_ACTION'     => date('Y-m-d H:i:s'),
                    'STATUT_AMANDE'   => 1
                ];

                $this->globalModel->create('amande', $dataAmande);
            }
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Amendes générées automatiquement pour les absences aux cotisations.'
        ]);
    }
        
}
?>