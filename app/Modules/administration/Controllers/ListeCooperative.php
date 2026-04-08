<?php

namespace App\Modules\administration\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;
ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class ListeCooperative extends BaseController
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

        $coop_id = $this->session->get('coop_id');
        
        return view('App\Modules\administration\Views\ListeCooperative_view');
    }

public function liste()
{
    $draw   = $this->request->getPost('draw');
    $start  = $this->request->getPost('start');
    $length = $this->request->getPost('length');
    $search = $this->request->getPost('search')['value'] ?? '';

    $baseQuery = "SELECT c.ID_COOPERATIVE, c.NOM_COOPER, c.NIF_COOPER, c.RC_COOPER, 
                         c.TELEPHONE_COOPER, c.EMAIL_COOPER, c.ADRESSE_COOPER, 
                         c.LOGO_CAMPANY, c.INTERET, c.AMANDE_INT, c.AMANDE_COTISATION, 
                         c.AMANDE_ABS_REUNION, c.AMANDE_RETAR_REUNION, c.REPRESENTANT_COOP, 
                         c.DATE_ACTION, c.STATUT_COOPER,
                         r.NOM_MEMBRES AS NOM_REPRESENTANT, r.PRENOM_MEMBRES AS PRENOM_REPRESENTANT
                  FROM cooperatives c
                  JOIN membres r ON r.ID_MEMBRES = c.REPRESENTANT_COOP
                  WHERE c.STATUT_COOPER = 1 AND r.STATUT_MEMBRES = 1";

    $where = '';
    if (!empty($search)) {
        $escaped = $this->globalModel->db->escapeLikeString($search);
        $where .= " AND (
            c.NOM_COOPER LIKE '%$escaped%' OR
            r.NOM_MEMBRES LIKE '%$escaped%' OR
            r.PRENOM_MEMBRES LIKE '%$escaped%'
        )";
    }

    $orderBy = " ORDER BY c.NOM_COOPER ASC";
    $limit   = " LIMIT $start, $length";

    $queryData   = $baseQuery . $where . $orderBy . $limit;
    $queryFilter = $baseQuery . $where;

    $results = $this->globalModel->datatable($queryData);

    $data = [];
    foreach ($results as $index => $row) {
        $logo_coop = (!empty($row->LOGO_CAMPANY) && file_exists(FCPATH . $row->LOGO_CAMPANY))
                ? $row->LOGO_CAMPANY : "assets/images/societe.jpg";

        $actions = '
            <div class="text-nowrap">
                <a class="btn btn-sm btn-info" href="'.base_url('ListeCooperative/Detail_cooperative/'.$row->ID_COOPERATIVE).'" title="Détails coopérative">
                    <i class="mdi mdi-eye"></i>
                </a>
            </div>';

        $data[] = [
            $index + 1,
            '<div style="display:flex; align-items:center; gap:8px;">
                    <img src="' . $logo_coop . '" alt="photo" style="width:50px;height:50px;border-radius:50%;object-fit:cover;"/>
                    <span><strong>' . $row->NOM_COOPER. '</strong></span></div>',
            // '<strong>'.$row->NOM_COOPER.'</strong>',
            $row->NIF_COOPER,
            $row->RC_COOPER,
            $row->TELEPHONE_COOPER,
            $row->EMAIL_COOPER,
            $row->ADRESSE_COOPER,
            $row->NOM_REPRESENTANT.' '.$row->PRENOM_REPRESENTANT,
            date('d-m-Y H:i:s', strtotime($row->DATE_ACTION)),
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

    public function detailCooperative($coop_id)
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        // $coop_id = $this->session->get('coop_id');

        $coop = $this->globalModel->getRequeteOne(
        "SELECT * FROM cooperatives WHERE ID_COOPERATIVE = ?",
        [$coop_id]
        );

        $rep = $this->globalModel->getRequeteOne(
            "SELECT m.*,m.NOM_MEMBRES, m.PRENOM_MEMBRES, m.PHOTO_PATH, r.DESCRIPTION_ROLE
            FROM membres m 
            LEFT JOIN roles r ON r.ID_ROLES = m.ROLE_ID
            WHERE m.COOPERATIVE_ID = ? 
            AND m.STATUT_MEMBRES = 1 ",
            [$coop_id]
        );

        $data = [
            'coop' => (object) $coop,
            'rep'  => (object) $rep
        ];

        return view('App\Modules\administration\Views\Detail_cooperative_view', $data);

    }

}
?>