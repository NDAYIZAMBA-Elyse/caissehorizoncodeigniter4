<?php

namespace App\Modules\transactions\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;
ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class Credit_remboursse extends BaseController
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
            return redirect()->to(base_url('/'));
        }
        
        return view('App\Modules\transactions\Views\Credit_remboursse_view');
    }

    public function liste()
    {
        $draw   = $this->request->getPost('draw');
        $start  = $this->request->getPost('start');
        $length = $this->request->getPost('length');
        $search = $this->request->getPost('search')['value'] ?? '';

        $coop_id = $this->session->get('coop_id');
        
        $baseQuery = "SELECT 
                        r.ID_REMBOURSE,count(r.ID_REMBOURSE) AS nombre,
                        SUM(r.MONTANT_REMBOURSSE) AS MONTANT_REMBOURSSE,
                        r.MONTANT_RESTANT,
                        r.DATE_ACTION AS DATE_REMBOURSE,
                        r.STATUT_REMBOURSSE,
                         r.CREDIT_ID AS CREDIT,

                        c.MONTANT_CREDITE,
                        c.INTERET_CREDIT,
                        c.DATE_CREDITE,
                        c.IS_REMBOURSSE,

                        m.NOM_MEMBRES,
                        m.PRENOM_MEMBRES,

                        u.NOM_MEMBRES as NOM_USER,
                        u.PRENOM_MEMBRES as PRENOM_USER
                    FROM remboursements r
                    JOIN credits c ON c.ID_CREDIT = r.CREDIT_ID
                    JOIN membres m ON m.ID_MEMBRES = c.MEMBRE_ID
                    JOIN membres u ON u.ID_MEMBRES = r.FAIT_PAR
                    WHERE r.STATUT_REMBOURSSE = 1
                    AND m.COOPERATIVE_ID = '".$coop_id."' GROUP BY r.CREDIT_ID";


        $where = '';
        if (!empty($search)) {
            $escaped = $this->globalModel->db->escapeLikeString($search);
            $where .= " AND (
                m.NOM_MEMBRES LIKE '%$escaped%' OR
                m.PRENOM_MEMBRES LIKE '%$escaped%'
            )";
        }

        $orderBy = " ORDER BY DATE_REMBOURSE DESC";
        $limit   = " LIMIT $start, $length";

        $queryData   = $baseQuery . $where . $orderBy . $limit;
        $queryFilter = $baseQuery . $where;

        $results = $this->globalModel->datatable($queryData);

        $data = [];
        foreach ($results as $index => $row) {

            $statut = $row->IS_REMBOURSSE == 1
                ? '<span class="badge bg-success">Rembourssé</span>'
                : '<span class="badge bg-warning">En cours</span>';
        
            $actions = '
                <div class="text-nowrap">

                    <a class="btn btn-sm btn-info" title="Détails" onclick="voirDetails(' . $row->CREDIT. ')">
                        <i class="mdi mdi-eye"></i>
                    </a>
                </div>
            ';
        
            $data[] = [
                $index + 1,
                '<strong>'.$row->NOM_MEMBRES.' '.$row->PRENOM_MEMBRES.'</strong>',
                number_format($row->MONTANT_REMBOURSSE, 0, ',', ' ') . ' BIF',
                number_format($row->MONTANT_CREDITE, 0, ',', ' ') . ' BIF',
                date('d/m/Y', strtotime($row->DATE_CREDITE)),
                date('d/m/Y', strtotime($row->DATE_REMBOURSE)),
                '<span class="badge bg-info text-secondary">'.$row->nombre.'</span>',
                $statut,
                '<strong>'.$row->NOM_USER.' '.$row->PRENOM_USER.'</strong>',
                $actions
            ];
        }
        
        return $this->response->setJSON([
            'draw' => intval($draw),
            'recordsTotal' => $this->globalModel->allData($baseQuery),
            'recordsFiltered' => $this->globalModel->filtrer($queryFilter),
            'data' => $data
        ]);
    }

    public function getDetailRemboursse($id_credit)
    {
        if (!$this->session->get('isLoggedIn')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Non connecté'
            ]);
        }

        $id_credit = (int)$id_credit;

        // Récupérer le crédit
        $credit = $this->globalModel->getRequeteOne("
            SELECT c.ID_CREDIT, c.MONTANT_CREDITE, c.INTERET_CREDIT, c.DATE_CREDITE, c.IS_REMBOURSSE,
                m.NOM_MEMBRES, m.PRENOM_MEMBRES
            FROM credits c
            JOIN membres m ON m.ID_MEMBRES = c.MEMBRE_ID
            WHERE c.ID_CREDIT = $id_credit
        ");

        if (!$credit) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Crédit introuvable'
            ]);
        }

        // Récupérer les remboursements
        $remboursements = $this->globalModel->getRequete("SELECT r.ID_REMBOURSE, r.CREDIT_ID, r.MONTANT_REMBOURSSE, r.MONTANT_RESTANT,
                r.DATE_ACTION, r.COMMENTAIRE_CREDIT, r.FAIT_PAR, r.STATUT_REMBOURSSE,
                u.NOM_MEMBRES AS NOM_USER, u.PRENOM_MEMBRES AS PRENOM_USER
            FROM remboursements r
            JOIN membres u ON u.ID_MEMBRES = r.FAIT_PAR
            WHERE r.CREDIT_ID = $id_credit
            ORDER BY r.DATE_ACTION ASC
        ");

        // Somme des remboursements déjà effectués
        $sumRembourse = $this->globalModel->getRequeteOne("SELECT SUM(r.MONTANT_REMBOURSSE) AS total_rembourse
            FROM remboursements r
            WHERE r.CREDIT_ID = $id_credit
        ");

        $TotalRemboursse = 0;

        if ($credit['IS_REMBOURSSE'] == 1) {
            // Crédit totalement remboursé → somme des remboursements
            $TotalRemboursse = (float)$sumRembourse['total_rembourse'];
        } else {
            // Crédit en cours → somme des remboursements + montant crédité
            $TotalRemboursse = (float)$sumRembourse['total_rembourse'] + (float)$credit['MONTANT_CREDITE'];
        }

        // Calcul des intérêts (exemple : 5%)
        $interets = $TotalRemboursse * 0.05;

        return $this->response->setJSON([
            'status'         => 'success',
            'interets'       => $interets,
            'credit'       => $credit,
            'TotalRemboursse'=> $TotalRemboursse,
            'remboursements' => $remboursements
        ]);
    }

}
?>