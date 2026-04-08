<?php

namespace App\Modules\administration\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;
ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class Detail_cooperative extends BaseController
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

        $coop = $this->globalModel->getRequeteOne(
        "SELECT * FROM cooperatives WHERE ID_COOPERATIVE = ?",
        [$coop_id]
        );

        $rep = $this->globalModel->getRequeteOne(
            "SELECT m.*,m.NOM_MEMBRES, m.PRENOM_MEMBRES, m.PHOTO_PATH, r.DESCRIPTION_ROLE
            FROM membres m 
            LEFT JOIN roles r ON r.ID_ROLES = m.ROLE_ID
            WHERE m.COOPERATIVE_ID = ? 
            AND m.STATUT_MEMBRES = 1 
            AND m.ROLE_ID = 1",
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