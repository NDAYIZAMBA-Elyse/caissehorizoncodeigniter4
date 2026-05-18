<?php

namespace App\Modules\transactions\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;
ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class Interets extends BaseController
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
        
        return view('App\Modules\transactions\Views\Interets_view');
    }

    public function liste()
    {
        $draw   = $this->request->getPost('draw');
        $start  = $this->request->getPost('start');
        $length = $this->request->getPost('length');
        $search = $this->request->getPost('search')['value'] ?? '';

        $coop_id = $this->session->get('coop_id');
        
        $baseQuery = "SELECT ID_INTERET, CREDIT_ID, SUM(INTERET_A_PAYER) AS INTERET_A_PAYER, 
        SUM(INTERET_PAYER) AS INTERET_PAYER, SUM(RESTE_A_PAYER) AS RESTE_A_PAYER, DATE_PAIEMENT, i.DATE_ACTION, IS_PAID, 
        i.FAIT_PAR, STATUT,m.NOM_MEMBRES,m.PRENOM_MEMBRES,u.NOM_MEMBRES AS NOM_USERS,u.PRENOM_MEMBRES AS PRENOM_USERS,c.IS_REMBOURSSE
        FROM interets i 
        JOIN credits c ON c.ID_CREDIT=i.CREDIT_ID
        JOIN membres m ON m.ID_MEMBRES=c.MEMBRE_ID
        JOIN membres u ON u.ID_MEMBRES=i.FAIT_PAR
        WHERE c.IS_REMBOURSSE='0' AND m.COOPERATIVE_ID = '".$coop_id."'  GROUP BY i.CREDIT_ID";


        $where = '';
        if (!empty($search)) {
            $escaped = $this->globalModel->db->escapeLikeString($search);
            $where .= " AND (
                m.NOM_MEMBRES LIKE '%$escaped%' OR
                m.PRENOM_MEMBRES LIKE '%$escaped%'
            )";
        }

        $orderBy = " ORDER BY DATE_PAIEMENT DESC";
        $limit   = " LIMIT $start, $length";

        $queryData   = $baseQuery . $where . $orderBy . $limit;
        $queryFilter = $baseQuery . $where;

        $results = $this->globalModel->datatable($queryData);

        $data = [];
        foreach ($results as $index => $row) {

            $statut = $row->RESTE_A_PAYER == 0
                ? '<span class="badge bg-success">Payé</span>'
                : '<span class="badge bg-warning">En cours</span>';
        
            $actions = '
                <div class="text-nowrap">
                    <a class="btn btn-sm btn-info"
                    href="'.base_url('interets/paieInteretsDetails/'.$row->CREDIT_ID).'"
                    title="Remboursement">
                        <i class="mdi mdi-eye"></i>
                    </a>
                </div>';
        
            $data[] = [
                $index + 1,
                '<strong>'.$row->NOM_MEMBRES.' '.$row->PRENOM_MEMBRES.'</strong>',
                number_format($row->INTERET_A_PAYER, 0, ',', ' ') . ' BIF',
                number_format($row->INTERET_PAYER, 0, ',', ' ') . ' BIF',
                number_format($row->RESTE_A_PAYER, 0, ',', ' ') . ' BIF',
                date('d/m/Y', strtotime($row->DATE_PAIEMENT)),
                $statut,
                '<strong>'.$row->NOM_USERS.' '.$row->PRENOM_USERS.'</strong>',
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

    public function detailInterets($id_credit)
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $id_credit = (int)$id_credit;

        // Liste des intérêts liés au crédit
        $data['interets'] = $this->globalModel->getRequete("
            SELECT i.ID_INTERET, i.INTERET_A_PAYER, i.INTERET_PAYER, i.RESTE_A_PAYER,
                i.DATE_PAIEMENT, i.DATE_ACTION, i.IS_PAID, i.FAIT_PAR,i.CREDIT_ID,
                m.NOM_MEMBRES, m.PRENOM_MEMBRES
            FROM interets i
            JOIN membres m ON m.ID_MEMBRES = i.FAIT_PAR
            WHERE i.CREDIT_ID = $id_credit
            AND i.STATUT = 1
            ORDER BY i.DATE_PAIEMENT ASC
        ");

        $data['credit_membre'] = $this->globalModel->getRequeteOne("SELECT m.NOM_MEMBRES, m.PRENOM_MEMBRES,c.ID_CREDIT
            FROM credits c
            JOIN membres m ON m.ID_MEMBRES = c.MEMBRE_ID
            WHERE c.ID_CREDIT = $id_credit
        ");

         // Total intérêts payés
         $total_a_interet_paye = $this->globalModel->getRequeteOne("SELECT IFNULL(SUM(INTERET_A_PAYER),0) AS total
            FROM interets
            WHERE CREDIT_ID = $id_credit
            AND IS_PAID = 1
        ");
        
        $data['total_a_interet_paye'] = (int)$total_a_interet_paye['total'];


        // Total intérêts payés
        $total_interet_paye = $this->globalModel->getRequeteOne("SELECT IFNULL(SUM(INTERET_PAYER),0) AS total
            FROM interets
            WHERE CREDIT_ID = $id_credit
            AND IS_PAID = 1
        ");

        $data['total_interet_paye'] = (int)$total_interet_paye['total'];

        // Total intérêts non payés
        $interet_no_paye = $this->globalModel->getRequeteOne("SELECT IFNULL(SUM(RESTE_A_PAYER),0) AS total,CREDIT_ID
            FROM interets
            WHERE CREDIT_ID = $id_credit
            AND IS_PAID = 0
        ");
        $data['interet_no_paye'] = (int)$interet_no_paye['total'];

        // Reste global (capital + intérêts restants)
        $data['reste_interet'] = $data['interet_no_paye'];

        $data['id_credit'] = $id_credit;

        return view('App\Modules\transactions\Views\Detail_interetPayer_view', $data);
    }
                
    /** * Générer automatiquement les amendes pour les intérêts impayés échus */ 
         
    public function genererAmendesAutomatiques()
    {
        $today   = date('Y-m-d');
        $user_id = $this->session->get('user_id');

        // Récupérer les intérêts impayés dont la date est dépassée
        $interets = $this->globalModel->getRequete("SELECT ID_INTERET, RESTE_A_PAYER, DATE_PAIEMENT,CREDIT_ID
            FROM interets
            WHERE IS_PAID = 0
            AND STATUT = 1
            AND DATE_PAIEMENT < '".$today."'");

        foreach ($interets as $interet) {
            $datePaiement = new \DateTime($interet['DATE_PAIEMENT']);
            $dateToday    = new \DateTime($today);

            // Nombre de jours de retard
            $joursRetard = $datePaiement->diff($dateToday)->days;

            // Calcul du nombre d'amendes théoriques (1 après 1 jour + toutes les 7 jours)
            $nbAmendes = 1 + floor(($joursRetard - 1) / 7);

            // Vérifier combien d'amendes existent déjà pour cet intérêt
            $amendesExistantes = $this->globalModel->getRequete("
                SELECT COUNT(*) as total
                FROM amande
                WHERE INTERET_ID = {$interet['ID_INTERET']}
                AND STATUT_AMANDE = 1
            ");

            $nbExistantes = (int)$amendesExistantes[0]['total'];

            $interetPunie = $this->globalModel->getRequeteOne("SELECT ID_CREDIT,m.ID_MEMBRES,m.STATUT_MEMBRES, c.MEMBRE_ID, MONTANT_CREDITE, 
                INTERET_CREDIT, DATE_CREDITE, DATE_ACTION, IS_REMBOURSSE, FAITPAR,m.COOPERATIVE_ID
                FROM credits c 
                JOIN membres m ON m.ID_MEMBRES=c.MEMBRE_ID
                WHERE c.ID_CREDIT = {$interet['CREDIT_ID']} AND m.STATUT_MEMBRES = 1
            ");

            $amendeAPaye = $this->globalModel->getRequeteOne("SELECT ID_COOPERATIVE,INTERET, AMANDE_INT, 
                AMANDE_COTISATION, AMANDE_ABS_REUNION, AMANDE_RETAR_REUNION, REPRESENTANT_COOP, STATUT_COOPER 
                FROM cooperatives 
                WHERE STATUT_COOPER=1 AND ID_COOPERATIVE= {$interetPunie['COOPERATIVE_ID']}");

            // print_r($amendeAPaye['AMANDE_INT']); exit;
            
            // Si le nombre théorique > nombre existant → créer les amendes manquantes
            while ($nbExistantes < $nbAmendes) {
                $penalite = $interet['RESTE_A_PAYER'] * $amendeAPaye['AMANDE_INT'];

                $dataAmande = [
                    'INTERET_ID'      => $interet['ID_INTERET'],
                    'COTISATION_ID'   => null,
                    'PRESENCE_ID'     => null,
                    'MONTANT_A_PAYER' => $penalite,
                    'MONTANT_PAYER'   => 0,
                    'MONTANT_RESTANT' => $penalite,
                    'TYPE_AMANDE'     => 3,
                    'IS_PAID'         => 0,
                    'DATE_ACTION'     => date('Y-m-d H:i:s'),
                    'STATUT_AMANDE'   => 1
                ];

                $this->globalModel->create('amande', $dataAmande);
                $nbExistantes++;
            }
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Amendes générées automatiquement avec succès (incluant les répétitions tous les 7 jours).'
        ]);
    }

    public function payerInteret($id_credit)
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Requête invalide'
            ]);
        }

        $id_credit   = (int)$id_credit;
        $montant     = (float)$this->request->getPost('montant');
        $date        = $this->request->getPost('date_paiement');
        $comment     = $this->request->getPost('commentaire');
        $user_id = $this->session->get('user_id');
        $dateToday   = date('Y-m-d H:i:s');

        /* ========== VALIDATION ========== */
        $validation = \Config\Services::validation();
        $validation->setRules([
            'montant'       => 'required|numeric|greater_than[0]',
            'date_paiement' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $validation->getErrors()
            ]);
        }

        /* ========== RÉCUPÉRER TOUS LES INTÉRÊTS NON PAYÉS ========== */
        $interets = $this->globalModel->getRequete("
            SELECT ID_INTERET, INTERET_PAYER, RESTE_A_PAYER
            FROM interets
            WHERE CREDIT_ID = $id_credit
            AND IS_PAID = 0
            AND STATUT = 1
            ORDER BY ID_INTERET ASC
        ");

        if (empty($interets)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Aucun intérêt à payer pour ce crédit'
            ]);
        }

        // Vérifier le total restant
        $totalReste = array_sum(array_column($interets, 'RESTE_A_PAYER'));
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
            foreach ($interets as $interet) {
                if ($resteMontant <= 0) break;

                $aPayer = (float)$interet['RESTE_A_PAYER'];

                if ($resteMontant >= $aPayer) {
                    $paye    = $aPayer;
                    $reste   = 0;
                    $is_paid = 1;
                } else {
                    $paye    = $resteMontant;
                    $reste   = $aPayer - $resteMontant;
                    $is_paid = 0;
                }

                // ✅ UPDATE INTÉRÊT
                $updateInteret = [
                                'INTERET_PAYER' => $interet['INTERET_PAYER'] + $paye,
                                'RESTE_A_PAYER' => $reste,
                                'IS_PAID'       => $is_paid
                ];
                $this->globalModel->updateData('interets', ['ID_INTERET' => $interet['ID_INTERET']], $updateInteret);
                

                // ✅ HISTORIQUE
                $this->globalModel->create('paiement_interets_histo', [
                    'ID_INTERET'    => $interet['ID_INTERET'],
                    'INTERET_PAYER' => $paye,
                    'RESTE_A_PAYER' => $reste,
                    'DATE_PAIEMENT' => $dateToday,
                    'COMMENTAIRE'   => $comment,
                    'USER_ID'       => $user_id
                ]);

                $resteMontant -= $paye;
            }

            if ($db->transStatus() === false) {
                throw new \Exception('Erreur SQL');
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Paiement des intérêts effectué avec succès'
            ]);

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Erreur lors du paiement des intérêts'
            ]);
        }
    }

}
?>