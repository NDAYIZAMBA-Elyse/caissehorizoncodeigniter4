<?php

namespace App\Modules\administration\Controllers;
require_once APPPATH.'Libraries/dompdf/autoload.inc.php';
use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use Dompdf\Dompdf;
use Dompdf\Options;
ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class ListePresence extends BaseController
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

         $data['date'] = $this->globalModel->getRequete("SELECT DISTINCT DATE_FORMAT(p.DATE_REUNION, '%Y-%m-%d') AS DATE_REUNION
            FROM presence_reunion p
            JOIN membres m ON m.ID_MEMBRES = p.MEMBRE_ID
            WHERE m.COOPERATIVE_ID = '".$coop_id."'
            ORDER BY DATE_REUNION DESC
        ");
        
        return view('App\Modules\administration\Views\ListePresence_view',$data);
    }

    public function liste()
    {
        $draw   = $this->request->getPost('draw');
        $start  = $this->request->getPost('start');
        $length = $this->request->getPost('length');
        $search = $this->request->getPost('search')['value'] ?? '';

        $coop_id = $this->session->get('coop_id');
        $date   = $this->request->getPost('date');
        // print_r($date);die();
        // Base query : lister les présences
        $baseQuery = "SELECT pr.ID_REUNION, pr.MEMBRE_ID, pr.DATE_REUNION, pr.DATE_ARRIVE, pr.PRESENCE, pr.DATE_ACTION, pr.STATUT_PRESENCE,
                            m.NOM_MEMBRES, m.PRENOM_MEMBRES, m.ID_MEMBRES, u.NOM_MEMBRES AS USERS_NOM, u.PRENOM_MEMBRES AS USERS_PRENOM
                    FROM presence_reunion pr
                    INNER JOIN membres m ON m.ID_MEMBRES = pr.MEMBRE_ID
                    INNER JOIN membres u ON u.ID_MEMBRES = pr.FAIT_PAR
                    WHERE m.COOPERATIVE_ID = '".$coop_id."'";

        // 🔎 Filtre par date si fourni 
        if (!empty($date)) { 
            $baseQuery .= " AND DATE_FORMAT(pr.DATE_REUNION, '%Y-%m-%d') = '".$date."'"; 
        }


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
            // Traduire le statut de présence
            switch ($row->PRESENCE) {
                case 0: $typePresence = '<span class="badge bg-danger">Absent</span>'; break;
                case 1: $typePresence = '<span class="badge bg-success">Présent</span>'; break;
                case 2: $typePresence = '<span class="badge bg-warning">Retard</span>'; break;
                case 3: $typePresence = '<span class="badge bg-info">Justifié</span>'; break;
                default: $typePresence = '<span class="badge bg-secondary">Inconnu</span>';
            }

            $Statut = "";
            if($row->STATUT_PRESENCE = 1){
                $Statut = '<span class="badge bg-success">Validé</span>';
            }else{
                $Statut = '<span class="badge bg-secondary">Non validé</span>';
            }
            $actions = '
                <div class="text-nowrap">
                    <a class="btn btn-sm btn-info" href="'.base_url('presences/detail/'.$row->ID_REUNION.'/'.$row->MEMBRE_ID).'" title="Détails présence">
                    <i class="mdi mdi-eye"></i>
                    </a>
                </div>';

            $data[] = [
                $index + 1,
                '<strong>'.$row->NOM_MEMBRES.' '.$row->PRENOM_MEMBRES.'</strong>',
                date('d-m-Y H:i:s', strtotime($row->DATE_REUNION)),
                $typePresence,
                $row->DATE_ARRIVE === null || $row->DATE_ARRIVE === '' ? 'Inconnue' : date('d-m-Y H:i:s', strtotime($row->DATE_ARRIVE)),
                date('d-m-Y H:i:s', strtotime($row->DATE_ACTION)),
                $Statut,
                $row->USERS_NOM.''.$row->USERS_PRENOM,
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

    public function exportPresence()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        $coop_id = $this->session->get('coop_id');
        $date    = $this->request->getGet('date');
        
        // Base query
        $baseQuery = "SELECT pr.ID_REUNION, pr.MEMBRE_ID, pr.DATE_REUNION, pr.DATE_ARRIVE, pr.PRESENCE, pr.DATE_ACTION, pr.STATUT_PRESENCE,
                            m.NOM_MEMBRES, m.PRENOM_MEMBRES, u.NOM_MEMBRES AS USERS_NOM, u.PRENOM_MEMBRES AS USERS_PRENOM,AMANDE_ABS_REUNION,AMANDE_RETAR_REUNION
                    FROM presence_reunion pr
                    INNER JOIN membres m ON m.ID_MEMBRES = pr.MEMBRE_ID
                    INNER JOIN membres u ON u.ID_MEMBRES = pr.FAIT_PAR
                    JOIN cooperatives c ON c.ID_COOPERATIVE = m.COOPERATIVE_ID
                    WHERE m.COOPERATIVE_ID = '".$coop_id."'";

        if (!empty($date)) {
            $baseQuery .= " AND DATE_FORMAT(pr.DATE_REUNION, '%Y-%m-%d') = '".$date."'";
        }

        $results = $this->globalModel->datatable($baseQuery);

        $Societe = $this->globalModel->getRequeteOne("SELECT ID_COOPERATIVE, NOM_COOPER, NIF_COOPER, RC_COOPER, TELEPHONE_COOPER, 
            EMAIL_COOPER, ADRESSE_COOPER, LOGO_CAMPANY, INTERET, AMANDE_INT, AMANDE_COTISATION, AMANDE_ABS_REUNION, AMANDE_RETAR_REUNION,
            REPRESENTANT_COOP, DATE_ACTION, STATUT_COOPER 
            FROM cooperatives WHERE STATUT_COOPER=1 AND ID_COOPERATIVE = '".$coop_id."'
        ");

        // === Génération HTML ===
        $logo_coop = (!empty($Societe['LOGO_CAMPANY']) && file_exists(FCPATH . $Societe['LOGO_CAMPANY']))
            ? $Societe['LOGO_CAMPANY'] : 'assets/images/societe.jpg';

    //     $logo_coop = (!empty($Societe['LOGO_CAMPANY']) && file_exists(FCPATH . $Societe['LOGO_CAMPANY']))
    // ? $Societe['LOGO_CAMPANY'] : 'assets/images/societe.jpg';

$html = '
<html>
<head>
<link rel="shortcut icon" href="<?= base_url() ?>assets/images/favicon.png" />
 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <title>Exporter la liste</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { font-weight: bold; font-size: 16px; margin-bottom: 10px; text-align:center; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { text-align: center; font-size: 12px; margin-top: 20px; }
        .coop-header { width: 100%; margin-bottom: 20px; }
        .coop-header td { border: none; vertical-align: top; }
        .coop-logo { width: 120px; height: 120px; object-fit: cover; }
        .coop-info { font-size: 13px; line-height: 1.4; text-align: left;}
        .coop-info strong { color: #0d6efd; }
    </style>
</head>
<body>

    <!-- En-tête coopérative -->
<table class="coop-header">
    <tr>
        <!-- Infos coopérative à gauche -->
        <td class="coop-info" style="width:70%">
            <strong>'.$Societe['NOM_COOPER'].'</strong><br>
                NIF : '.$Societe['NIF_COOPER'].'<br>
                RC : '.$Societe['RC_COOPER'].'<br>
                Téléphone : '.$Societe['TELEPHONE_COOPER'].'<br>
                Adresse : '.$Societe['ADRESSE_COOPER'].'<br>
        </td>

        <!-- Logo à droite -->
        <td style="width:120px; height:120px; text-align:right">
            <img src="<?= base_url("assets/images/societe.jpg") ?>" class="coop-logo" alt="Logo" style="width:120px; height:120px; border-radius:100px; object-fit:cover;">
        </td>

    </tr>
</table>


    <div class="header">LISTE DES PRÉSENCES</div>
    <p><strong>Date:</strong> '.($date ?? 'Toutes').'</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Membre</th>
                <th>Date réunion</th>
                <th>Présence</th>
                <th>Amande</th>
                <th>Date arrivée</th>
                <th>Fait par</th>
            </tr>
        </thead>
        <tbody>';


        foreach ($results as $index => $row) {
            // Traduire le type de présence
            switch ($row->PRESENCE) {
                case 0: $typePresence = 'Absent'; break;
                case 1: $typePresence = 'Présent'; break;
                case 2: $typePresence = 'Retard'; break;
                case 3: $typePresence = 'Justifié'; break;
                default: $typePresence = 'Inconnu';
            }

            // $statut = $row->STATUT_PRESENCE == 1 ? 'Validé' : 'Non validé';

            $html .= '<tr>
                        <td>'.($index+1).'</td>
                        <td>'.$row->NOM_MEMBRES.' '.$row->PRENOM_MEMBRES.'</td>
                        <td>'.date('d-m-Y H:i:s', strtotime($row->DATE_REUNION)).'</td>
                        <td>'.$typePresence.'</td>
                        <td>'.($row->PRESENCE == 2 ? $row->AMANDE_RETAR_REUNION.' BIF' : ($row->PRESENCE == 0 ? $row->AMANDE_ABS_REUNION.' BIF' : '0 BIF')).'</td>
                        <td>'.($row->DATE_ARRIVE ? date('d-m-Y H:i:s', strtotime($row->DATE_ARRIVE)) : 'Pas présent').'</td>
                        <td>'.$row->USERS_PRENOM.'</td>
                    </tr>';
        }

        $html .= '<tr style="border: 1px solid #000; padding: 6px;">
                        <td></td>
                        <td>Total</td>
                        <td></td>
                        <td></td>
                        <td>54000BIF</td>
                        <td></td>
                        <td></td>
                    </tr>';

        $html .= '</tbody></table>
            <div class="footer">Document généré automatiquement - '.date('d/m/Y').'</div>
        </body></html>';

        // === Config Dompdf ===
        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait'); // paysage pour plus de colonnes
        $dompdf->render();

        // Téléchargement direct
        $dompdf->stream("liste_presences.pdf", ["Attachment" => false]);
    }


}
?>