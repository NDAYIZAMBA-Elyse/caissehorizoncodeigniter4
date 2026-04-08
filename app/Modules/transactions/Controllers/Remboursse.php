<?php

namespace App\Modules\transactions\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;

ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class Remboursse extends BaseController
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

    public function index($id_credit)
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $id_credit = (int)$id_credit;

        /* =====================================================
        1. INFOS CRÉDIT + MEMBRE
        ===================================================== */
        $data['credit'] = $this->globalModel->getRequeteOne("SELECT c.ID_CREDIT, c.MONTANT_CREDITE,c.INTERET_CREDIT,c.DATE_CREDITE, 
        c.IS_REMBOURSSE, m.ID_MEMBRES, m.NOM_MEMBRES, m.PRENOM_MEMBRES,m.TELEPHONE,coop.NOM_COOPER
        FROM credits c
        JOIN membres m ON m.ID_MEMBRES = c.MEMBRE_ID
        JOIN cooperatives coop ON coop.ID_COOPERATIVE=m.COOPERATIVE_ID
            WHERE c.ID_CREDIT = $id_credit
        ");

        if (empty($data['credit'])) {
            return redirect()->back()->with('error', 'Crédit introuvable');
        }

        /* =====================================================
        2. HISTORIQUE REMBOURSEMENT CAPITAL
        ===================================================== */
        $data['remboursements'] = $this->globalModel->getRequete("SELECT m.NOM_MEMBRES, m.PRENOM_MEMBRES,
                ID_REMBOURSE,MONTANT_REMBOURSSE,r.MONTANT_RESTANT,r.DATE_ACTION,r.FAIT_PAR,STATUT_REMBOURSSE
            FROM remboursements r
            JOIN membres m ON m.ID_MEMBRES = r.FAIT_PAR
            WHERE CREDIT_ID = $id_credit
            ORDER BY DATE_ACTION DESC");

        /* Total remboursé */
        $total_rembourse = $this->globalModel->getRequeteOne("SELECT IFNULL(SUM(MONTANT_REMBOURSSE),0) AS total
            FROM remboursements
            WHERE CREDIT_ID = $id_credit
            AND STATUT_REMBOURSSE = 1");

        $data['total_rembourse'] = (int)$total_rembourse['total'];
        $data['reste_capital'] = (int) $data['credit']['MONTANT_CREDITE'];

        /* =====================================================
        3. HISTORIQUE PAIEMENT DES INTÉRÊTS
        ===================================================== */
        $data['interets'] = $this->globalModel->getRequete("SELECT ID_INTERET,INTERET_A_PAYER,INTERET_PAYER,RESTE_A_PAYER,DATE_PAIEMENT,
            DATE_ACTION,IS_PAID,i.FAIT_PAR,m.NOM_MEMBRES, m.PRENOM_MEMBRES
            FROM interets i
            JOIN membres m ON m.ID_MEMBRES = i.FAIT_PAR
            WHERE CREDIT_ID = $id_credit
            AND STATUT = 1
            ORDER BY DATE_PAIEMENT ASC");

        /* Total intérêts payés */
        $total_interet_paye = $this->globalModel->getRequeteOne("SELECT IFNULL(SUM(INTERET_PAYER),0) AS total
            FROM interets
            WHERE CREDIT_ID = $id_credit
            AND IS_PAID = 1
        ");

        $data['total_interet_paye'] = (int)$total_interet_paye['total'];
        $data['reste_interet'] = (int) $data['credit']['INTERET_CREDIT'];

          /* Total intérêts non payés */
        $interet_no_paye = $this->globalModel->getRequeteOne("SELECT IFNULL(SUM(INTERET_A_PAYER),0) AS total
            FROM interets
            WHERE CREDIT_ID = $id_credit
            AND IS_PAID = 0
        ");

        $data['interet_no_paye'] = (int)$interet_no_paye['total'];

        /* =====================================================
        4. STATUT GLOBAL
        ===================================================== */
        $data['credit_solde'] = (
            $data['reste_capital'] <= 0 &&
            $data['reste_interet'] <= 0
        );

        return view(
            'App\Modules\transactions\Views\Detail_remboursse_view',
            $data
        );
    }

    public function confirmRemboursse($id_credit)
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $id_credit = (int)$id_credit;
        $user_id   = $this->session->get('user_id');
        $coop_id = $this->session->get('coop_id');

        // Validation
        $rules = [
            'montant_rembourse' => [
                'label'  => 'Montant',
                'rules'  => 'required|numeric|greater_than[0]',
                'errors' => [
                        'required'     => 'Ce champ est obligatoire.',
                        'numeric'      => 'Montant invalide.',
                        'greater_than' => 'Le montant doit être supérieur à zéro.'
                ]
            ],
            'date_paiement' => [
                'label'  => 'Date',
                'rules'  => 'required',
                'errors' => [
                        'required' => 'Ce champ est obligatoire.'
                    ]
            ]
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $montant = (float)$this->request->getPost('montant_rembourse');
        $date    = $this->request->getPost('date_paiement');
        $comment = $this->request->getPost('commentaire');

        // Vérifier crédit
        $credit = $this->globalModel->getRequeteOne("
            SELECT ID_CREDIT, MONTANT_CREDITE, IS_REMBOURSSE, DATE_CREDITE
            FROM credits
            WHERE ID_CREDIT = $id_credit
        ");

        if (empty($credit)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Crédit introuvable.'
            ]);
        }

        if ((int)$credit['IS_REMBOURSSE'] === 1) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Ce crédit est déjà totalement soldé.'
            ]);
        }

        // Total intérêts non payés
        $interet_no_paye = $this->globalModel->getRequeteOne("
            SELECT IFNULL(SUM(INTERET_A_PAYER - INTERET_PAYER),0) AS total
            FROM interets
            WHERE CREDIT_ID = $id_credit
            AND IS_PAID = 0
        ");

        $resteCapital        = (float)$credit['MONTANT_CREDITE'];
        $resteCapitalInteret = $resteCapital + (float)$interet_no_paye['total'];
        $montantUtilise      = $montant;

        // ⚠️ Vérification avant toute action : si montant dépasse capital+intérêt → STOP
        if ($montantUtilise > $resteCapitalInteret) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => [
                    'montant_rembourse' => 'Le montant dépasse le solde restant (' . number_format($resteCapitalInteret, 0, ',', ' ') . ' BIF)'
                ]
            ]);
        }

        try {
            // 🔁 Boucler sur tous les intérêts impayés
            $interets = $this->globalModel->getRequete("
                SELECT * FROM interets
                WHERE CREDIT_ID = $id_credit
                AND IS_PAID = 0
                AND STATUT = 1
                AND INTERET_PAYER < INTERET_A_PAYER
                ORDER BY DATE_PAIEMENT ASC
            ");


            foreach ($interets as $interet) {
                if ($montantUtilise <= 0) break;

                $resteInteret = $interet['INTERET_A_PAYER'] - $interet['INTERET_PAYER'];

                if ($montantUtilise >= $resteInteret) {
                    // Solder l’intérêt
                    $paye  = $resteInteret; // montant payé pour cet intérêt
                    $reste = 0;

                    $updateInteret = [
                        'INTERET_PAYER' => $interet['INTERET_A_PAYER'],
                        'RESTE_A_PAYER' => 0,
                        'IS_PAID'       => 1,
                        'DATE_ACTION'   => date('Y-m-d H:i:s'),
                        'FAIT_PAR'      => $user_id
                    ];
                    $this->globalModel->updateData('interets', ['ID_INTERET' => $interet['ID_INTERET']], $updateInteret);

                    $montantUtilise -= $resteInteret;
                } else {
                    // Paiement partiel
                    $paye  = $montantUtilise; // montant payé partiel
                    $reste = $resteInteret - $montantUtilise;

                    $updateInteret = [
                        'INTERET_PAYER' => $interet['INTERET_PAYER'] + $montantUtilise,
                        'RESTE_A_PAYER' => $reste,
                        'DATE_ACTION'   => date('Y-m-d H:i:s'),
                        'FAIT_PAR'      => $user_id
                    ];
                    $this->globalModel->updateData('interets', ['ID_INTERET' => $interet['ID_INTERET']], $updateInteret);

                    $montantUtilise = 0;
                }

                // ✅ HISTORIQUE : créer une ligne pour ce paiement
                $this->globalModel->create('paiement_interets_histo', [
                    'ID_INTERET'    => $interet['ID_INTERET'],
                    'INTERET_PAYER' => $paye,
                    'RESTE_A_PAYER' => $reste,
                    'DATE_PAIEMENT' => date('Y-m-d H:i:s'),
                    'COMMENTAIRE'   => $comment,
                    'USER_ID'       => $user_id
                ]);
            }


            // Si reste du montant → rembourser le capital
            if ($montantUtilise > 0) {
                $resteCapital -= $montantUtilise;

                // INSERT remboursement
                $dataRembourse = [
                    'CREDIT_ID'          => $id_credit,
                    'MONTANT_REMBOURSSE' => $montantUtilise,
                    'MONTANT_RESTANT'    => $resteCapital,
                    'DATE_ACTION'        => $date . ' ' . date('H:i:s'),
                    'COMMENTAIRE_CREDIT' => $comment,
                    'FAIT_PAR'           => $user_id,
                    'STATUT_REMBOURSSE'  => 1
                ];
                $this->globalModel->create('remboursements', $dataRembourse);

                $interetAPaye = $this->globalModel->getRequeteOne("SELECT ID_COOPERATIVE,INTERET, AMANDE_INT, 
                    AMANDE_COTISATION, AMANDE_ABS_REUNION, AMANDE_RETAR_REUNION, REPRESENTANT_COOP, STATUT_COOPER 
                    FROM cooperatives 
                    WHERE STATUT_COOPER=1 AND ID_COOPERATIVE= '".$coop_id."'
                ");
        
                $interet = $interetAPaye['INTERET'];
         
                // print_r($interet); exit;
                // UPDATE crédit
                $updateData = [
                    'MONTANT_CREDITE' => $resteCapital,
                    'INTERET_CREDIT'  => $resteCapital * $interet,
                    'IS_REMBOURSSE'   => ($resteCapital > 0 ? 0 : 1),
                    'DATE_CREDITE'    => $date,
                    'DATE_ACTION'     => date('Y-m-d H:i:s'),
                    'FAITPAR'         => $user_id
                ];
                $this->globalModel->updateData('credits', ['ID_CREDIT' => $id_credit], $updateData);

                // Créer nouvel intérêt si reste capital
                if ($resteCapital > 0) {
                    $datePaiement = (new \DateTime($credit['DATE_CREDITE']))
                        ->modify('+1 month')
                        ->format('Y-m-d');

                    $createInteret = [
                        'CREDIT_ID'       => $id_credit,
                        'INTERET_A_PAYER' => $resteCapital * $interet,
                        'INTERET_PAYER'   => 0,
                        'RESTE_A_PAYER'   => $resteCapital * $interet,
                        'IS_PAID'         => 0,
                        'DATE_PAIEMENT'   => $datePaiement,
                        'DATE_ACTION'     => date('Y-m-d H:i:s'),
                        'FAIT_PAR'        => $user_id,
                        'STATUT'          => 1
                    ];
                    $this->globalModel->create('interets', $createInteret);
                }
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => ($resteCapital > 0)
                    ? 'Remboursement enregistré avec succès (intérêt payé en priorité).'
                    : 'Crédit totalement soldé avec succès.'
            ]);

        } catch (\Throwable $e) {
            log_message('error', $e->getMessage());
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Erreur serveur : ' . $e->getMessage()
            ]);
        }
    }

   
}
?>