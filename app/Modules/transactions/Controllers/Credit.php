<?php

namespace App\Modules\transactions\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;
ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class Credit extends BaseController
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

        $data['membre'] = $this->globalModel->getRequete("SELECT m.* FROM membres m
            LEFT JOIN credits c ON c.MEMBRE_ID = m.ID_MEMBRES AND c.IS_REMBOURSSE = 0 
            WHERE m.COOPERATIVE_ID= '".$coop_id."' AND m.STATUT_MEMBRES = 1 AND c.ID_CREDIT IS NULL
            ORDER BY m.NOM_MEMBRES ASC
        ");

        $interetAPaye = $this->globalModel->getRequeteOne("SELECT ID_COOPERATIVE,INTERET, AMANDE_INT, 
                AMANDE_COTISATION, AMANDE_ABS_REUNION, AMANDE_RETAR_REUNION, REPRESENTANT_COOP, STATUT_COOPER 
                FROM cooperatives 
                WHERE STATUT_COOPER=1 AND ID_COOPERATIVE= '".$coop_id."'
        ");
        
        $data['interetAPaye'] = $interetAPaye['INTERET'];
                
        return view('App\Modules\transactions\Views\Credit_view',$data);
    }

    public function add()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('');
        }

        $id_user = $this->session->get('user_id');
        $coop_id = $this->session->get('coop_id');
        $todays  = date("Y-m-d H:i:s");

        $data = $this->request->getPost();

        // 🔐 Validation
        $rules = [
            'MEMBRE_ID' => 'required',
            'MONTANT_CREDITE' => 'required|numeric',
            'INTERET_CREDIT' => 'required|numeric',
            'DATE_CREDITE' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors()
            ]);
        }

        /** ===============================
         * 1️⃣ INSERTION DU CRÉDIT
         * =============================== */
        $dataCredit = [
            'MEMBRE_ID'        => $data['MEMBRE_ID'],
            'MONTANT_CREDITE'  => $data['MONTANT_CREDITE'],
            'INTERET_CREDIT'   => $data['INTERET_CREDIT'],
            'DATE_CREDITE'     => $data['DATE_CREDITE'],
            'DATE_ACTION'    => date('Y-m-d H:i:s'),
            'IS_REMBOURSSE'    => 0,
            'FAITPAR'          => $id_user
        ];

        $creditId = $this->globalModel->create('credits', $dataCredit);

        if (!$creditId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Erreur lors de la création du crédit.'
            ]);
        }

        /** ===============================
         * 2️⃣ INSERTION DE L’INTÉRÊT
         * =============================== */
        
        // Calcul date de paiement = date crédit + 1 mois
        $datePaiement = (new \DateTime($data['DATE_CREDITE']))
        ->modify('+1 month')
        ->format('Y-m-d');

        // print_r($datePaiement);die();
        $dataInteret = [
        'CREDIT_ID'        => $creditId,
        'INTERET_A_PAYER'  => $data['INTERET_CREDIT'],
        'INTERET_PAYER'    => 0,
        'RESTE_A_PAYER'    => $data['INTERET_CREDIT'],
        'DATE_PAIEMENT'    => $datePaiement, // ✅ +1 mois
        'DATE_ACTION'      => $todays,
        'STATUT'           => 1,
        'IS_PAID'          => 0,
        'FAIT_PAR'         => $id_user
        ];

        $this->globalModel->create('interets', $dataInteret);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Crédit et intérêt enregistrés avec succès.'
        ]);
    }

//    public function verifyCreditInteret()
// {
//     if (!$this->session->get('isLoggedIn')) {
//         return redirect()->to('/');
//     }

//     $db = \Config\Database::connect();
//     $user_id = $this->session->get('user_id');
//     $datetoday     = date('Y-m-d H:i:s');

//     try {

//         $db->transBegin();

//         /** ===============================
//          * 1️⃣ RÉCUPÉRER LES CRÉDITS NON SOLDÉS
//          * =============================== */
//         $credits = $this->globalModel->getRequete("
//             SELECT ID_CREDIT, MONTANT_CREDITE, INTERET_CREDIT, DATE_CREDITE
//             FROM credits
//             WHERE IS_REMBOURSSE = 0
//         ");

//         if (empty($credits)) {
//             return $this->response->setJSON([
//                 'status' => 'success',
//                 'message' => 'Aucun crédit à vérifier'
//             ]);
//         }

//         $created = 0;

//         foreach ($credits as $credit) {

//             $id_credit = (int)$credit['ID_CREDIT'];
//             $date_credit = $credit['DATE_CREDITE'];

//             /** ===============================
//              * 2️⃣ VÉRIFIER SI INTÉRÊT EXISTE CE MOIS
//              * =============================== */
//             $exist = $this->globalModel->getRequeteOne("
//                 SELECT ID_INTERET
//                 FROM interets
//                 WHERE CREDIT_ID = $id_credit
//                 AND MONTH(DATE_PAIEMENT) = MONTH(CURDATE())
//                 AND YEAR(DATE_PAIEMENT) = YEAR(CURDATE())
//                 LIMIT 1
//             ");

//             if (!empty($exist)) {
//                 continue; // 👉 déjà créé ce mois
//             }

//             /** ===============================
//              * 3️⃣ CALCULER NOUVEL INTÉRÊT
//              * =============================== */
//             $montant_interet = (float)$credit['MONTANT_CREDITE'] * 0.05;

