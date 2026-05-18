<?php

namespace App\Modules\dashboard\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;

ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class Dashboard extends BaseController
{
    protected $db;
    protected $session;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->session = session();
    }

    public function index()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('App\Modules\dashboard\Views\Dashboard_view');
    }

    public function statistiques()
    {
        if (!$this->session->get('isLoggedIn')) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Session expirée'
            ]);
        }

        try {
            $coop_id = $this->session->get('coop_id');

            // ===== ENTRÉES =====
            $cotisations = $this->db->query("
                SELECT COALESCE(SUM(MONTANT_COTISE),0) total, COUNT(*) count
                FROM cotisations c
                JOIN membres m ON m.ID_MEMBRES = c.MEMBRE_ID
                WHERE m.COOPERATIVE_ID = ? AND c.STATUT_COTISE = 1
            ", [$coop_id])->getRow();

            $assistance = $this->db->query("
                SELECT COALESCE(SUM(ASSISATANCE),0) total, COUNT(*) count
                FROM cotisations c
                JOIN membres m ON m.ID_MEMBRES = c.MEMBRE_ID
                WHERE m.COOPERATIVE_ID = ? AND c.ASSISATANCE > 0
            ", [$coop_id])->getRow();

            $interets = $this->db->query("
                SELECT COALESCE(SUM(INTERET_PAYER),0) total, COUNT(*) count
                FROM interets i
                JOIN credits cr ON cr.ID_CREDIT = i.CREDIT_ID
                JOIN membres m ON m.ID_MEMBRES = cr.MEMBRE_ID
                WHERE m.COOPERATIVE_ID = ? AND i.STATUT = 1
            ", [$coop_id])->getRow();

            $amendes = $this->db->query("
                SELECT COALESCE(SUM(MONTANT_PAYER),0) total, COUNT(*) count
                FROM amande
                WHERE IS_PAID = 1
            ")->getRow();

            $total_caisse = $cotisations->total + $assistance->total + $interets->total + $amendes->total;

            // ===== DEPENSES =====
            $depenses = $this->db->query("
                SELECT COALESCE(SUM(MONTANT_DEPENSE),0) total, COUNT(*) count
                FROM depenses d
                JOIN membres m ON m.ID_MEMBRES = d.FAIT_PAR
                WHERE m.COOPERATIVE_ID = ? AND d.STATUT = 1
            ", [$coop_id])->getRow();
            
            // ===== DETTES =====
            $dettes_interets = $this->db->query("
                SELECT COALESCE(SUM(RESTE_A_PAYER),0) total, COUNT(*) count
                FROM interets i
                JOIN credits cr ON cr.ID_CREDIT = i.CREDIT_ID
                JOIN membres m ON m.ID_MEMBRES = cr.MEMBRE_ID
                WHERE m.COOPERATIVE_ID = ? AND i.IS_PAID = 0
            ", [$coop_id])->getRow();

            $dettes_amendes = $this->db->query("
                SELECT COALESCE(SUM(MONTANT_RESTANT),0) total, COUNT(*) count
                FROM amande WHERE IS_PAID = 0
            ")->getRow();

            $total_dettes = $dettes_interets->total + $dettes_amendes->total;

            // ===== CREDITS =====
            $credits = $this->db->query("
                SELECT COALESCE(SUM(MONTANT_CREDITE),0) total, COUNT(*) count
                FROM credits c
                JOIN membres m ON m.ID_MEMBRES = c.MEMBRE_ID
                WHERE m.COOPERATIVE_ID = ?
            ", [$coop_id])->getRow();

            // ===== SOLDE =====
            $solde = $total_caisse - $depenses->total;

            return $this->response->setJSON([
                'status' => true,
                'data' => [
                    'total_caisse' => $total_caisse,
                    'total_depenses' => $depenses->total,
                    'total_dettes' => $total_dettes,
                    'solde_net' => $solde,

                    'cotisations' => $cotisations->total,
                    'assistance' => $assistance->total,
                    'interets_payes' => $interets->total,
                    'amendes_payees' => $amendes->total,

                    'dettes_interets' => $dettes_interets->total,
                    'dettes_amendes' => $dettes_amendes->total,

                    'total_credits' => $credits->total,
                    'credits_non_rembourses' => $credits->total,

                    'nb_cotisations' => $cotisations->count,
                    'nb_assistance' => $assistance->count,
                    'nb_interets' => $interets->count,
                    'nb_amendes' => $amendes->count,
                    'nb_dettes' => $dettes_interets->count + $dettes_amendes->count,

                    'nb_dettes_urgentes' => 0,
                    'nb_credits_retard' => 0,

                    'total_caisse_precedent' => 0,
                    'total_depenses_precedent' => 0
                ]
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}