<!DOCTYPE html>
<html lang="fr">
<head>
    <?= view('includes/head') ?>
    <style>
    /* Loader Spinner amélioré */
    #loader {
        position: fixed;
        z-index: 9998;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(102, 126, 234, 0.95);
        backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 20px;
        transition: opacity 0.3s ease;
    }

    .spinner {
        border: 6px solid rgba(255, 255, 255, 0.2);
        border-top: 6px solid #ffffff;
        border-radius: 50%;
        width: 70px;
        height: 70px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        100% { transform: rotate(360deg); }
    }

    #loader p {
        color: white;
        font-size: 16px;
        font-weight: 600;
    }

    /* Stats Cards améliorées */
    .stat-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
        border-radius: 15px;
        overflow: hidden;
        position: relative;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, rgba(255,255,255,0.3), transparent);
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.1);
    }

    /* Animation pour les valeurs */
    .counter {
        display: inline-block;
    }

    /* Badge de statut */
    .status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.2);
    }

    /* Cards avec effets de hover */
    .detail-card {
        transition: all 0.3s ease;
        border: 1px solid #eee;
    }

    .detail-card:hover {
        border-color: #4e73df;
        box-shadow: 0 5px 15px rgba(78, 115, 223, 0.1);
    }

    /* Animation de chargement des graphiques */
    .chart-loading {
        opacity: 0.7;
        filter: blur(2px);
        transition: all 0.3s ease;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .stat-card .card-body {
            padding: 1rem;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
        }
    }
    </style>
</head>

