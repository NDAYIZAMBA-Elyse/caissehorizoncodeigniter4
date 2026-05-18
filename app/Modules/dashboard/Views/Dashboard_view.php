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
        100% {
            transform: rotate(360deg);
        }
    }

    #loader p {
        color: white;
        font-size: 16px;
        font-weight: 600;
    }

    /* Animation pour les valeurs */
    .counter {
        display: inline-block;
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
                    <!-- Loader -->
                    <div id="loader">
                        <div class="spinner"></div>
                        <p>Chargement du tableau de bord...</p>
                        <div class="progress" style="width: 200px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%"
                                id="progressBar"></div>
                        </div>
                    </div>

                    <!-- Header -->
                    <div class="page-header">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <h3 class="page-title text-dark">
                                    <i class="mdi mdi-view-dashboard"></i> Tableau de Bord Financier
                                    <small class="text-muted" id="dashboardDate"><?= date('d/m/Y') ?></small>
                                </h3>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Cards style dashboard -->
                    <div class="row">
                        <!-- Total en Caisse -->
                        <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body position-relative">
                                    <div class="row">
                                        <div class="col-9">
                                            <div class="d-flex align-items-center align-self-start">
                                                <h6 class="text-muted font-weight-normal">Total en Caisse</h6>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="icon icon-box-success">
                                                <span class="mdi mdi-cash-multiple icon-item"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <h3 class="mb-0 counter" id="totalCaisse" data-target="0">0 BIF</h3>

                                    <!-- Evolution en bas à droite -->
                                    <p class="text-success mb-0 font-weight-medium position-absolute" 
                                    id="caisseEvolution" style="bottom:10px; right:15px;">+0%</p>
                                </div>
                            </div>
                        </div>

                        <!-- Total Dépenses -->
                        <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body position-relative">
                                    <div class="row">
                                        <div class="col-9">
                                            <div class="d-flex align-items-center align-self-start">
                                                <h6 class="text-muted font-weight-normal">Total Dépenses</h6>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="icon icon-box-danger">
                                                <span class="mdi mdi-arrow-down-bold icon-item"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <h3 class="mb-0 counter" id="totalDepenses" data-target="0">0 BIF</h3>

                                    <!-- Evolution en bas à droite -->
                                    <p class="text-danger mb-0 font-weight-medium position-absolute" 
                                    id="depensesEvolution" style="bottom:10px; right:15px;">+0%</p>
                                </div>
                            </div>
                        </div>

                        <!-- Total Dettes -->
                        <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body position-relative">
                                    <div class="row">
                                        <div class="col-9">
                                            <div class="d-flex align-items-center align-self-start">
                                                <h6 class="text-muted font-weight-normal">Total Dettes</h6>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="icon icon-box-warning">
                                                <span class="mdi mdi-alert-circle icon-item"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <h3 class="mb-0 counter" id="totalDettes" data-target="0">0 BIF</h3>

                                    <!-- Evolution en bas à droite -->
                                    <p class="text-warning mb-0 font-weight-medium position-absolute" 
                                    id="dettesEvolution" style="bottom:10px; right:15px;">+0%</p>
                                </div>
                            </div>
                        </div>

                        <!-- Solde Net -->
                        <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body position-relative">
                                    <div class="row">
                                        <div class="col-9">
                                            <div class="d-flex align-items-center align-self-start">
                                                <h6 class="text-muted font-weight-normal">Solde Net</h6>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="icon icon-box-info">
                                                <span class="mdi mdi-wallet icon-item"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <h3 class="mb-0 counter" id="soldeNet" data-target="0">0 BIF</h3>

                                    <!-- Evolution en bas à droite -->
                                    <p class="text-info mb-0 font-weight-medium position-absolute" 
                                    id="soldeEvolution" style="bottom:10px; right:15px;">Équilibré</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Détails des Entrées -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card-body position-relative">
                                <div class="row">
                                    <!-- Cotisations -->
                                    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                                        <div class="card">
                                            <div class="card-body position-relative">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <p class="text-muted mb-0">Cotisations</p>
                                                    <i class="mdi mdi-cash mdi-36px text-primary"></i>
                                                </div>
                                                <div class="text-center">
                                                    <h4 class="text-primary mb-0 counter" id="totalCotisations" data-target="0">0 BIF</h4>
                                                </div>
                                                <small class="text-success mb-0 position-absolute" id="cotisationsCount" style="bottom:10px; right:15px;">
                                                    0 paiement(s)
                                                </small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Assistance -->
                                    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                                        <div class="card">
                                            <div class="card-body position-relative">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <p class="text-muted mb-0">Assistance</p>
                                                    <i class="mdi mdi-hand-heart mdi-36px text-success"></i>
                                                </div>
                                                <div class="text-center">
                                                    <h4 class="text-success mb-0 counter" id="totalAssistance" data-target="0">0 BIF</h4>
                                                </div>
                                                <small class="text-success mb-0 position-absolute" id="assistanceCount" style="bottom:10px; right:15px;">
                                                    0 aide(s)
                                                </small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Intérêts -->
                                    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                                        <div class="card">
                                            <div class="card-body position-relative">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <p class="text-muted mb-0">Intérêts Payés</p>
                                                    <i class="mdi mdi-percent mdi-36px text-info"></i>
                                                </div>
                                                <div class="text-center">
                                                    <h4 class="text-info mb-0 counter" id="totalInterets" data-target="0">0 BIF</h4>
                                                </div>
                                                <small class="text-info mb-0 position-absolute" id="interetsCount" style="bottom:10px; right:15px;">
                                                    0 paiement(s)
                                                </small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Amendes -->
                                    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                                        <div class="card">
                                            <div class="card-body position-relative">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <p class="text-muted mb-0">Amendes Payées</p>
                                                    <i class="mdi mdi-alert-circle mdi-36px text-warning"></i>
                                                </div>
                                                <div class="text-center">
                                                    <h4 class="text-warning mb-0 counter" id="totalAmendes" data-target="0">0 BIF</h4>
                                                </div>
                                                <small class="text-warning mb-0 position-absolute" id="amendesCount" style="bottom:10px; right:15px;">
                                                    0 amende(s)
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- /.row -->
                            </div><!-- /.card-body -->
                        </div><!-- /.col-12 -->
                    </div><!-- /.row -->

                    <!-- Dettes et Crédits -->
                    <div class="row mt-4">
                        <div class="col-md-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-header bg-warning text-white">
                                    <h5 class="mb-0"><i class="mdi mdi-alert"></i> Dettes à Récupérer</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="card bg-light">
                                                <div class="card-body text-center">
                                                    <i class="mdi mdi-percent mdi-24px text-danger mb-2"></i>
                                                    <h5 class="text-danger mb-0 counter" id="dettesInterets" data-target="0">0 BIF</h5>
                                                    <p class="text-muted mb-0">Intérêts impayés</p>
                                                    <small class="text-muted" id="interetsImpayesCount">0 dette(s)</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="card bg-light">
                                                <div class="card-body text-center">
                                                    <i class="mdi mdi-alert-circle mdi-24px text-warning mb-2"></i>
                                                    <h5 class="text-warning mb-0 counter" id="dettesAmendes" data-target="0">0 BIF</h5>
                                                    <p class="text-muted mb-0">Amendes impayées</p>
                                                    <small class="text-muted" id="amendesImpayeesCount">0 amende(s)</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <button class="btn btn-warning w-100" onclick="voirDettes()">
                                            <i class="mdi mdi-eye"></i> Voir le détail des dettes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0"><i class="mdi mdi-bank"></i> Crédits en Cours</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="card bg-light">
                                                <div class="card-body text-center">
                                                    <i class="mdi mdi-cash-usd mdi-24px text-primary mb-2"></i>
                                                    <h5 class="text-primary mb-0 counter" id="totalCredits" data-target="0">0 BIF</h5>
                                                    <p class="text-muted mb-0">Crédits octroyés</p>
                                                    <small class="text-muted" id="creditsCount">0 crédit(s)</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="card bg-light">
                                                <div class="card-body text-center">
                                                    <i class="mdi mdi-clock-alert mdi-24px text-danger mb-2"></i>
                                                    <h5 class="text-danger mb-0 counter" id="creditsNonRembourses" data-target="0">0 BIF</h5>
                                                    <p class="text-muted mb-0">Non remboursés</p>
                                                    <small class="text-muted" id="creditsEnRetardCount">0 en retard</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <button class="btn btn-info w-100" onclick="voirCredits()">
                                            <i class="mdi mdi-bank"></i> Gérer les crédits
                                        </button>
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
</body>

</html>

<script>
let currentData = {};
let periode = 'jour';

$(document).ready(function() {
    chargerDashboard();

    setInterval(() => {
        if (!$('#loader').is(':visible')) {
            actualiserDonnees(false);
        }
    }, 300000);
});

function chargerDashboard() {
    $.ajax({
        url: "<?= base_url('dashboard/statistiques') ?>",
        type: 'GET',
        dataType: 'json',
        data: {
            periode: periode
        },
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
        error: function() {
            toast('Erreur', 'Impossible de charger les statistiques', 'error');
            $('#loader').fadeOut();
        }
    });
}

function mettreAJourDashboard(data) {
    // Animation des compteurs principaux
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

    // Mise à jour des évolutions
    const evolutionCaisse = calculateEvolution(data.total_caisse, data.total_caisse_precedent || 0);
    $('#caisseEvolution').text(evolutionCaisse);
    
    const evolutionDepenses = calculateEvolution(data.total_depenses, data.total_depenses_precedent || 0);
    $('#depensesEvolution').text(evolutionDepenses);

    // Mise à jour des compteurs
    $('#cotisationsCount').text(`${data.nb_cotisations || 0} paiement(s)`);
    $('#assistanceCount').text(`${data.nb_assistance || 0} aide(s)`);
    $('#interetsCount').text(`${data.nb_interets || 0} paiement(s)`);
    $('#amendesCount').text(`${data.nb_amendes || 0} amende(s)`);
    $('#interetsImpayesCount').text(`${data.nb_dettes_interets || 0} dette(s)`);
    $('#amendesImpayeesCount').text(`${data.nb_dettes_amendes || 0} amende(s)`);
    $('#creditsCount').text(`${data.nb_credits || 0} crédit(s)`);
    $('#creditsEnRetardCount').text(`${data.nb_credits_retard || 0} en retard`);

    // Mise à jour du solde
    const soldeText = data.solde_net > 0 ? 'Équilibré' : 'Déficitaire';
    const soldeClass = data.solde_net > 0 ? 'text-success' : 'text-danger';
    $('#soldeEvolution').text(soldeText).removeClass('text-info text-success text-danger').addClass(soldeClass);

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
        element.text(formatMontant(target) + ' BIF');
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
        element.text(formatMontant(Math.round(currentValue)) + ' BIF');
        element.attr('data-target', currentValue);
    }, stepTime);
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
    const signe = evolution >= 0 ? '+' : '';
    return `${signe}${evolution.toFixed(1)}%`;
}

function formatMontant(montant) {
    return parseFloat(montant || 0).toLocaleString('fr-FR');
}

function voirDettes() {
    window.location.href = "<?= base_url('dettes') ?>";
}

function voirCredits() {
    window.location.href = "<?= base_url('credits') ?>";
}

function actualiserDonnees(showLoader = true) {
    if (showLoader) $('#loader').fadeIn();
    chargerDashboard();
}
</script>