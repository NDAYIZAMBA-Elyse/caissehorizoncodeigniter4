<!-- partial:partials/_sidebar.html -->
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
        <a class="sidebar-brand brand-logo" href="<?= base_url('dashboard')?>">
            <img src="<?= base_url('assets/images/LogoHorizon.png')?>" alt="logo" /></a>
        <a class="sidebar-brand brand-logo-mini" href="<?= base_url('dashboard')?>">
            <img src="<?= base_url('assets/images/iconHorizon.png')?>" alt="logo" /></a>
    </div>
    <ul class="nav">
        <li class="nav-item profile">
            <div class="profile-desc">
                <?php
                    $session = session(); 
                    $db = \Config\Database::connect();
                    if($session->get('user_id') != 1){

                    // Récupérer la coopérative
                    $coop = $db->query("SELECT * FROM cooperatives WHERE ID_COOPERATIVE = ?", [$session->get('coop_id')])
                            ->getRowArray();

                    $fullname = esc($session->get('prenom'))." ".esc($session->get('nom'));

                    // Vérifier le logo
                    $logo_coop = (!empty($coop['LOGO_CAMPANY']) && file_exists(FCPATH . $coop['LOGO_CAMPANY']))
                        ? $coop['LOGO_CAMPANY']
                        : 'assets/images/societe.jpg';
                ?>
                <div class="profile-pic">
                    <div class="count-indicator">
                        <img class="img-xs rounded-circle" src="<?= base_url($logo_coop) ?>" alt="">
                    </div>
                    <div class="profile-name">
                        <h5 class="mb-0 font-weight-normal"><?= esc($coop['NOM_COOPER']) ?></h5>
                        <span><?= esc($coop['EMAIL_COOPER']) ?></span>
                    </div>
                </div>
                <a href="#" id="profile-dropdown" data-toggle="dropdown"><i class="mdi mdi-dots-vertical"></i></a>

                <?php } ?>
                <div class="dropdown-menu dropdown-menu-right sidebar-dropdown preview-list"
                    aria-labelledby="profile-dropdown">
                    <a href="<?= base_url('ListeCooperative/Detail_cooperative/'.$session->get('coop_id')) ?>" class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <div class="preview-icon bg-dark rounded-circle">
                                <i class="mdi mdi-settings text-primary"></i>
                            </div>
                        </div>
                        <div class="preview-item-content">
                            <p class="preview-subject ellipsis mb-1 text-small">Account settings</p>
                        </div>
                    </a>

                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <div class="preview-icon bg-dark rounded-circle">
                                <i class="mdi mdi-onepassword  text-info"></i>
                            </div>
                        </div>
                        <div class="preview-item-content">
                            <p class="preview-subject ellipsis mb-1 text-small">Change Password</p>
                        </div>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <div class="preview-icon bg-dark rounded-circle">
                                <i class="mdi mdi-calendar-today text-success"></i>
                            </div>
                        </div>
                        <div class="preview-item-content">
                            <p class="preview-subject ellipsis mb-1 text-small">To-do list</p>
                        </div>
                    </a>
                </div>
            </div>
        </li>
        <li class="nav-item nav-category">
            <span class="nav-link">Navigation</span>
        </li>

        <!-- Dashboard -->
        <li class="nav-item menu-items">
            <a class="nav-link" href="<?= base_url('dashboard')?>">
                <span class="menu-icon"><i class="mdi mdi-view-dashboard"></i></span>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>

        <!-- Administrations -->
        <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-administration" aria-expanded="false"
                aria-controls="ui-administration">
                <span class="menu-icon"><i class="mdi mdi-account-group"></i></span>
                <span class="menu-title">Administrations</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-administration">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('membres')?>">Les membres</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('roles')?>">Roles</a></li>
                </ul>
            </div>
        </li>

        <!-- Transactions -->
        <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-Transactions" aria-expanded="false"
                aria-controls="ui-Transactions">
                <span class="menu-icon"><i class="mdi mdi-swap-horizontal"></i></span>
                <span class="menu-title">Transactions</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-Transactions">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('epargne')?>"><span class="menu-icon"><i
                                    class="mdi mdi-cash-multiple"></i></span>Cotisations</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('credit')?>"><span class="menu-icon"><i
                                    class="mdi mdi-bank"></i></span>Crédits</a></li>
                </ul>
            </div>
        </li>

        <!-- Paiements -->
        <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-paiements" aria-expanded="false"
                aria-controls="ui-paiements">
                <span class="menu-icon"><i class="mdi mdi-cash-refund text-success"></i></span>
                <span class="menu-title">Gérer les paiements</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-paiements">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('remboursse')?>"><span
                                class="menu-icon"><i
                                    class="mdi mdi-cash-refund text-success"></i></span>Remboursements</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('interets')?>"><span
                                class="menu-icon"><i class="mdi mdi-percent text-primary"></i></span>Intérêts</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('amandes')?>"><span class="menu-icon"><i
                                    class="mdi mdi-alert-circle-outline text-warning"></i></span>Amandes</a></li>
                </ul>
            </div>
        </li>

        <!-- Sorties -->
        <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-sorties" aria-expanded="false"
                aria-controls="ui-sorties">
                <span class="menu-icon"><i class="mdi mdi-wallet"></i></span>
                <span class="menu-title">Gestion des sorties</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-sorties">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('depenses')?>">
                            <span class="menu-icon"><i class="mdi mdi-cash-multiple"></i></span>
                            Dépenses
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- Présences -->
        <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-presence" aria-expanded="false"
                aria-controls="ui-presence">
                <span class="menu-icon"><i class="mdi mdi-calendar-check"></i></span>
                <span class="menu-title">Gérer les présences</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-presence">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('presences')?>"><span
                                class="menu-icon"><i class="mdi mdi-check"></i></span>Présence</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('presencesListe')?>"><span
                                class="menu-icon"><i class="mdi mdi-calendar"></i></span>Liste des présences</a></li>
                </ul>
            </div>
        </li>

        <!-- Coopérative -->
        <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-cooperative" aria-expanded="false"
                aria-controls="ui-cooperative">
                <span class="menu-icon"><i class="mdi mdi-office-building"></i></span>
                <span class="menu-title">Gérer les sociétés</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-cooperative">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('cooperative')?>"><span class="menu-icon">
                                <i class="mdi mdi-office-building"></i></span>
                            Coopératives
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('ListeCooperative')?>"><span class="menu-icon">
                                <i class="mdi mdi-office-building"></i></span>
                            Liste des coopératives
                        </a>
                    </li>
                </ul>
            </div>
        </li>


        <!-- Déconnexion -->
        <li class="nav-item menu-items">
            <a class="nav-link" href="<?= base_url('/')?>">
                <span class="menu-icon"><i class="mdi mdi-logout text-danger"></i></span>
                <span class="menu-title">Déconnexion</span>
            </a>
        </li>
    </ul>
</nav>
<!-- partial -->