<body>
    <div class="container-scroller">
        <?= view('includes/menu') ?>
        <div class="container-fluid page-body-wrapper">
            <?= view('includes/topbar') ?>
            <div class="main-panel">
                <div class="content-wrapper bg-light">
                    <!-- Loader amélioré avec pourcentage -->
                    <div id="loader">
                        <div class="spinner"></div>
                        <p>Chargement du tableau de bord...</p>
                        <div class="progress" style="width: 200px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                 style="width: 0%" id="progressBar"></div>
                        </div>
                    </div>

                    <!-- Header avec date et filtres -->
                    <div class="page-header">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h3 class="page-title text-dark">
                                    <i class="mdi mdi-view-dashboard"></i> Tableau de Bord Financier
                                    <small class="text-muted" id="dashboardDate"><?= date('d/m/Y') ?></small>
                                </h3>
                            </div>
                            <div class="col-md-6 page-title-right">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-primary active" onclick="changerPeriode('jour')">
                                        <i class="mdi mdi-calendar-today"></i> Jour
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" onclick="changerPeriode('mois')">
                                        <i class="mdi mdi-calendar-month"></i> Mois
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" onclick="changerPeriode('annee')">
                                        <i class="mdi mdi-calendar"></i> Année
                                    </button>
                                </div>
                                <button onclick="actualiserDonnees()" class="btn btn-primary ml-2" id="refreshBtn">
                                    <i class="mdi mdi-refresh" id="refreshIcon"></i> Actualiser
                                </button>
                                <button onclick="exporterDashboard()" class="btn btn-success ml-2">
                                    <i class="mdi mdi-file-export"></i> Exporter
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Résumé Principal avec animation -->
                    <div class="row mb-4" id="mainStats">
                        <!-- Total en Caisse -->
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card stat-card bg-gradient-success text-white">
                                <div class="card-body">
                                    <span class="status-badge">
                                        <i class="mdi mdi-check-circle"></i> Actif
                                    </span>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title mb-1">Total en Caisse</h6>
                                            <h2 class="mb-0 counter" id="totalCaisse" data-target="0">0 FBU</h2>
                                            <small class="opacity-75">Disponible actuellement</small>
                                            <div class="mt-2">
                                                <span class="badge bg-white text-success">
                                                    <i class="mdi mdi-trending-up"></i> <span id="caisseEvolution">+0%</span>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="stat-icon bg-white bg-opacity-25">
                                            <i class="mdi mdi-cash-multiple mdi-36px"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Dépenses -->
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card stat-card bg-gradient-danger text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title mb-1">Total Dépenses</h6>
                                            <h2 class="mb-0 counter" id="totalDepenses" data-target="0">0 FBU</h2>
                                            <small class="opacity-75">Sorties de caisse</small>
                                            <div class="mt-2">
                                                <span class="badge bg-white text-danger">
                                                    <i class="mdi mdi-trending-down"></i> <span id="depensesEvolution">+0%</span>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="stat-icon bg-white bg-opacity-25">
                                            <i class="mdi mdi-arrow-down-bold mdi-36px"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Dettes -->
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card stat-card bg-gradient-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title mb-1">Total Dettes</h6>
                                            <h2 class="mb-0 counter" id="totalDettes" data-target="0">0 FBU</h2>
                                            <small class="opacity-75">À récupérer</small>
                                            <div class="mt-2">
                                                <div class="progress" style="height: 5px;">
                                                    <div class="progress-bar bg-white" id="dettesProgress" style="width: 0%"></div>
                                                </div>
                                                <small id="dettesDetail">0 dette(s)</small>
                                            </div>
                                        </div>
                                        <div class="stat-icon bg-white bg-opacity-25">
                                            <i class="mdi mdi-alert-circle mdi-36px"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Solde Net -->
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card stat-card bg-gradient-info text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title mb-1">Solde Net</h6>
                                            <h2 class="mb-0 counter" id="soldeNet" data-target="0">0 FBU</h2>
                                            <small class="opacity-75">Caisse - Dépenses</small>
                                            <div class="mt-2">
                                                <span class="badge" id="soldeBadge" style="background: rgba(255,255,255,0.2)">
                                                    <i class="mdi mdi-information"></i> Équilibre
                                                </span>
                                            </div>
                                        </div>
                                        <div class="stat-icon bg-white bg-opacity-25">
                                            <i class="mdi mdi-wallet mdi-36px"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Détails des Entrées avec animations -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="mdi mdi-arrow-up-bold"></i> Détails des Entrées</h5>
                                    <button class="btn btn-sm btn-light" onclick="toggleEntreesDetails()">
                                        <i class="mdi mdi-chevron-down"></i>
                                    </button>
                                </div>
                                <div class="card-body" id="entreesDetails">
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <div class="card detail-card">
                                                <div class="card-body text-center">
                                                    <i class="mdi mdi-cash mdi-36px text-primary mb-2"></i>
                                                    <h6 class="text-muted">Cotisations</h6>
                                                    <h4 class="text-primary mb-0 counter" id="totalCotisations" data-target="0">0 FBU</h4>
                                                    <small class="text-muted" id="cotisationsCount">0 paiement(s)</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="card detail-card">
                                                <div class="card-body text-center">
                                                    <i class="mdi mdi-hand-heart mdi-36px text-success mb-2"></i>
                                                    <h6 class="text-muted">Assistance</h6>
                                                    <h4 class="text-success mb-0 counter" id="totalAssistance" data-target="0">0 FBU</h4>
                                                    <small class="text-muted" id="assistanceCount">0 aide(s)</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="card detail-card">
                                                <div class="card-body text-center">
                                                    <i class="mdi mdi-percent mdi-36px text-info mb-2"></i>
                                                    <h6 class="text-muted">Intérêts Payés</h6>
                                                    <h4 class="text-info mb-0 counter" id="totalInterets" data-target="0">0 FBU</h4>
                                                    <small class="text-muted" id="interetsCount">0 paiement(s)</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="card detail-card">
                                                <div class="card-body text-center">
                                                    <i class="mdi mdi-alert-circle mdi-36px text-warning mb-2"></i>
                                                    <h6 class="text-muted">Amendes Payées</h6>
                                                    <h4 class="text-warning mb-0 counter" id="totalAmendes" data-target="0">0 FBU</h4>
                                                    <small class="text-muted" id="amendesCount">0 amende(s)</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Détails des Dettes et Crédits -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="mdi mdi-alert"></i> Dettes à Récupérer</h5>
                                    <span class="badge bg-light text-warning" id="dettesAlert">
                                        <i class="mdi mdi-clock-alert"></i> En attente
                                    </span>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <div class="card bg-light">
                                                <div class="card-body text-center">
                                                    <i class="mdi mdi-percent mdi-24px text-danger mb-2"></i>
                                                    <p class="mb-1 text-muted">Intérêts impayés</p>
                                                    <h5 class="text-danger mb-0 counter" id="dettesInterets" data-target="0">0 FBU</h5>
                                                    <small class="text-muted" id="interetsImpayesCount">0 dette(s)</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-3">
                                            <div class="card bg-light">
                                                <div class="card-body text-center">
                                                    <i class="mdi mdi-alert-circle mdi-24px text-warning mb-2"></i>
                                                    <p class="mb-1 text-muted">Amendes impayées</p>
                                                    <h5 class="text-warning mb-0 counter" id="dettesAmendes" data-target="0">0 FBU</h5>
                                                    <small class="text-muted" id="amendesImpayeesCount">0 amende(s)</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <button class="btn btn-sm btn-warning w-100" onclick="voirDettes()">
                                            <i class="mdi mdi-eye"></i> Voir le détail des dettes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Crédits en cours -->
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="mdi mdi-bank"></i> Crédits en Cours</h5>
                                    <span class="badge bg-light text-info" id="creditsAlert">
                                        <i class="mdi mdi-check"></i> Actifs
                                    </span>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <div class="card bg-light">
                                                <div class="card-body text-center">
                                                    <i class="mdi mdi-cash-usd mdi-24px text-primary mb-2"></i>
                                                    <p class="mb-1 text-muted">Crédits octroyés</p>
                                                    <h5 class="text-primary mb-0 counter" id="totalCredits" data-target="0">0 FBU</h5>
                                                    <small class="text-muted" id="creditsCount">0 crédit(s)</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-3">
                                            <div class="card bg-light">
                                                <div class="card-body text-center">
                                                    <i class="mdi mdi-clock-alert mdi-24px text-danger mb-2"></i>
                                                    <p class="mb-1 text-muted">Non remboursés</p>
                                                    <h5 class="text-danger mb-0 counter" id="creditsNonRembourses" data-target="0">0 FBU</h5>
                                                    <small class="text-muted" id="creditsEnRetardCount">0 en retard</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <button class="btn btn-sm btn-info w-100" onclick="voirCredits()">
                                            <i class="mdi mdi-bank"></i> Gérer les crédits
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Graphiques avec filtres -->
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="mdi mdi-chart-pie"></i> Répartition des Entrées</h5>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-secondary active" onclick="changerVueGraphique('pourcentage')">%</button>
                                        <button class="btn btn-outline-secondary" onclick="changerVueGraphique('valeur')">FBU</button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <canvas id="entreesPieChart" height="200"></canvas>
                                    <div class="text-center mt-3">
                                        <small class="text-muted">Total: <span id="totalEntreesGraph">0 FBU</span></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="mdi mdi-chart-bar"></i> Vue d'Ensemble</h5>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-secondary active" onclick="changerTypeGraphique('bar')">Barres</button>
                                        <button class="btn btn-outline-secondary" onclick="changerTypeGraphique('line')">Ligne</button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <canvas id="overviewBarChart" height="200"></canvas>
                                    <div class="text-center mt-3">
                                        <small class="text-muted">Évolution sur <span id="periodeGraphique">30 jours</span></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <?= view('includes/foot') ?>
            </div>
        </div>
    </div>

    <?= view('includes/script') ?>
    <!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
    <script>
    let entreesPieChart, overviewBarChart;
    let currentData = {};
    let periode = 'jour';
    let vueGraphique = 'pourcentage';
    let typeGraphique = 'bar';

    $(document).ready(function() {
        chargerDashboard();
        
        // Actualisation automatique toutes les 5 minutes
        setInterval(() => {
            if(!$('#loader').is(':visible')) {
                actualiserDonnees(false); // false = pas de loader visible
            }
        }, 300000); // 5 minutes
    });

    function chargerDashboard() {
        $.ajax({
            url: "<?= base_url('dashboard/statistiques') ?>",
            type: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#loader').show();
                simulerChargement();
            },
            success: function(response) {
                if (response.status) {
                    currentData = response.data;
                    mettreAJourDashboard(currentData);
                    $('#loader').fadeOut();
                } else {
                    toast('Erreur', response.message, 'error');
                    $('#loader').fadeOut();
                }
            },
            error: function(xhr, status, error) {
                toast('Erreur', 'Impossible de charger les statistiques', 'error');
                $('#loader').fadeOut();
            }
        });
    }

    function chargerDashboard() {
    $.ajax({
        url: "<?= base_url('dashboard/statistiques') ?>",
        type: 'GET', // ✅ Changer POST en GET
        dataType: 'json',
        data: { periode: periode }, // Ajouter le paramètre période
        beforeSend: function() {
            $('#loader').show();
            simulerChargement();
        },
        success: function(response) {
            if (response.status) {
                currentData = response.data;
                mettreAJourDashboard(currentData);
                $('#loader').fadeOut();
            } else {
                toast('Erreur', response.message, 'error');
                $('#loader').fadeOut();
            }
        },
        error: function(xhr, status, error) {
            toast('Erreur', 'Impossible de charger les statistiques', 'error');
            $('#loader').fadeOut();
        }
    });
}

