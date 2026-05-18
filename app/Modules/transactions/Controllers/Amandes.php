<?php

namespace App\Modules\transactions\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;
ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class Amandes extends BaseController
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
        $coop_id = $this->session->get('coop_id');

        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }
        
        return view('App\Modules\transactions\Views\Amandes_view');
    }

    public function liste()
    {
        $draw   = $this->request->getPost('draw');
        $start  = $this->request->getPost('start');
        $length = $this->request->getPost('length');
        $search = $this->request->getPost('search')['value'] ?? '';

        $coop_id = $this->session->get('coop_id');
        $date1 = $this->request->getPost('date1');
        $date2 = $this->request->getPost('date2');
        $statut = $this->request->getPost('statut')?: 1;
        
        // print_r($statut);die();

        $cond ='';

        if (!empty($date1) && empty($date2)) {
            $cond .= ' AND DATE_FORMAT(a.DATE_ACTION, "%Y-%m-%d") = \'' . $date1 . '\'';
                    }
        elseif (!empty($date1) && !empty($date2)) {
            $cond .= ' AND DATE_FORMAT(a.DATE_ACTION, "%Y-%m-%d") >= \'' . $date1 . '\' AND DATE_FORMAT(a.DATE_ACTION, "%Y-%m-%d") <= \'' . $date2 . '\'';
        }

        $baseQuery = "SELECT a.ID_AMANDE,SUM(a.MONTANT_A_PAYER) AS MONTANT_A_PAYER,SUM(a.MONTANT_PAYER) AS MONTANT_PAYER,SUM(a.MONTANT_RESTANT) AS MONTANT_RESTANT,
                a.TYPE_AMANDE,a.IS_PAID,a.DATE_ACTION,m.ID_MEMBRES,m.NOM_MEMBRES,m.PRENOM_MEMBRES,c.DATE_CREDITE,co.DATE_COTISE,pr.DATE_REUNION
            FROM amande a
            LEFT JOIN interets i ON i.ID_INTERET = a.INTERET_ID
            LEFT JOIN credits c ON c.ID_CREDIT = i.CREDIT_ID
            LEFT JOIN cotisations co ON co.ID_COTISATION = a.COTISATION_ID
            LEFT JOIN presence_reunion pr ON pr.ID_REUNION = a.PRESENCE_ID
            LEFT JOIN membres m 
                ON m.ID_MEMBRES = c.MEMBRE_ID 
                OR m.ID_MEMBRES = co.MEMBRE_ID 
                OR m.ID_MEMBRES = pr.MEMBRE_ID
            WHERE a.TYPE_AMANDE = " . intval($statut) . " AND a.STATUT_AMANDE = 1 AND m.COOPERATIVE_ID = '".$coop_id."'". $cond ."
            GROUP BY m.ID_MEMBRES";

        $where = '';
        if (!empty($search)) {
            $escaped = $this->globalModel->db->escapeLikeString($search);
            $where .= " AND (
                m.NOM_MEMBRES LIKE '%$escaped%' OR
                m.PRENOM_MEMBRES LIKE '%$escaped%'
            )";
        }

        $orderBy = " ORDER BY m.NOM_MEMBRES ASC";
        $limit   = " LIMIT $start, $length";

        $queryData   = $baseQuery . $where . $orderBy . $limit;
        $queryFilter = $baseQuery . $where;

        $results = $this->globalModel->datatable($queryData);

        $data = [];
        foreach ($results as $index => $row) {
            $statut = $row->MONTANT_RESTANT == 0
                ? '<span class="badge bg-success">Payé</span>'
                : '<span class="badge bg-danger">Non payé</span>';

            $actions = '
                <div class="text-nowrap">
                    <a class="btn btn-sm btn-info" href="'.base_url('amandes/detailAmandes/'.$row->ID_MEMBRES).'" title="Détails amende">
                    <i class="mdi mdi-eye"></i>
                    </a>
                </div>';

                $data[] = [
                    $index + 1,
                    '<strong>'.$row->NOM_MEMBRES.' '.$row->PRENOM_MEMBRES.'</strong>',
                    number_format($row->MONTANT_A_PAYER, 0, ',', ' ') . ' BIF',
                    number_format($row->MONTANT_PAYER, 0, ',', ' ') . ' BIF',
                    number_format($row->MONTANT_RESTANT, 0, ',', ' ') . ' BIF',
                    $row->DATE_CREDITE ?? $row->DATE_COTISE ?? $row->DATE_REUNION ?? '-',
                    date('d/m/Y H:i', strtotime($row->DATE_ACTION)),
                    $statut,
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

    public function detailAmandes($id_membre)
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $id_membre = (int)$id_membre;
        $coop_id   = $this->session->get('coop_id');

        // Récupérer les amendes du membre
        $data['amandes'] = $this->globalModel->getRequete("
            SELECT a.ID_AMANDE,
                a.MONTANT_A_PAYER,
                a.MONTANT_PAYER,
                a.MONTANT_RESTANT,
                a.TYPE_AMANDE,
                a.IS_PAID,
                a.DATE_ACTION,
                m.ID_MEMBRES,
                m.NOM_MEMBRES,
                m.PRENOM_MEMBRES
            FROM amande a
            LEFT JOIN interets i ON i.ID_INTERET = a.INTERET_ID
            LEFT JOIN credits c ON c.ID_CREDIT = i.CREDIT_ID
            LEFT JOIN cotisations co ON co.ID_COTISATION = a.COTISATION_ID
            LEFT JOIN presence_reunion pr ON pr.ID_REUNION = a.PRESENCE_ID
            LEFT JOIN membres m ON (
                m.ID_MEMBRES = c.MEMBRE_ID
                OR m.ID_MEMBRES = co.MEMBRE_ID
                OR m.ID_MEMBRES = pr.MEMBRE_ID
            )
            WHERE a.STATUT_AMANDE = 1
            AND m.COOPERATIVE_ID = '".$coop_id."'
            AND m.ID_MEMBRES = $id_membre
            ORDER BY a.DATE_ACTION DESC
        ");

        // Totaux
        $data['total_a_payer'] = array_sum(array_column($data['amandes'], 'MONTANT_A_PAYER')); 
        $data['total_paye']    = array_sum(array_column($data['amandes'], 'MONTANT_PAYER'));
        $data['reste_global']  = array_sum(array_column($data['amandes'], 'MONTANT_RESTANT'));
        $data['id_membre']     = $id_membre;

        // ✅ Corrigé : prendre la première ligne du tableau 
        if (!empty($data['amandes'])) { 
                $data['NOM_MEMBRES'] = $data['amandes'][0]['NOM_MEMBRES'].' '.$data['amandes'][0]['PRENOM_MEMBRES']; 
        } else { 
            $data['NOM_MEMBRES'] = ''; 
        }
        
        return view('App\Modules\transactions\Views\Amande_details_view', $data);
    }   

    public function payerAmandes($id_membre)
    {
        if (!$this->session->get('isLoggedIn')) {
            return $this->response->setJSON(['status'=>'error','message'=>'Non autorisé']);
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['status'=>'error','message'=>'Requête invalide']);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'montant'       => 'required|numeric|greater_than[0]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $validation->getErrors()
            ]);
        }

        $montant = (float)$this->request->getPost('montant');
        $date    = $this->request->getPost('date_paiement');
        $comment = $this->request->getPost('commentaire');
        $user_id   = $this->session->get('user_id');

        // 👉 récupérer toutes les amandes non payées du membre (ordre ancien → récent)
        $amandes = $this->globalModel->getRequete("SELECT a.* 
            FROM amande a
            LEFT JOIN interets i ON i.ID_INTERET = a.INTERET_ID
            LEFT JOIN credits c ON c.ID_CREDIT = i.CREDIT_ID
            LEFT JOIN cotisations co ON co.ID_COTISATION = a.COTISATION_ID
            LEFT JOIN presence_reunion pr ON pr.ID_REUNION = a.PRESENCE_ID
            LEFT JOIN membres m ON (
                m.ID_MEMBRES = c.MEMBRE_ID
                OR m.ID_MEMBRES = co.MEMBRE_ID
                OR m.ID_MEMBRES = pr.MEMBRE_ID
            )
            WHERE a.IS_PAID = 0 
            AND a.STATUT_AMANDE = 1
            AND m.ID_MEMBRES = $id_membre
            ORDER BY a.ID_AMANDE ASC
        ");


        if (!$amandes) {
            return $this->response->setJSON([
                'status'=>'error',
                'message'=>'Aucune amande à payer'
            ]);
        }

        // Vérifier le total restant
        $totalReste = array_sum(array_column($amandes, 'MONTANT_RESTANT'));
        
        if ($montant > $totalReste) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => ['montant' => 'Le montant dépasse le reste à payer']
            ]);
        }

        $resteMontant = $montant;
        $db = \Config\Database::connect();
        $db->transBegin();

        try {

            foreach ($amandes as $a) {

                if ($resteMontant <= 0) break;

                $resteAmande = $a['MONTANT_A_PAYER'] - $a['MONTANT_PAYER'];

                if ($resteMontant >= $resteAmande) {
                    $paye = $resteAmande;
                    $reste = 0;
                    $is_paid = 1;
                } else {
                    $paye = $resteMontant;
                    $reste = $resteAmande - $resteMontant;
                    $is_paid = 0;
                }

                $this->globalModel->updateData('amande',
                    ['ID_AMANDE'=>$a['ID_AMANDE']],
                    [
                        'MONTANT_PAYER'   => $a['MONTANT_PAYER'] + $paye,
                        'MONTANT_RESTANT' => $reste,
                        'IS_PAID'         => $is_paid,
                        'DATE_ACTION'    => date('Y-m-d H:i:s')
                    ]
                );

                $resteMontant -= $paye;
            }

            if ($db->transStatus() === false) {
                throw new \Exception("Erreur SQL");
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status'=>'success',
                'message'=>'Paiement des amandes effectué avec succès'
            ]);

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error',$e->getMessage());

            return $this->response->setJSON([
                'status'=>'error',
                'message'=>'Erreur lors du paiement'
            ]);
        }
    }

   public function getSumAmandes()
{
    $coop_id = $this->session->get('coop_id');
    $date1 = $this->request->getPost('date1'); // Récupérer la date du filtre
    $date2 = $this->request->getPost('date2'); // Récupérer la date du filtre
// print_r($date1);die();
    $cond ='';

        if (!empty($date1) && empty($date2)) {
            $cond .= ' AND DATE_FORMAT(a.DATE_ACTION, "%Y-%m-%d") = \'' . $date1 . '\'';
                    }
        elseif (!empty($date1) && !empty($date2)) {
            $cond .= ' AND DATE_FORMAT(a.DATE_ACTION, "%Y-%m-%d") >= \'' . $date1 . '\' AND DATE_FORMAT(a.DATE_ACTION, "%Y-%m-%d") <= \'' . $date2 . '\'';
        }

    // Amendes par type
    $amendes = $this->globalModel->getRequeteOne("
        SELECT 
            IFNULL(SUM(CASE WHEN a.TYPE_AMANDE = 4 THEN a.MONTANT_A_PAYER END),0) AS amende_cotisation,
            IFNULL(SUM(CASE WHEN a.TYPE_AMANDE = 3 THEN a.MONTANT_A_PAYER END),0) AS amende_interet,
            IFNULL(SUM(CASE WHEN a.TYPE_AMANDE = 2 THEN a.MONTANT_A_PAYER END),0) AS amende_presence
        FROM amande a
        LEFT JOIN cotisations c ON c.ID_COTISATION = a.COTISATION_ID
        LEFT JOIN presence_reunion p ON p.ID_REUNION = a.PRESENCE_ID
        LEFT JOIN interets i ON i.ID_INTERET = a.INTERET_ID
        LEFT JOIN credits cr ON cr.ID_CREDIT = i.CREDIT_ID
        LEFT JOIN membres m ON m.ID_MEMBRES = COALESCE(c.MEMBRE_ID, p.MEMBRE_ID, cr.MEMBRE_ID)
        WHERE m.COOPERATIVE_ID = '".$coop_id."'
        ".$cond."
    ");
// print_r($amendes);die();
    return $this->response->setJSON([
        'amende_cotisation' => (float) $amendes['amende_cotisation'],
        'amende_interet'    => (float) $amendes['amende_interet'],
        'amende_presence'   => (float) $amendes['amende_presence'],
        'total_amende'      => (float) ($amendes['amende_cotisation'] + $amendes['amende_interet'] + $amendes['amende_presence'])
    ]);
}

}
?>