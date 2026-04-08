<?php

namespace App\Modules\administration\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;
use Dompdf\Dompdf;
use Dompdf\Options;

ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class Presence extends BaseController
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

        $data['membres'] = $this->globalModel->getRequete("SELECT * FROM membres WHERE STATUT_MEMBRES=1 AND COOPERATIVE_ID= '".$coop_id."' ORDER BY NOM_MEMBRES ASC");
       
        return view('App\Modules\administration\Views\Presence_view',$data);
    }

    public function enreistrePresences()
    {
        if (!$this->session->get('isLoggedIn')) {
            return $this->response->setJSON(['status'=>'error','message'=>'Non autorisé']);
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['status'=>'error','message'=>'Requête invalide']);
        }

        // Validation : il faut une date de réunion
        $validation = \Config\Services::validation();
        $validation->setRules([
            'date_reunion' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $validation->getErrors()
            ]);
        }

        $dateReunion = $this->request->getPost('date_reunion');
        $presences   = $this->request->getPost('presence'); // tableau : presence[ID_MEMBRE] = 0/1/2
        $user_id   = $this->session->get('user_id');

        if (empty($presences)) {
            return $this->response->setJSON([
                'status'=>'error',
                'message'=>'Aucune présence envoyée'
            ]);
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            foreach ($presences as $membreId => $choix) {
                // $choix est un tableau comme ['present'=>'1'] ou ['absent'=>'0']
                $statut = reset($choix); // prend la première valeur du tableau

                if (!in_array($statut, [0,1,2,3])) continue;

                // Vérifier si une présence existe déjà
                $exist = $this->globalModel->getRequeteOne("
                    SELECT ID_REUNION FROM presence_reunion
                    WHERE MEMBRE_ID = $membreId
                    AND DATE_REUNION = '$dateReunion'
                    LIMIT 1
                ");

                $dateArrive = null;

                if ($statut == 1) {
                    $dateArrive = $dateReunion; // présent à l'heure
                } elseif ($statut == 2) {
                    $dateArrive = date('Y-m-d H:i:s', strtotime($dateReunion . ' +10 minutes')); // retard
                } else {
                    $dateArrive = null; // absent ou justifié
                }

                $this->globalModel->create('presence_reunion', [
                    'MEMBRE_ID'        => $membreId,
                    'DATE_REUNION'     => $dateReunion,
                    'DATE_ARRIVE'      => $dateArrive,
                    'PRESENCE'         => $statut,
                    'DATE_ACTION'      => date('Y-m-d H:i:s'),
                    'FAIT_PAR'      => $user_id,
                    'STATUT_PRESENCE'  => 1
                ]);
            }


            if ($db->transStatus() === false) {
                throw new \Exception("Erreur SQL");
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status'=>'success',
                'message'=>'Présences enregistrées avec succès'
            ]);

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error',$e->getMessage());

            return $this->response->setJSON([
                'status'=>'error',
                'message'=>'Erreur lors de l’enregistrement des présences'
            ]);
        }
    }

    public function genererAmandes()
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // 1️⃣ Récupérer toutes les présences absentes ou en retard
            $presences = $this->globalModel->getRequete("
                SELECT ID_REUNION, MEMBRE_ID, PRESENCE
                FROM presence_reunion
                WHERE STATUT_PRESENCE = 1
                AND (PRESENCE = 0 OR PRESENCE = 2)
            ");

            if (!$presences) {
                return $this->response->setJSON([
                    'status'=>'error',
                    'message'=>'Aucune présence absente ou en retard trouvée'
                ]);
            }

            // 2️⃣ Boucler sur chaque présence
            foreach ($presences as $Presence) {

                $membreId = $Presence['MEMBRE_ID'];
                $idReunion = $Presence['ID_REUNION'];
                $statut   = $Presence['PRESENCE'];

                // Vérifier si une amende existe déjà pour cette réunion
                $existAmande = $this->globalModel->getRequeteOne("
                    SELECT ID_AMANDE
                    FROM amande
                    WHERE PRESENCE_ID = '".$idReunion."'
                    AND STATUT_AMANDE = 1
                    LIMIT 1
                ");


                if ($existAmande) {
                    continue; // déjà une amende, on ne recrée pas
                }

                $presencePunie = $this->globalModel->getRequeteOne(" SELECT ID_MEMBRES,STATUT_MEMBRES, COOPERATIVE_ID
                FROM membres 
                WHERE ID_MEMBRES = {$Presence['MEMBRE_ID']} 
                AND STATUT_MEMBRES = 1
                ");

                $amendePresence = $this->globalModel->getRequeteOne("SELECT ID_COOPERATIVE,INTERET, AMANDE_INT, 
                    AMANDE_COTISATION, AMANDE_ABS_REUNION, AMANDE_RETAR_REUNION, REPRESENTANT_COOP, STATUT_COOPER 
                    FROM cooperatives 
                    WHERE STATUT_COOPER=1 AND ID_COOPERATIVE= {$presencePunie['COOPERATIVE_ID']}");

                // Déterminer la pénalité
                if ($statut == 0) { // Absent
                    $penalite   = $amendePresence['AMANDE_ABS_REUNION'];
                    $TYPE_AMANDE = 1;
                } elseif ($statut == 2) { // Retard
                    $penalite   = $amendePresence['AMANDE_RETAR_REUNION'];
                    $TYPE_AMANDE = 2;
                } else {
                    continue; // pas d'amende pour autres statuts
                }

                // Créer l'amende
                $dataAmande = [
                    'INTERET_ID'      => null,
                    'COTISATION_ID'   => null,
                    'PRESENCE_ID'     => $idReunion,
                    'MONTANT_A_PAYER' => $penalite,
                    'MONTANT_PAYER'   => 0,
                    'MONTANT_RESTANT' => $penalite,
                    'TYPE_AMANDE'     => $TYPE_AMANDE,
                    'IS_PAID'         => 0,
                    'DATE_ACTION'     => date('Y-m-d H:i:s'),
                    'STATUT_AMANDE'   => 1
                ];

                $this->globalModel->create('amande', $dataAmande);
            }

            if ($db->transStatus() === false) {
                throw new \Exception("Erreur SQL");
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status'=>'success',
                'message'=>'Amendes générées avec succès'
            ]);

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error',$e->getMessage());

            return $this->response->setJSON([
                'status'=>'error',
                'message'=>'Erreur lors de la génération des amendes'
            ]);
        }
    }


}
?>