function chargerDashboardFiltre() {
    $.ajax({
        url: "<?= base_url('dashboard/statistiques') ?>",
        type: 'GET',
        data: { periode: periode },
        dataType: 'json',
        success: function(response) {
            if (response.status) {
                currentData = response.data;
                mettreAJourDashboard(currentData);
            }
        }
    });
}

    function mettreAJourDashboard(data) {
        // Animer les compteurs
        animerCompteur('#totalCaisse', data.total_caisse);
        animerCompteur('#totalDepenses', data.total_depenses);
        animerCompteur('#totalDettes', data.total_dettes);
        animerCompteur('#soldeNet', data.solde_net);
        
        // Détails des entrées
        animerCompteur('#totalCotisations', data.cotisations);
        animerCompteur('#totalAssistance', data.assistance);
        animerCompteur('#totalInterets', data.interets_payes);
        animerCompteur('#totalAmendes', data.amendes_payees);
        
        // Dettes
        animerCompteur('#dettesInterets', data.dettes_interets);
        animerCompteur('#dettesAmendes', data.dettes_amendes);
        
        // Crédits
        animerCompteur('#totalCredits', data.total_credits);
        animerCompteur('#creditsNonRembourses', data.credits_non_rembourses);
        
        // Mettre à jour les détails supplémentaires
        mettreAJourDetails(data);
        
        // Mettre à jour les graphiques
        creerGraphiques(data);
        
        // Mettre à jour les badges de statut
        mettreAJourStatuts(data);
        
        // Mettre à jour la date
        $('#dashboardDate').text(new Date().toLocaleDateString('fr-FR', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        }));
    }

    function animerCompteur(elementId, valeur) {
        const element = $(elementId);
        const target = parseFloat(valeur || 0);
        const current = parseFloat(element.attr('data-target') || 0);
        
        if (current === target) {
            element.text(formatMontant(target) + ' FBU');
            return;
        }
        
        const duration = 1000;
        const stepTime = 20;
        const steps = duration / stepTime;
        const increment = (target - current) / steps;
        let currentValue = current;
        
        const timer = setInterval(() => {
            currentValue += increment;
            if ((increment > 0 && currentValue >= target) || 
                (increment < 0 && currentValue <= target)) {
                currentValue = target;
                clearInterval(timer);
            }
            element.text(formatMontant(Math.round(currentValue)) + ' FBU');
            element.attr('data-target', currentValue);
        }, stepTime);
    }

    function mettreAJourDetails(data) {
        // Mettre à jour les compteurs
        $('#cotisationsCount').text(`${data.nb_cotisations || 0} paiement(s)`);
        $('#assistanceCount').text(`${data.nb_assistance || 0} aide(s)`);
        $('#interetsCount').text(`${data.nb_interets || 0} paiement(s)`);
        $('#amendesCount').text(`${data.nb_amendes || 0} amende(s)`);
        
        // Mettre à jour l'évolution
        const evolutionCaisse = calculateEvolution(data.total_caisse, data.total_caisse_precedent || 0);
        $('#caisseEvolution').text(evolutionCaisse);
        
        const evolutionDepenses = calculateEvolution(data.total_depenses, data.total_depenses_precedent || 0);
        $('#depensesEvolution').text(evolutionDepenses);
        
        // Mettre à jour la barre de progression des dettes
        const totalDettes = data.total_dettes || 0;
        const totalCaisse = data.total_caisse || 1;
        const pourcentageDettes = (totalDettes / totalCaisse) * 100;
        $('#dettesProgress').css('width', Math.min(pourcentageDettes, 100) + '%');
        $('#dettesDetail').text(`${data.nb_dettes || 0} dette(s) en cours`);
        
        // Mettre à jour le badge de solde
        const badge = $('#soldeBadge');
        if (data.solde_net > 0) {
            badge.html('<i class="mdi mdi-check-circle"></i> Équilibré');
            badge.css('background', 'rgba(28, 200, 138, 0.2)');
        } else {
            badge.html('<i class="mdi mdi-alert"></i> Déficitaire');
            badge.css('background', 'rgba(231, 74, 59, 0.2)');
        }
        
        // Mettre à jour le total pour le graphique
        const totalEntrees = (data.cotisations || 0) + (data.assistance || 0) + 
                            (data.interets_payes || 0) + (data.amendes_payees || 0);
        $('#totalEntreesGraph').text(formatMontant(totalEntrees) + ' FBU');
    }

    function mettreAJourStatuts(data) {
        // Alertes de dettes
        const dettesAlert = $('#dettesAlert');
        if (data.total_dettes > 0) {
            dettesAlert.html('<i class="mdi mdi-clock-alert"></i> ' + data.nb_dettes_urgentes + ' urgent(s)');
            dettesAlert.removeClass('bg-light').addClass('bg-danger text-white');
        } else {
            dettesAlert.html('<i class="mdi mdi-check"></i> Aucune dette');
            dettesAlert.removeClass('bg-danger text-white').addClass('bg-light text-success');
        }
        
        // Alertes de crédits
        const creditsAlert = $('#creditsAlert');
        if (data.credits_non_rembourses > 0) {
            creditsAlert.html('<i class="mdi mdi-alert"></i> ' + data.nb_credits_retard + ' en retard');
            creditsAlert.removeClass('bg-light').addClass('bg-warning text-white');
        } else {
            creditsAlert.html('<i class="mdi mdi-check"></i> À jour');
            creditsAlert.removeClass('bg-warning text-white').addClass('bg-light text-success');
        }
    }

    function creerGraphiques(data) {
        // Graphique Pie - Répartition des entrées
        const ctxPie = document.getElementById('entreesPieChart').getContext('2d');
        if (entreesPieChart) entreesPieChart.destroy();
        
        const pieData = [
            data.cotisations || 0,
            data.assistance || 0,
            data.interets_payes || 0,
            data.amendes_payees || 0
        ];
        
        const totalPie = pieData.reduce((a, b) => a + b, 0);
        const pieLabels = ['Cotisations', 'Assistance', 'Intérêts', 'Amendes'];
        
        // Formater les labels selon la vue choisie
        const dataLabels = pieData.map((value, index) => {
            if (vueGraphique === 'pourcentage') {
                const pourcentage = totalPie > 0 ? ((value / totalPie) * 100).toFixed(1) : 0;
                return `${pieLabels[index]}: ${pourcentage}%`;
            } else {
                return `${pieLabels[index]}: ${formatMontant(value)} FBU`;
            }
        });
        
        entreesPieChart = new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: pieLabels,
                datasets: [{
                    data: pieData,
                    backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e'],
                    borderWidth: 1,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            generateLabels: function(chart) {
                                const data = chart.data;
                                return data.labels.map((label, i) => ({
                                    text: dataLabels[i],
                                    fillStyle: data.datasets[0].backgroundColor[i],
                                    strokeStyle: '#fff',
                                    lineWidth: 1,
                                    hidden: false,
                                    index: i
                                }));
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                return `${label}: ${formatMontant(value)} FBU (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });

        // Graphique Bar/Ligne - Vue d'ensemble
        const ctxBar = document.getElementById('overviewBarChart').getContext('2d');
        if (overviewBarChart) overviewBarChart.destroy();
        
        // Données pour le graphique
        const overviewData = {
            labels: ['Caisse', 'Dépenses', 'Dettes', 'Solde Net'],
            datasets: [{
                label: 'Montant (FBU)',
                data: [
                    data.total_caisse || 0,
                    data.total_depenses || 0,
                    data.total_dettes || 0,
                    data.solde_net || 0
                ],
                backgroundColor: typeGraphique === 'bar' ? 
                    ['#1cc88a', '#e74a3b', '#f6c23e', '#36b9cc'] : 
                    ['rgba(28, 200, 138, 0.2)'],
                borderColor: typeGraphique === 'bar' ? 
                    ['#1a9e6e', '#c23a2b', '#d6a22e', '#2699ac'] : 
                    ['#1cc88a', '#e74a3b', '#f6c23e', '#36b9cc'],
                borderWidth: 2,
                fill: typeGraphique === 'line'
            }]
        };
        
        overviewBarChart = new Chart(ctxBar, {
            type: typeGraphique,
            data: overviewData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return formatMontant(value) + ' FBU';
                            }
                        }
                    }
                }
            }
        });
    }

    function changerVueGraphique(vue) {
        vueGraphique = vue;
        creerGraphiques(currentData);
    }

    function changerTypeGraphique(type) {
        typeGraphique = type;
        creerGraphiques(currentData);
    }

    function changerPeriode(p) {
        periode = p;
        $('.btn-group button').removeClass('active');
        $(`.btn-group button[onclick="changerPeriode('${p}')"]`).addClass('active');
        
        let periodeTexte = '';
        switch(p) {
            case 'jour': periodeTexte = 'aujourd\'hui'; break;
            case 'mois': periodeTexte = 'ce mois'; break;
            case 'annee': periodeTexte = 'cette année'; break;
        }
        $('#periodeGraphique').text(periodeTexte);
        
        // Ici, vous pouvez charger les données filtrées par période
        chargerDashboardFiltre();
    }

    function chargerDashboardFiltre() {
        $.ajax({
            url: "<?= base_url('dashboard/statistiques') ?>",
            type: 'GET',
            data: { periode: periode },
            dataType: 'json',
            success: function(response) {
                if (response.status) {
                    currentData = response.data;
                    mettreAJourDashboard(currentData);
                }
            }
        });
    }

    function actualiserDonnees(showLoader = true) {
        if (showLoader) {
            $('#loader').fadeIn();
        }
        
        // Animation de l'icône de rafraîchissement
        $('#refreshIcon').css('transform', 'rotate(0deg)');
        $('#refreshIcon').animate({ deg: 360 }, {
            duration: 500,
            step: function(now) {
                $(this).css('transform', 'rotate(' + now + 'deg)');
            }
        });
        
        chargerDashboard();
    }

    function simulerChargement() {
        let progress = 0;
        const progressBar = $('#progressBar');
        const interval = setInterval(() => {
            progress += 5;
            if (progress <= 90) {
                progressBar.css('width', progress + '%');
            } else {
                clearInterval(interval);
            }
        }, 100);
    }

    function calculateEvolution(current, previous) {
        if (!previous || previous === 0) return current > 0 ? '+100%' : '0%';
        const evolution = ((current - previous) / previous) * 100;
        return (evolution >= 0 ? '+' : '') + evolution.toFixed(1) + '%';
    }

    function formatMontant(montant) {
        return parseFloat(montant || 0).toLocaleString('fr-FR');
    }

    function toggleEntreesDetails() {
        const details = $('#entreesDetails');
        const icon = $('[onclick="toggleEntreesDetails()"] i');
        if (details.is(':visible')) {
            details.slideUp();
            icon.removeClass('mdi-chevron-up').addClass('mdi-chevron-down');
        } else {
            details.slideDown();
            icon.removeClass('mdi-chevron-down').addClass('mdi-chevron-up');
        }
    }

    function voirDettes() {
        // Redirection vers la page des dettes
        window.location.href = "<?= base_url('dettes') ?>";
    }

    function voirCredits() {
        // Redirection vers la page des crédits
        window.location.href = "<?= base_url('credits') ?>";
    }

    function exporterDashboard() {
        // Exporter les données au format CSV
        const data = [
            ['Statistiques Financières', 'Montant (FBU)'],
            ['Total en Caisse', currentData.total_caisse || 0],
            ['Total Dépenses', currentData.total_depenses || 0],
            ['Total Dettes', currentData.total_dettes || 0],
            ['Solde Net', currentData.solde_net || 0],
            ['Cotisations', currentData.cotisations || 0],
            ['Assistance', currentData.assistance || 0],
            ['Intérêts Payés', currentData.interets_payes || 0],
            ['Amendes Payées', currentData.amendes_payees || 0],
            ['Dettes Intérêts', currentData.dettes_interets || 0],
            ['Dettes Amendes', currentData.dettes_amendes || 0],
            ['Total Crédits', currentData.total_credits || 0],
            ['Crédits Non Remboursés', currentData.credits_non_rembourses || 0]
        ];
        
        const csvContent = data.map(row => row.join(',')).join('\n');
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = `dashboard-financier-${new Date().toISOString().split('T')[0]}.csv`;
        link.click();
        
        toast('Succès', 'Exportation terminée', 'success');
    }
    </script>
</body>
</html>