//             /** ===============================
//              * 4️⃣ DATE PROCHAIN PAIEMENT (+1 MOIS)
//              * =============================== */
//             $datePaiement = (new \DateTime($date_credit))
//                 ->modify('+1 month')
//                 ->format('Y-m-d');
                
//             /** ===============================
//              * 5️⃣ INSERTION INTÉRÊT
//              * =============================== */
//             $dataInteret = [
//                 'CREDIT_ID'        => $id_credit,
//                 'INTERET_A_PAYER'  => $montant_interet,
//                 'INTERET_PAYER'    => 0,
//                 'RESTE_A_PAYER'    => $montant_interet,
//                 'DATE_PAIEMENT'    => $datePaiement,
//                 'DATE_ACTION'      => $datetoday,
//                 'STATUT'           => 1,
//                 'IS_PAID'          => 0,
//                 'FAIT_PAR'         => $user_id
//             ];

//             $insert = $this->globalModel->create('interets', $dataInteret);

//             if (!$insert) {
//                 throw new \Exception("Erreur insertion intérêt pour crédit ID $id_credit");
//             }

//             $created++;
//         }

//         /** ===============================
//          * 6️⃣ VALIDATION TRANSACTION
//          * =============================== */
//         if ($db->transStatus() === false) {
//             throw new \Exception('Erreur transaction');
//         }

//         $db->transCommit();

//         return $this->response->setJSON([
//             'status' => 'success',
//             'message' => "$created intérêt(s) généré(s) avec succès"
//         ]);

//     } catch (\Throwable $e) {

//         $db->transRollback();

//         log_message('error', $e->getMessage());

//         return $this->response->setJSON([
//             'status' => 'error',
//             'message' => 'Erreur : ' . $e->getMessage()
//         ]);
//     }
// }

public function verifyCreditInteret()
{
    if (!$this->session->get('isLoggedIn')) {
        return redirect()->to('/');
    }

    $db = \Config\Database::connect();
    $user_id = $this->session->get('user_id');
    $today   = date('Y-m-d');
    $now     = date('Y-m-d H:i:s');

    try {

        $db->transBegin();

        /** ===============================
         * 1️⃣ CRÉDITS NON SOLDÉS
         * =============================== */
        $credits = $this->globalModel->getRequete("
            SELECT ID_CREDIT, MONTANT_CREDITE, INTERET_CREDIT, DATE_CREDITE,FAITPAR
            FROM credits
            WHERE IS_REMBOURSSE = 0
        ");

        if (empty($credits)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Aucun crédit à vérifier'
            ]);
        }

        $created = 0;

        foreach ($credits as $credit) {

            $id_credit = (int)$credit['ID_CREDIT'];

            /** ===============================
             * 2️⃣ DERNIER INTÉRÊT DU CRÉDIT
             * =============================== */
            $lastInteret = $this->globalModel->getRequeteOne("
                SELECT *
                FROM interets
                WHERE CREDIT_ID = $id_credit
                ORDER BY DATE_PAIEMENT DESC
                LIMIT 1
            ");

            /** ===============================
             * 3️⃣ SI AUCUN INTÉRÊT → CRÉER 1ER
             * =============================== */
            if (empty($lastInteret)) {

                $datePaiement = (new \DateTime($credit['DATE_CREDITE']))
                    ->modify('+1 month')
                    ->format('Y-m-d');

            } else {

                $datePaiement = $lastInteret['DATE_PAIEMENT'];

                /** ===============================
                 * 4️⃣ SI PAS ENCORE ARRIVÉ → STOP
                 * =============================== */
                if ($datePaiement > $today) {
                    continue; // ⛔ pas encore temps
                }

                /** ===============================
                 * 5️⃣ PROCHAINE ÉCHÉANCE
                 * =============================== */
                $datePaiement = (new \DateTime($datePaiement))
                    ->modify('+1 month')
                    ->format('Y-m-d');
            }

            /** ===============================
             * 6️⃣ CALCUL INTÉRÊT
             * =============================== */
            $montant_interet = (float)$credit['MONTANT_CREDITE'] * 0.05;

            /** ===============================
             * 7️⃣ INSERTION
             * =============================== */
            $Fait_par = $credit['FAITPAR'];
            // print_r($Fait_par);die();
            $dataInteret = [
                'CREDIT_ID'        => $id_credit,
                'INTERET_A_PAYER'  => $montant_interet,
                'INTERET_PAYER'    => 0,
                'RESTE_A_PAYER'    => $montant_interet,
                'DATE_PAIEMENT'    => $datePaiement,
                'DATE_ACTION'      => $now,
                'STATUT'           => 1,
                'IS_PAID'          => 0,
                'FAIT_PAR'         => $Fait_par
            ];

            $insert = $this->globalModel->create('interets', $dataInteret);

            if (!$insert) {
                throw new \Exception("Erreur insertion intérêt crédit ID $id_credit");
            }

            $created++;
        }

        if ($db->transStatus() === false) {
            throw new \Exception('Erreur transaction');
        }

        $db->transCommit();

        return $this->response->setJSON([
            'status' => 'success',
            'message' => "$created intérêt(s) généré(s)"
        ]);

    } catch (\Throwable $e) {

        $db->transRollback();

        log_message('error', $e->getMessage());

        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Erreur : ' . $e->getMessage()
        ]);
    }
}

}
?>