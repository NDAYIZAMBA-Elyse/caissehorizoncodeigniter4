<!DOCTYPE html>
<html lang="fr">

<head>
    <?= view('includes/head') ?>
    <style>
    .stepwizard {
        display: flex;
        gap: 12px;
        margin-bottom: 16px;
    }

    .stepwizard-step {
        flex: 1;
        text-align: center;
    }

    .stepwizard-step .badge {
        display: inline-block;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        line-height: 36px;
    }

    .stepwizard-step .label {
        margin-top: 6px;
        font-size: 14px;
        color: #333;
    }

    .hidden {
        display: none;
    }

    .progress {
        height: 6px;
    }
    </style>
</head>

<body>
    <div class="container-scroller">
        <?= view('includes/menu') ?>
        <div class="container-fluid page-body-wrapper">
            <?= view('includes/topbar') ?>
            <div class="main-panel">
                <div class="content-wrapper bg-secondary">

                    <div class="page-header d-flex justify-content-between align-items-center">
                        <h3 class="page-title text-dark">
                            <i class="mdi mdi-office-building"></i> Détail d'une Coopérative
                        </h3>
                        <a href="<?= base_url('ListeCooperative') ?>" class="btn btn-outline-primary">
                            <i class="mdi mdi-arrow-left"></i> Retour à la liste
                        </a>
                    </div>

                    <style>
                    .detail-card {
                        border-radius: 18px;
                        border: none;
                        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
                    }

                    .section-title {
                        font-weight: 600;
                        font-size: 18px;
                        color: #0d6efd;
                        display: flex;
                        align-items: center;
                        gap: 8px;
                    }

                    .info-label {
                        font-size: 13px;
                        color: #6c757d;
                    }

                    .info-value {
                        font-size: 15px;
                        font-weight: 600;
                        color: #212529;
                    }

                    .profile-box {
                        text-align: center;
                    }

                    .profile-box img {
                        width: 120px;
                        height: 120px;
                        object-fit: cover;
                        border-radius: 50%;
                        border: 4px solid #0d6efd;
                    }
                    </style>

                    <div class="card detail-card mt-2">
                        <div class="card-body">

                            <!-- ================= COOPERATIVE ================= -->
                            <h4 class="section-title mb-3">
                                <i class="mdi mdi-office-building"></i> Informations de la coopérative
                            </h4>

                            <div class="row mb-4">
                                 <?php $logo_coop = (!empty($coop->LOGO_CAMPANY) && file_exists(FCPATH . $coop->LOGO_CAMPANY))
                                    ? $coop->LOGO_CAMPANY : "assets/images/societe.jpg"; ?>

                                <div class="col-md-3 profile-box">
                                    <img src="<?= base_url($logo_coop) ?>" alt="Logo">
                                    <h6 class="mt-2 fw-bold text-primary"><?= $coop->NOM_COOPER ?></h6>
                                    <span class="badge bg-success"><?= $coop->STATUT_COOPER == 1 ? 'Activé' : 'Arreté' ?></span>
                                </div>

                                <div class="col-md-9">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="info-label">Nom</div>
                                            <div class="info-value text-secondary"><?= $coop->NOM_COOPER ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="info-label">NIF</div>
                                            <div class="info-value text-secondary"><?= $coop->NIF_COOPER ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="info-label">RC</div>
                                            <div class="info-value text-secondary"><?= $coop->RC_COOPER ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="info-label">Téléphone</div>
                                            <div class="info-value text-secondary"><?= $coop->TELEPHONE_COOPER ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="info-label">Email</div>
                                            <div class="info-value text-secondary"><?= $coop->EMAIL_COOPER ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="info-label">Adresse</div>
                                            <div class="info-value text-secondary"><?= $coop->ADRESSE_COOPER ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="info-label">Intérêt</div>
                                            <div class="info-value text-success"><?= $coop->INTERET ?> %</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- ================= AMENDES ================= -->
                            <h4 class="section-title mb-3">
                                <i class="mdi mdi-cash-multiple"></i> Paramètres des amendes
                            </h4>

                            <div class="row text-center mb-4">
                                <div class="col-md-3">
                                    <div class="card p-3 shadow-sm bg-secondary">
                                        <div class="info-label">Amende intérêt</div>
                                        <div class="info-value text-danger"><?= $coop->AMANDE_INT ?> FBU</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card p-3 shadow-sm bg-secondary">
                                        <div class="info-label">Amende cotisation</div>
                                        <div class="info-value text-danger"><?= $coop->AMANDE_COTISATION ?> FBU</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card p-3 shadow-sm bg-secondary">
                                        <div class="info-label">Absence réunion</div>
                                        <div class="info-value text-danger"><?= $coop->AMANDE_ABS_REUNION ?> FBU</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card p-3 shadow-sm bg-secondary">
                                        <div class="info-label">Retard réunion</div>
                                        <div class="info-value text-danger"><?= $coop->AMANDE_RETAR_REUNION ?> FBU</div>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- ================= REPRESENTANT ================= -->
                            <h4 class="section-title mb-3">
                                <i class="mdi mdi-account-tie"></i> Représentant principal
                            </h4>

                            <div class="row align-items-center">
                                <?php $user_image = (!empty($rep->PHOTO_PATH) && file_exists(FCPATH . $rep->PHOTO_PATH))
                                    ? $rep->PHOTO_PATH : "assets/images/faces/user.png"; ?>

                                <div class="col-md-3 profile-box">
                                    <img src="<?= base_url($user_image) ?>" alt="Photo">
                                    <h6 class="mt-2 fw-bold"><?= $rep->NOM_MEMBRES ?> <?= $rep->PRENOM_MEMBRES ?></h6>
                                    <span class="badge bg-primary"><?= $rep->DESCRIPTION_ROLE ?></span>
                                </div>

                                <div class="col-md-9">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="info-label">Téléphone</div>
                                            <div class="info-value text-secondary"><?= $rep->TELEPHONE ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="info-label">Email</div>
                                            <div class="info-value text-secondary"><?= $rep->EMAIL_MEMBRES ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="info-label">Genre</div>
                                            <div class="info-value text-secondary"><?= $rep->GENRE_MEMBRES = 1 ? 'Masculin' : 'Féminin' ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="info-label">Identité</div>
                                            <div class="info-value text-secondary"><?= $rep->NUMERO_IDENTITE ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="info-label">Date de naissance</div>
                                            <div class="info-value text-secondary"><?= $rep->DATE_NAISSANCE ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="info-label">Lieu de naissance</div>
                                            <div class="info-value text-secondary"><?= $rep->LIEU_NAISSANCE ?></div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="info-label">Adresse</div>
                                            <div class="info-value text-secondary"><?= $rep->ADRESSE_MEMBRE ?></div>
                                        </div>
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