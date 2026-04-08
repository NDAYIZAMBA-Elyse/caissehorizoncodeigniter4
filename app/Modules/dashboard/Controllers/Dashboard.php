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
        $this->db = \Config\Database::connect();
        $this->session = session();
    }

    public function index()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }
        
        return view('App\Modules\dashboard\Views\Dashboard_view');
    }

    /**
     * Récupérer toutes les statistiques financières avec filtres
     */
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
            $periode = $this->request->getGet('periode') ?? 'jour';
            
            // Dates pour les filtres
            $dates = $this->getDatesByPeriode($periode);
            $date_debut = $dates['debut'];
            $date_fin = $dates['fin'];
            
            // ========== ENTRÉES EN CAISSE ==========
            
            // 1. Total Cotisations (MONTANT_COTISE)
            $cotisations = $this->globalModel->getRequeteOne("
                SELECT 
                    COALESCE(SUM(MONTANT_COTISE), 0) as total,
                    COUNT(*) as count
                FROM cotisations 
                WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                AND STATUT_COTISE = 1
                AND DATE_COTISE BETWEEN '".$date_debut."' AND '".$date_fin."'
            ");

            // 2. Total Assistance (ASSISATANCE) - Correction du nom de colonne
            $assistance = $this->globalModel->getRequeteOne("
                SELECT 
                    COALESCE(SUM(ASSISATANCE), 0) as total,
                    COUNT(*) as count
                FROM cotisations 
                WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                AND STATUT_COTISE = 1
                AND DATE_COTISE BETWEEN '".$date_debut."' AND '".$date_fin."'
                AND ASSISATANCE > 0
            ");

            // 3. Total Intérêts Payés (INTERET_PAYER)
            $interets_payes = $this->globalModel->getRequeteOne("
                SELECT 
                    COALESCE(SUM(INTERET_PAYER), 0) as total,
                    COUNT(*) as count
                FROM interets 
                WHERE CREDIT_ID IN (
                    SELECT ID_CREDIT FROM credits 
                    WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                )
                AND STATUT = 1
                AND DATE_PAIEMENT BETWEEN '".$date_debut."' AND '".$date_fin."'
            ");

            // 4. Total Amendes Payées (MONTANT_PAYER) - Correction: Pas de DATE_ECHEANCE dans amande, on utilise DATE_ACTION
            $amendes_payees = $this->globalModel->getRequeteOne("
                SELECT 
                    COALESCE(SUM(MONTANT_PAYER), 0) as total,
                    COUNT(*) as count
                FROM amande 
                WHERE (
                    COTISATION_ID IN (
                        SELECT ID_COTISATION FROM cotisations 
                        WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                    )
                    OR INTERET_ID IN (
                        SELECT ID_INTERET FROM interets 
                        WHERE CREDIT_ID IN (
                            SELECT ID_CREDIT FROM credits 
                            WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                        )
                    )
                )
                AND IS_PAID = 1
                AND STATUT_AMANDE = 1
                AND DATE_ACTION BETWEEN '".$date_debut."' AND '".$date_fin."'
            ");

            // TOTAL EN CAISSE = Cotisations + Assistance + Intérêts Payés + Amendes Payées
            $total_caisse = ($cotisations->total ?? 0) + 
                           ($assistance->total ?? 0) + 
                           ($interets_payes->total ?? 0) + 
                           ($amendes_payees->total ?? 0);

            // ========== SORTIES (DÉPENSES) ==========
            
            $depenses = $this->globalModel->getRequeteOne("
                SELECT 
                    COALESCE(SUM(MONTANT_DEPENSE), 0) as total,
                    COUNT(*) as count
                FROM depenses 
                WHERE ID_MEMBRE IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                AND STATUT = 1
                AND DATE_DEPENSE BETWEEN '".$date_debut."' AND '".$date_fin."'
            ");

            // ========== DETTES À RÉCUPÉRER ==========
            
            // 1. Intérêts impayés (RESTE_A_PAYER) - Correction: Pas de DATE_ECHEANCE dans interets
            $dettes_interets = $this->globalModel->getRequeteOne("
                SELECT 
                    COALESCE(SUM(RESTE_A_PAYER), 0) as total,
                    COUNT(*) as count
                FROM interets 
                WHERE CREDIT_ID IN (
                    SELECT ID_CREDIT FROM credits 
                    WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                )
                AND IS_PAID = 0
                AND STATUT = 1
            ");

            // 2. Amendes impayées (MONTANT_RESTANT) - Correction: Pas de DATE_ECHEANCE dans amande
            $dettes_amendes = $this->globalModel->getRequeteOne("
                SELECT 
                    COALESCE(SUM(MONTANT_RESTANT), 0) as total,
                    COUNT(*) as count
                FROM amande 
                WHERE (
                    COTISATION_ID IN (
                        SELECT ID_COTISATION FROM cotisations 
                        WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                    )
                    OR INTERET_ID IN (
                        SELECT ID_INTERET FROM interets 
                        WHERE CREDIT_ID IN (
                            SELECT ID_CREDIT FROM credits 
                            WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                        )
                    )
                )
                AND IS_PAID = 0
                AND STATUT_AMANDE = 1
            ");

            // Dettes urgentes - Correction: Pas de DATE_ECHEANCE, on considère comme urgent si non payé depuis plus de 30 jours
            $dettes_urgentes = $this->globalModel->getRequeteOne("
                SELECT COUNT(*) as count
                FROM (
                    SELECT ID_INTERET, DATE_ACTION
                    FROM interets 
                    WHERE CREDIT_ID IN (
                        SELECT ID_CREDIT FROM credits 
                        WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                    )
                    AND IS_PAID = 0
                    AND STATUT = 1
                    AND DATE_ACTION <= DATE_SUB(NOW(), INTERVAL 30 DAY)
                    
                    UNION ALL
                    
                    SELECT ID_AMANDE, DATE_ACTION
                    FROM amande 
                    WHERE (
                        COTISATION_ID IN (
                            SELECT ID_COTISATION FROM cotisations 
                            WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                        )
                        OR INTERET_ID IN (
                            SELECT ID_INTERET FROM interets 
                            WHERE CREDIT_ID IN (
                                SELECT ID_CREDIT FROM credits 
                                WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                            )
                        )
                    )
                    AND IS_PAID = 0
                    AND STATUT_AMANDE = 1
                    AND DATE_ACTION <= DATE_SUB(NOW(), INTERVAL 30 DAY)
                ) as dettes_urgentes
            ");

            // TOTAL DETTES = Intérêts impayés + Amendes impayées
            $total_dettes = ($dettes_interets->total ?? 0) + ($dettes_amendes->total ?? 0);
            $nb_dettes = ($dettes_interets->count ?? 0) + ($dettes_amendes->count ?? 0);

            // ========== CRÉDITS ==========
            
            // Total crédits octroyés (DATE_CREDITE)
            $total_credits = $this->globalModel->getRequeteOne("
                SELECT 
                    COALESCE(SUM(MONTANT_CREDITE), 0) as total,
                    COUNT(*) as count
                FROM credits 
                WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                AND DATE_CREDITE BETWEEN '".$date_debut."' AND '".$date_fin."'
            ");

            // Crédits non remboursés
            $credits_non_rembourses = $this->globalModel->getRequeteOne("
                SELECT 
                    COALESCE(SUM(MONTANT_CREDITE), 0) as total,
                    COUNT(*) as count
                FROM credits 
                WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                AND IS_REMBOURSSE = 0
            ");

            // Crédits en retard (plus de 30 jours depuis DATE_CREDITE)
            $credits_retard = $this->globalModel->getRequeteOne("
                SELECT COUNT(*) as count
                FROM credits 
                WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                AND IS_REMBOURSSE = 0
                AND DATE_CREDITE <= DATE_SUB(NOW(), INTERVAL 30 DAY)
            ");

            // ========== SOLDE NET ==========
            
            // Solde Net = Total Caisse - Total Dépenses
            $solde_net = $total_caisse - ($depenses->total ?? 0);

            // ========== DONNÉES HISTORIQUES POUR ÉVOLUTION ==========
            
            // Données de la période précédente pour calculer les évolutions
            $dates_precedent = $this->getDatesPrecedent($periode);
            $date_debut_prec = $dates_precedent['debut'];
            $date_fin_prec = $dates_precedent['fin'];

            // Caisse période précédente
            $caisse_precedent = $this->globalModel->getRequeteOne("
                SELECT COALESCE(SUM(
                    (SELECT COALESCE(SUM(MONTANT_COTISE), 0) FROM cotisations c 
                     WHERE c.MEMBRE_ID = m.ID_MEMBRES AND c.STATUT_COTISE = 1
                     AND c.DATE_COTISE BETWEEN '".$date_debut_prec."' AND '".$date_fin_prec."') +
                    (SELECT COALESCE(SUM(ASSISATANCE), 0) FROM cotisations c 
                     WHERE c.MEMBRE_ID = m.ID_MEMBRES AND c.STATUT_COTISE = 1
                     AND c.DATE_COTISE BETWEEN '".$date_debut_prec."' AND '".$date_fin_prec."' AND c.ASSISATANCE > 0) +
                    (SELECT COALESCE(SUM(INTERET_PAYER), 0) FROM interets i 
                     WHERE i.CREDIT_ID IN (SELECT ID_CREDIT FROM credits cr WHERE cr.MEMBRE_ID = m.ID_MEMBRES)
                     AND i.STATUT = 1 AND i.DATE_PAIEMENT BETWEEN '".$date_debut_prec."' AND '".$date_fin_prec."') +
                    (SELECT COALESCE(SUM(MONTANT_PAYER), 0) FROM amande a 
                     WHERE (a.COTISATION_ID IN (SELECT ID_COTISATION FROM cotisations c WHERE c.MEMBRE_ID = m.ID_MEMBRES)
                     OR a.INTERET_ID IN (SELECT ID_INTERET FROM interets i WHERE i.CREDIT_ID IN 
                     (SELECT ID_CREDIT FROM credits cr WHERE cr.MEMBRE_ID = m.ID_MEMBRES)))
                     AND a.IS_PAID = 1 AND a.STATUT_AMANDE = 1 AND a.DATE_ACTION BETWEEN '".$date_debut_prec."' AND '".$date_fin_prec."')
                ), 0) as total
                FROM membres m
                WHERE m.COOPERATIVE_ID = '".$coop_id."'
            ");

            // Dépenses période précédente
            $depenses_precedent = $this->globalModel->getRequeteOne("
                SELECT COALESCE(SUM(MONTANT_DEPENSE), 0) as total
                FROM depenses 
                WHERE ID_MEMBRE IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                AND STATUT = 1
                AND DATE_DEPENSE BETWEEN '".$date_debut_prec."' AND '".$date_fin_prec."'
            ");

            // ========== DONNÉES MÉTRIQUES SUPPLÉMENTAIRES ==========
            
            // Nombre de membres actifs
            $nb_membres_actifs = $this->globalModel->getRequeteOne("
                SELECT COUNT(*) as count
                FROM membres 
                WHERE COOPERATIVE_ID = '".$coop_id."'
                AND STATUT_MEMBRES = 1
            ");

            // Nombre de crédits actifs
            $nb_credits_actifs = $this->globalModel->getRequeteOne("
                SELECT COUNT(*) as count
                FROM credits 
                WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                AND IS_REMBOURSSE = 0
            ");

            // ========== DONNÉES POUR GRAPHIQUES HISTORIQUES ==========
            
            $historique_caisse = $this->getHistoriqueCaisse($coop_id, $periode);
            $historique_depenses = $this->getHistoriqueDepenses($coop_id, $periode);
            $historique_dettes = $this->getHistoriqueDettes($coop_id, $periode);

            // Retourner les données
            return $this->response->setJSON([
                'status' => true,
                'data' => [
                    // Résumé principal
                    'total_caisse' => $total_caisse,
                    'total_depenses' => $depenses->total ?? 0,
                    'total_dettes' => $total_dettes,
                    'solde_net' => $solde_net,
                    
                    // Détails des entrées
                    'cotisations' => $cotisations->total ?? 0,
                    'assistance' => $assistance->total ?? 0,
                    'interets_payes' => $interets_payes->total ?? 0,
                    'amendes_payees' => $amendes_payees->total ?? 0,
                    
                    // Compteurs
                    'nb_cotisations' => $cotisations->count ?? 0,
                    'nb_assistance' => $assistance->count ?? 0,
                    'nb_interets' => $interets_payes->count ?? 0,
                    'nb_amendes' => $amendes_payees->count ?? 0,
                    'nb_depenses' => $depenses->count ?? 0,
                    'nb_dettes' => $nb_dettes,
                    'nb_membres_actifs' => $nb_membres_actifs->count ?? 0,
                    'nb_credits_actifs' => $nb_credits_actifs->count ?? 0,
                    
                    // Détails des dettes
                    'dettes_interets' => $dettes_interets->total ?? 0,
                    'dettes_amendes' => $dettes_amendes->total ?? 0,
                    'nb_interets_impayes' => $dettes_interets->count ?? 0,
                    'nb_amendes_impayees' => $dettes_amendes->count ?? 0,
                    'nb_dettes_urgentes' => $dettes_urgentes->count ?? 0,
                    
                    // Crédits
                    'total_credits' => $total_credits->total ?? 0,
                    'credits_non_rembourses' => $credits_non_rembourses->total ?? 0,
                    'nb_credits' => $total_credits->count ?? 0,
                    'nb_credits_non_rembourses' => $credits_non_rembourses->count ?? 0,
                    'nb_credits_retard' => $credits_retard->count ?? 0,
                    
                    // Évolutions
                    'total_caisse_precedent' => $caisse_precedent->total ?? 0,
                    'total_depenses_precedent' => $depenses_precedent->total ?? 0,
                    
                    // Données historiques pour graphiques
                    'historique_caisse' => $historique_caisse,
                    'historique_depenses' => $historique_depenses,
                    'historique_dettes' => $historique_dettes,
                    
                    // Métadonnées
                    'periode' => $periode,
                    'date_debut' => $date_debut,
                    'date_fin' => $date_fin
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Erreur dashboard: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Erreur lors du calcul des statistiques: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Obtenir les dates selon la période sélectionnée
     */
    private function getDatesByPeriode($periode)
    {
        $date_actuelle = date('Y-m-d');
        
        switch ($periode) {
            case 'jour':
                return [
                    'debut' => $date_actuelle . ' 00:00:00',
                    'fin' => $date_actuelle . ' 23:59:59'
                ];
                
            case 'mois':
                return [
                    'debut' => date('Y-m-01') . ' 00:00:00',
                    'fin' => date('Y-m-t') . ' 23:59:59'
                ];
                
            case 'annee':
                return [
                    'debut' => date('Y-01-01') . ' 00:00:00',
                    'fin' => date('Y-12-31') . ' 23:59:59'
                ];
                
            default:
                return [
                    'debut' => date('Y-m-01') . ' 00:00:00',
                    'fin' => date('Y-m-t') . ' 23:59:59'
                ];
        }
    }

    /**
     * Obtenir les dates de la période précédente
     */
    private function getDatesPrecedent($periode)
    {
        switch ($periode) {
            case 'jour':
                $hier = date('Y-m-d', strtotime('-1 day'));
                return [
                    'debut' => $hier . ' 00:00:00',
                    'fin' => $hier . ' 23:59:59'
                ];
                
            case 'mois':
                $mois_precedent = date('Y-m', strtotime('-1 month'));
                return [
                    'debut' => $mois_precedent . '-01 00:00:00',
                    'fin' => date('Y-m-t', strtotime($mois_precedent . '-01')) . ' 23:59:59'
                ];
                
            case 'annee':
                $annee_precedente = date('Y') - 1;
                return [
                    'debut' => $annee_precedente . '-01-01 00:00:00',
                    'fin' => $annee_precedente . '-12-31 23:59:59'
                ];
                
            default:
                $hier = date('Y-m-d', strtotime('-1 day'));
                return [
                    'debut' => $hier . ' 00:00:00',
                    'fin' => $hier . ' 23:59:59'
                ];
        }
    }

    /**
     * Obtenir l'historique des entrées en caisse
     */
    private function getHistoriqueCaisse($coop_id, $periode)
    {
        $query = "";
        
        switch ($periode) {
            case 'jour':
                // Données des 24 dernières heures
                $query = "
                    SELECT 
                        HOUR(c.DATE_COTISE) as heure,
                        DATE(c.DATE_COTISE) as date,
                        COALESCE(SUM(c.MONTANT_COTISE), 0) as montant_cotisations,
                        COALESCE(SUM(c.ASSISATANCE), 0) as montant_assistance
                    FROM cotisations c
                    WHERE c.MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                    AND c.STATUT_COTISE = 1
                    AND c.DATE_COTISE >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                    GROUP BY HOUR(c.DATE_COTISE), DATE(c.DATE_COTISE)
                    ORDER BY date, heure
                ";
                break;
                
            case 'mois':
                // Données des 30 derniers jours
                $query = "
                    SELECT 
                        DATE(c.DATE_COTISE) as date,
                        COALESCE(SUM(c.MONTANT_COTISE), 0) as montant_cotisations,
                        COALESCE(SUM(c.ASSISATANCE), 0) as montant_assistance
                    FROM cotisations c
                    WHERE c.MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                    AND c.STATUT_COTISE = 1
                    AND c.DATE_COTISE >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                    GROUP BY DATE(c.DATE_COTISE)
                    ORDER BY date
                ";
                break;
                
            case 'annee':
                // Données des 12 derniers mois
                $query = "
                    SELECT 
                        DATE_FORMAT(c.DATE_COTISE, '%Y-%m') as mois,
                        COALESCE(SUM(c.MONTANT_COTISE), 0) as montant_cotisations,
                        COALESCE(SUM(c.ASSISATANCE), 0) as montant_assistance
                    FROM cotisations c
                    WHERE c.MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                    AND c.STATUT_COTISE = 1
                    AND c.DATE_COTISE >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                    GROUP BY DATE_FORMAT(c.DATE_COTISE, '%Y-%m')
                    ORDER BY mois
                ";
                break;
        }
        
        $result = $this->db->query($query)->getResult();
        return $result;
    }

    /**
     * Obtenir l'historique des dépenses
     */
    private function getHistoriqueDepenses($coop_id, $periode)
    {
        $query = "
            SELECT 
                DATE(d.DATE_DEPENSE) as date,
                d.MOTIF_DEPENSE as categorie,
                COALESCE(SUM(d.MONTANT_DEPENSE), 0) as montant,
                COUNT(*) as nombre
            FROM depenses d
            WHERE d.ID_MEMBRE IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
            AND d.STATUT = 1
        ";
        
        switch ($periode) {
            case 'jour':
                $query .= " AND d.DATE_DEPENSE >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                            GROUP BY HOUR(d.DATE_DEPENSE), DATE(d.DATE_DEPENSE), d.MOTIF_DEPENSE
                            ORDER BY date";
                break;
                
            case 'mois':
                $query .= " AND d.DATE_DEPENSE >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                            GROUP BY DATE(d.DATE_DEPENSE), d.MOTIF_DEPENSE
                            ORDER BY date";
                break;
                
            case 'annee':
                $query .= " AND d.DATE_DEPENSE >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                            GROUP BY DATE_FORMAT(d.DATE_DEPENSE, '%Y-%m'), d.MOTIF_DEPENSE
                            ORDER BY date";
                break;
        }
        
        $result = $this->db->query($query)->getResult();
        return $result;
    }

    /**
     * Obtenir l'historique des dettes
     */
    private function getHistoriqueDettes($coop_id, $periode)
    {
        $query = "
            SELECT 
                m.NOM_MEMBRES as nom,
                m.PRENOM_MEMBRES as prenom,
                COALESCE(SUM(i.RESTE_A_PAYER), 0) as dette_interets,
                COALESCE(SUM(a.MONTANT_RESTANT), 0) as dette_amendes
            FROM membres m
            LEFT JOIN credits c ON m.ID_MEMBRES = c.MEMBRE_ID
            LEFT JOIN interets i ON c.ID_CREDIT = i.CREDIT_ID AND i.IS_PAID = 0
            LEFT JOIN amande a ON i.ID_INTERET = a.INTERET_ID AND a.IS_PAID = 0
            WHERE m.COOPERATIVE_ID = '".$coop_id."'
            AND (i.RESTE_A_PAYER > 0 OR a.MONTANT_RESTANT > 0)
            GROUP BY m.ID_MEMBRES
            ORDER BY (COALESCE(SUM(i.RESTE_A_PAYER), 0) + COALESCE(SUM(a.MONTANT_RESTANT), 0)) DESC
            LIMIT 10
        ";

        $result = $this->db->query($query)->getResult();
        return $result;
    }

    /**
     * Récupérer les détails des dettes pour la page dédiée
     */
    public function dettes()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        $coop_id = $this->session->get('coop_id');
        
        // Dettes par membre
        $dettes_par_membre = $this->globalModel->getRequete("
            SELECT 
                m.NOM_MEMBRES as NOM,
                m.PRENOM_MEMBRES as PRENOM,
                m.MATRICULE,
                COALESCE(SUM(CASE WHEN i.IS_PAID = 0 THEN i.RESTE_A_PAYER ELSE 0 END), 0) as dette_interets,
                COALESCE(SUM(CASE WHEN a.IS_PAID = 0 THEN a.MONTANT_RESTANT ELSE 0 END), 0) as dette_amendes,
                COALESCE(SUM(CASE WHEN i.IS_PAID = 0 THEN i.RESTE_A_PAYER ELSE 0 END), 0) +
                COALESCE(SUM(CASE WHEN a.IS_PAID = 0 THEN a.MONTANT_RESTANT ELSE 0 END), 0) as total_dette,
                COUNT(CASE WHEN i.IS_PAID = 0 AND i.DATE_ACTION <= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as nb_retards
            FROM membres m
            LEFT JOIN credits c ON m.ID_MEMBRES = c.MEMBRE_ID
            LEFT JOIN interets i ON c.ID_CREDIT = i.CREDIT_ID
            LEFT JOIN amande a ON i.ID_INTERET = a.INTERET_ID
            WHERE m.COOPERATIVE_ID = '".$coop_id."'
            AND (i.IS_PAID = 0 OR a.IS_PAID = 0)
            GROUP BY m.ID_MEMBRES
            HAVING total_dette > 0
            ORDER BY total_dette DESC
        ");

        $data = [
            'dettes_par_membre' => $dettes_par_membre
        ];

        return view('App\Modules\dashboard\Views\Dettes_view', $data);
    }

    /**
     * Récupérer les détails des crédits pour la page dédiée
     */
    public function credits()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        $coop_id = $this->session->get('coop_id');
        
        // Crédits en cours
        $credits_en_cours = $this->globalModel->getRequete("
            SELECT 
                m.NOM_MEMBRES as NOM,
                m.PRENOM_MEMBRES as PRENOM,
                m.MATRICULE,
                c.MONTANT_CREDITE,
                c.DATE_CREDITE,
                c.INTERET_CREDIT as TAUX_INTERET,
                DATEDIFF(NOW(), c.DATE_CREDITE) as jours_ecoules,
                COALESCE(SUM(i.RESTE_A_PAYER), 0) as interets_restants,
                c.IS_REMBOURSSE
            FROM credits c
            INNER JOIN membres m ON c.MEMBRE_ID = m.ID_MEMBRES
            LEFT JOIN interets i ON c.ID_CREDIT = i.CREDIT_ID AND i.IS_PAID = 0
            WHERE m.COOPERATIVE_ID = '".$coop_id."'
            AND c.IS_REMBOURSSE = 0
            GROUP BY c.ID_CREDIT
            ORDER BY c.DATE_CREDITE ASC
        ");

        $data = [
            'credits_en_cours' => $credits_en_cours
        ];

        return view('App\Modules\dashboard\Views\Credits_view', $data);
    }

    /**
     * Exporter les données du dashboard en CSV
     */
    public function exporter()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        $coop_id = $this->session->get('coop_id');
        $periode = $this->request->getGet('periode') ?? 'mois';
        $dates = $this->getDatesByPeriode($periode);

        // Récupérer les statistiques
        $statistiques = $this->statistiques()->getJSON();
        $data = json_decode($statistiques, true)['data'];

        // Créer le contenu CSV
        $csv = "Statistiques Financières," . date('d/m/Y H:i:s') . "\n";
        $csv .= "Période," . $periode . "\n";
        $csv .= "Date début," . $dates['debut'] . "\n";
        $csv .= "Date fin," . $dates['fin'] . "\n\n";
        
        $csv .= "Catégorie,Montant (FBU),Nombre\n";
        $csv .= "Total en caisse," . $data['total_caisse'] . ",-\n";
        $csv .= "Total dépenses," . $data['total_depenses'] . "," . $data['nb_depenses'] . "\n";
        $csv .= "Total dettes," . $data['total_dettes'] . "," . $data['nb_dettes'] . "\n";
        $csv .= "Solde net," . $data['solde_net'] . ",-\n\n";
        
        $csv .= "ENTRÉES DÉTAILLÉES\n";
        $csv .= "Cotisations," . $data['cotisations'] . "," . $data['nb_cotisations'] . "\n";
        $csv .= "Assistance," . $data['assistance'] . "," . $data['nb_assistance'] . "\n";
        $csv .= "Intérêts payés," . $data['interets_payes'] . "," . $data['nb_interets'] . "\n";
        $csv .= "Amendes payées," . $data['amendes_payees'] . "," . $data['nb_amendes'] . "\n\n";
        
        $csv .= "DETTES DÉTAILLÉES\n";
        $csv .= "Intérêts impayés," . $data['dettes_interets'] . "," . $data['nb_interets_impayes'] . "\n";
        $csv .= "Amendes impayées," . $data['dettes_amendes'] . "," . $data['nb_amendes_impayees'] . "\n";
        $csv .= "Dettes urgentes,-," . $data['nb_dettes_urgentes'] . "\n\n";
        
        $csv .= "CRÉDITS\n";
        $csv .= "Total crédits octroyés," . $data['total_credits'] . "," . $data['nb_credits'] . "\n";
        $csv .= "Crédits non remboursés," . $data['credits_non_rembourses'] . "," . $data['nb_credits_non_rembourses'] . "\n";
        $csv .= "Crédits en retard,-," . $data['nb_credits_retard'] . "\n\n";
        
        $csv .= "AUTRES MÉTRIQUES\n";
        $csv .= "Membres actifs,-," . $data['nb_membres_actifs'] . "\n";
        $csv .= "Crédits actifs,-," . $data['nb_credits_actifs'] . "\n";

        // Envoyer le fichier
        $filename = "dashboard-financier-" . date('Y-m-d') . ".csv";
        
        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }

    /**
     * API pour obtenir les données des graphiques dynamiques
     */
    public function graphiques()
    {
        if (!$this->session->get('isLoggedIn')) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Session expirée'
            ]);
        }

        try {
            $coop_id = $this->session->get('coop_id');
            $type_graphique = $this->request->getGet('type') ?? 'entrees';
            $periode = $this->request->getGet('periode') ?? 'mois';

            $data = [];

            switch ($type_graphique) {
                case 'entrees':
                    $data = $this->getDonneesGraphiqueEntrees($coop_id, $periode);
                    break;
                    
                case 'depenses':
                    $data = $this->getDonneesGraphiqueDepenses($coop_id, $periode);
                    break;
                    
                case 'dettes':
                    $data = $this->getDonneesGraphiqueDettes($coop_id, $periode);
                    break;
                    
                case 'evolution':
                    $data = $this->getDonneesGraphiqueEvolution($coop_id, $periode);
                    break;
            }

            return $this->response->setJSON([
                'status' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ]);
        }
    }

    private function getDonneesGraphiqueEntrees($coop_id, $periode)
    {
        $query = "
            SELECT 
                DATE(c.DATE_COTISE) as date,
                COALESCE(SUM(c.MONTANT_COTISE), 0) as cotisations,
                COALESCE(SUM(c.ASSISATANCE), 0) as assistance
            FROM cotisations c
            WHERE c.MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
            AND c.STATUT_COTISE = 1
        ";

        switch ($periode) {
            case 'jour':
                $query .= " AND c.DATE_COTISE >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                            GROUP BY HOUR(c.DATE_COTISE)
                            ORDER BY date";
                break;
                
            case 'mois':
                $query .= " AND c.DATE_COTISE >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                            GROUP BY DATE(c.DATE_COTISE)
                            ORDER BY date";
                break;
                
            case 'annee':
                $query .= " AND c.DATE_COTISE >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                            GROUP BY DATE_FORMAT(c.DATE_COTISE, '%Y-%m')
                            ORDER BY date";
                break;
        }

        $result = $this->db->query($query)->getResultArray();
        return $result;
    }

    private function getDonneesGraphiqueDepenses($coop_id, $periode)
    {
        $query = "
            SELECT 
                d.MOTIF_DEPENSE as categorie,
                COALESCE(SUM(d.MONTANT_DEPENSE), 0) as montant,
                COUNT(*) as nombre
            FROM depenses d
            WHERE d.ID_MEMBRE IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
            AND d.STATUT = 1
        ";

        switch ($periode) {
            case 'jour':
                $query .= " AND d.DATE_DEPENSE >= DATE_SUB(NOW(), INTERVAL 24 HOUR)";
                break;
                
            case 'mois':
                $query .= " AND d.DATE_DEPENSE >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
                break;
                
            case 'annee':
                $query .= " AND d.DATE_DEPENSE >= DATE_SUB(NOW(), INTERVAL 12 MONTH)";
                break;
        }

        $query .= " GROUP BY d.MOTIF_DEPENSE ORDER BY montant DESC LIMIT 10";

        $result = $this->db->query($query)->getResultArray();
        return $result;
    }

    private function getDonneesGraphiqueDettes($coop_id, $periode)
    {
        $query = "
            SELECT 
                m.NOM_MEMBRES as nom,
                m.PRENOM_MEMBRES as prenom,
                COALESCE(SUM(i.RESTE_A_PAYER), 0) as dette_interets,
                COALESCE(SUM(a.MONTANT_RESTANT), 0) as dette_amendes
            FROM membres m
            LEFT JOIN credits c ON m.ID_MEMBRES = c.MEMBRE_ID
            LEFT JOIN interets i ON c.ID_CREDIT = i.CREDIT_ID AND i.IS_PAID = 0
            LEFT JOIN amande a ON i.ID_INTERET = a.INTERET_ID AND a.IS_PAID = 0
            WHERE m.COOPERATIVE_ID = '".$coop_id."'
            AND (i.RESTE_A_PAYER > 0 OR a.MONTANT_RESTANT > 0)
            GROUP BY m.ID_MEMBRES
            ORDER BY (COALESCE(SUM(i.RESTE_A_PAYER), 0) + COALESCE(SUM(a.MONTANT_RESTANT), 0)) DESC
            LIMIT 10
        ";

        $result = $this->db->query($query)->getResultArray();
        return $result;
    }

    private function getDonneesGraphiqueEvolution($coop_id, $periode)
    {
        $query = "
            SELECT 
                periode,
                COALESCE(entrees, 0) as entrees,
                COALESCE(depenses, 0) as depenses
            FROM (
                SELECT 
                    DATE(c.DATE_COTISE) as periode,
                    SUM(c.MONTANT_COTISE + c.ASSISATANCE) as entrees,
                    0 as depenses
                FROM cotisations c
                WHERE c.MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                AND c.STATUT_COTISE = 1
                GROUP BY DATE(c.DATE_COTISE)
                
                UNION ALL
                
                SELECT 
                    DATE(d.DATE_DEPENSE) as periode,
                    0 as entrees,
                    SUM(d.MONTANT_DEPENSE) as depenses
                FROM depenses d
                WHERE d.ID_MEMBRE IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                AND d.STATUT = 1
                GROUP BY DATE(d.DATE_DEPENSE)
            ) as data
            WHERE 1=1
        ";

        switch ($periode) {
            case 'jour':
                $query .= " AND periode >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                            GROUP BY HOUR(periode)
                            ORDER BY periode";
                break;
                
            case 'mois':
                $query .= " AND periode >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                            GROUP BY DATE(periode)
                            ORDER BY periode";
                break;
                
            case 'annee':
                $query .= " AND periode >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                            GROUP BY DATE_FORMAT(periode, '%Y-%m')
                            ORDER BY periode";
                break;
        }

        $result = $this->db->query($query)->getResultArray();
        return $result;
    }

    /**
     * Notification des alertes importantes
     */
    public function alertes()
    {
        if (!$this->session->get('isLoggedIn')) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Session expirée'
            ]);
        }

        try {
            $coop_id = $this->session->get('coop_id');
            
            // Dettes urgentes (non payées depuis plus de 30 jours)
            $dettes_urgentes = $this->globalModel->getRequeteOne("
                SELECT COUNT(*) as count
                FROM (
                    SELECT i.ID_INTERET, i.DATE_ACTION
                    FROM interets i
                    WHERE i.CREDIT_ID IN (
                        SELECT ID_CREDIT FROM credits 
                        WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                    )
                    AND i.IS_PAID = 0
                    AND i.STATUT = 1
                    AND i.DATE_ACTION <= DATE_SUB(NOW(), INTERVAL 30 DAY)
                    
                    UNION ALL
                    
                    SELECT a.ID_AMANDE, a.DATE_ACTION
                    FROM amande a
                    WHERE (
                        a.COTISATION_ID IN (
                            SELECT ID_COTISATION FROM cotisations 
                            WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                        )
                        OR a.INTERET_ID IN (
                            SELECT ID_INTERET FROM interets 
                            WHERE CREDIT_ID IN (
                                SELECT ID_CREDIT FROM credits 
                                WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                            )
                        )
                    )
                    AND a.IS_PAID = 0
                    AND a.STATUT_AMANDE = 1
                    AND a.DATE_ACTION <= DATE_SUB(NOW(), INTERVAL 30 DAY)
                ) as urgent
            ");

            // Crédits en grand retard (plus de 60 jours depuis DATE_CREDITE)
            $credits_retard_grave = $this->globalModel->getRequeteOne("
                SELECT COUNT(*) as count
                FROM credits 
                WHERE MEMBRE_ID IN (SELECT ID_MEMBRES FROM membres WHERE COOPERATIVE_ID = '".$coop_id."')
                AND IS_REMBOURSSE = 0
                AND DATE_CREDITE <= DATE_SUB(NOW(), INTERVAL 60 DAY)
            ");

            // Dettes importantes (> 100,000 FBU)
            $dettes_importantes = $this->globalModel->getRequeteOne("
                SELECT COUNT(*) as count
                FROM (
                    SELECT m.ID_MEMBRES,
                        COALESCE(SUM(i.RESTE_A_PAYER), 0) + COALESCE(SUM(a.MONTANT_RESTANT), 0) as total_dette
                    FROM membres m
                    LEFT JOIN credits c ON m.ID_MEMBRES = c.MEMBRE_ID
                    LEFT JOIN interets i ON c.ID_CREDIT = i.CREDIT_ID AND i.IS_PAID = 0
                    LEFT JOIN amande a ON i.ID_INTERET = a.INTERET_ID AND a.IS_PAID = 0
                    WHERE m.COOPERATIVE_ID = '".$coop_id."'
                    GROUP BY m.ID_MEMBRES
                    HAVING total_dette > 100000
                ) as importantes
            ");

            return $this->response->setJSON([
                'status' => true,
                'alertes' => [
                    'dettes_urgentes' => $dettes_urgentes->count ?? 0,
                    'credits_retard_grave' => $credits_retard_grave->count ?? 0,
                    'dettes_importantes' => $dettes_importantes->count ?? 0,
                    'timestamp' => date('Y-m-d H:i:s')
                ]
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ]);
        }
    }
}