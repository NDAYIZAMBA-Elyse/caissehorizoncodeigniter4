<!DOCTYPE html>
<html lang="fr">

<head>
    <?= view('includes/head') ?>
<style>
    /* Variables */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    /* Page Header */
    .page-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 18px;
        padding: 20px 30px;
        margin-bottom: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        animation: slideDown 0.5s ease;
    }

    .page-title {
        font-size: 24px;
        font-weight: 700;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 0;
    }

    .page-title i {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .btn-outline-primary {
        background: var(--primary-gradient);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-outline-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        color: white;
    }

    /* Main Card */
    .detail-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
        border-radius: 24px;
        border: none;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
        padding: 35px;
        animation: fadeIn 0.6s ease;
    }

    /* Section Title */
    .section-title {
        font-weight: 700;
        font-size: 20px;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 25px;
        padding-bottom: 12px;
        border-bottom: 3px solid rgba(102, 126, 234, 0.1);
    }

    .section-title i {
        font-size: 26px;
    }

    /* Profile Box */
    .profile-box {
        text-align: center;
        padding: 25px;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        border-radius: 20px;
        transition: all 0.3s ease;
    }

    .profile-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.15);
    }

    .profile-box img {
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 50%;
        border: 5px solid transparent;
        background: var(--primary-gradient);
        padding: 4px;
        margin-bottom: 12px;
        transition: all 0.3s ease;
    }

    .profile-box:hover img {
        transform: scale(1.05);
    }

    .profile-box h6 {
        font-size: 17px;
        font-weight: 700;
        color: #333;
        margin: 10px 0;
    }

    .badge.bg-success {
        background: var(--success-gradient) !important;
        padding: 8px 18px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 12px;
        box-shadow: 0 4px 15px rgba(17, 153, 142, 0.3);
    }

    .badge.bg-primary {
        background: var(--primary-gradient) !important;
        padding: 8px 18px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 12px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    /* Info Items */
    .info-label {
        font-size: 12px;
        color: #888;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .info-value {
        font-size: 15px;
        font-weight: 600;
        color: #333;
        padding: 12px 15px;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.03) 0%, rgba(118, 75, 162, 0.03) 100%);
        border-radius: 10px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .info-value:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
        border-color: rgba(102, 126, 234, 0.2);
        transform: translateX(3px);
    }

    .info-value.text-success {
        background: linear-gradient(135deg, rgba(17, 153, 142, 0.1) 0%, rgba(56, 239, 125, 0.1) 100%);
        color: #11998e !important;
        font-weight: 700;
    }

    /* Amendes Cards */
    .card.shadow-sm {
        background: white;
        border-radius: 16px;
        padding: 20px;
        border: none;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08) !important;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .card.shadow-sm::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--warning-gradient);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .card.shadow-sm:hover::before {
        transform: scaleX(1);
    }

    .card.shadow-sm:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(250, 112, 154, 0.2) !important;
    }

    .card.shadow-sm .info-value {
        font-size: 22px;
        font-weight: 700;
        background: var(--warning-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        border: none;
        padding: 0;
    }

    /* Divider */
    hr {
        border: none;
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.2), transparent);
        margin: 35px 0;
    }

    /* Animations */
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.97);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .detail-card {
            padding: 20px;
        }

        .profile-box img {
            width: 100px;
            height: 100px;
        }

        .section-title {
            font-size: 18px;
        }

        .card.shadow-sm {
            margin-bottom: 15px;
        }
    }

      /* Loader Spinner */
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
    }

    .spinner {
        border: 6px solid rgba(255, 255, 255, 0.2);
        border-top: 6px solid #ffffff;
        border-radius: 50%;
        width: 70px;
        height: 70px;
        animation: spin 1s linear infinite;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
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
        margin: 0;
        animation: pulse 1.5s ease-in-out infinite;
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
                    <!-- Loader -->
                    <div id="loader">
                        <div class="spinner"></div>
                        <p>Chargement...</p>
                    </div>
                    <div class="page-header d-flex justify-content-between align-items-center">
                        <h3 class="page-title text-dark">
                            <i class="mdi mdi-office-building"></i> Détail d'une Coopérative
                        </h3>
                        <a href="<?= base_url('ListeCooperative') ?>" class="btn btn-outline-primary">
                            <i class="mdi mdi-arrow-left"></i> Retour à la liste
                        </a>
                    </div>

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
                                            <div class="info-value text-secondary"><?= $rep->GENRE_MEMBRES == 1 ? 'Masculin' : 'Féminin' ?></div>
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

<script>
    // Masquer le loader une fois la page chargée
    window.addEventListener("load", () => {
        document.getElementById("loader").style.display = "none";
    });
</script>