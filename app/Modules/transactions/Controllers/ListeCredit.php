<?php

namespace App\Modules\transactions\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;

ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class ListeCredit extends BaseController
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
        
        return view('App\Modules\transactions\Views\ListeCredit_view');
    }

    public function liste()
    {
        $draw   = $this->request->getPost('draw');
        $start  = $this->request->getPost('start');
        $length = $this->request->getPost('length');
        $search = $this->request->getPost('search')['value'] ?? '';

        $coop_id = $this->session->get('coop_id');
        
        $baseQuery = "SELECT 
                c.ID_CREDIT,
                c.MONTANT_CREDITE,
                c.INTERET_CREDIT,
                c.DATE_CREDITE,
                c.DATE_ACTION,
                c.IS_REMBOURSSE,
                m.NOM_MEMBRES,
                m.PRENOM_MEMBRES,
                c.FAITPAR,
                u.NOM_MEMBRES as USER_NOM,
                u.PRENOM_MEMBRES as USER_PRENOM
            FROM credits c
            JOIN membres m ON m.ID_MEMBRES = c.MEMBRE_ID
            JOIN membres u ON u.ID_MEMBRES = c.FAITPAR
            WHERE m.COOPERATIVE_ID =".$coop_id;

        $where = '';
        if (!empty($search)) {
            $escaped = $this->globalModel->db->escapeLikeString($search);
            $where .= " AND (
                m.NOM_MEMBRES LIKE '%$escaped%' OR
                m.PRENOM_MEMBRES LIKE '%$escaped%'
            )";
        }

        $orderBy = " ORDER BY c.DATE_CREDITE DESC";
        $limit   = " LIMIT $start, $length";

        $queryData   = $baseQuery . $where . $orderBy . $limit;
        $queryFilter = $baseQuery . $where;

        $results = $this->globalModel->datatable($queryData);

        $data = [];
        foreach ($results as $index => $row) {

            $statut = $row->IS_REMBOURSSE == 1
                ? '<span class="badge bg-success">Remboursé</span>'
                : '<span class="badge bg-warning">En cours</span>';

            $actions = '
                <div class="text-nowrap">
                    <a class="btn btn-sm btn-info"
                    href="'.base_url('remboursseCrdit/'.$row->ID_CREDIT).'"
                    title="Remboursement">
                        <i class="mdi mdi-eye"></i>
                    </a>
                </div>';


            $data[] = [
                $index + 1,
                '<strong>'.$row->NOM_MEMBRES.' '.$row->PRENOM_MEMBRES.'</strong>',
                number_format($row->MONTANT_CREDITE, 0, ',', ' ') . ' BIF',
                number_format($row->INTERET_CREDIT, 0, ',', ' ') . ' BIF',
                date('d/m/Y', strtotime($row->DATE_CREDITE)),
                date('d/m/Y', strtotime($row->DATE_ACTION)),
                $statut,
                '<strong>'.$row->USER_NOM.' '.$row->USER_PRENOM.'</strong>',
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

}
?>