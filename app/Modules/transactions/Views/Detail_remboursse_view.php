<!DOCTYPE html>
<html lang="en">

<head>
    <?= view('includes/head') ?>
</head>

<body>
    <div class="container-scroller">
        <?= view('includes/menu') ?>

        <div class="container-fluid page-body-wrapper">
            <?= view('includes/topbar') ?>

            <div class="main-panel">
                <div class="content-wrapper bg-secondary">

                    <!-- PAGE HEADER -->
                    <div class="page-header d-flex justify-content-between align-items-center">
                        <h3 class="page-title text-dark">Remboursement de crédit</h3>
                        <a href="<?= base_url('creditListe') ?>" class="btn btn-outline-primary">
                            <i class="mdi mdi-arrow-left"></i> Retour
                        </a>
                    </div>

                    <!-- ================= INFOS CREDIT ================= -->
                    <div class="row">

                        <!-- MEMBRE -->
                        <div class="col-md-4">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">Débiteur</h5>
                                    <p class="mb-1">
                                        <strong>Nom :</strong>
                                        <?= esc($credit['NOM_MEMBRES'].' '.$credit['PRENOM_MEMBRES']) ?>
                                    </p>
                                    <p class="mb-1">
                                        <strong>Téléphone :</strong>
                                        <?= esc($credit['TELEPHONE']) ?>
                                    </p>
                                    <p class="mb-1">
                                        <strong>Coopérative :</strong>
                                        <?= esc($credit['NOM_COOPER']) ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- CREDIT -->
                        <div class="col-md-4">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title text-success">Crédit</h5>
                                    <p class="mb-1">
                                        <strong>Crédit :</strong>
                                        <?= number_format($credit['MONTANT_CREDITE'], 0, ',', ' ') ?> BIF
                                    </p>
                                    <p class="mb-1">
                                        <strong>Intérêt :</strong>
                                        <?= number_format($credit['INTERET_CREDIT'], 0, ',', ' ') ?> BIF
                                    </p>
                                    <p class="mb-0">
                                        <strong>Date crédit :</strong>
                                        <?= date('d/m/Y', strtotime($credit['DATE_CREDITE'])) ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- SITUATION -->
                        <div class="col-md-4">
                            <div class="card shadow-sm border-warning">
                                <div class="card-body">
                                    <h5 class="card-title text-warning">Situation</h5>

                                    <?php
                                        $total_a_payer = $credit['MONTANT_CREDITE'];
                                        $total_paye    = $total_rembourse + $total_interet_paye;
                                        $reste_global  = $total_a_payer + $interet_no_paye;
                                    ?>

                                    <p class="mb-1">
                                        <strong>Rembourssé :</strong>
                                        <?= number_format($total_rembourse, 0, ',', ' ') ?> BIF
                                    </p>
                                    <p class="mb-1">
                                        <strong>Intéret payé :</strong>
                                        <?= number_format($total_interet_paye, 0, ',', ' ') ?> BIF
                                    </p>
                                    <p class="mb-1 <?= $reste_global <= 0 ? 'text-success' : 'text-danger' ?>">
                                        <strong>Reste :</strong>
                                        <?= number_format(max($reste_global,0), 0, ',', ' ') ?> BIF
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ================= FORM + HISTORIQUE ================= -->
                    <div class="row mt-4">

                        <!-- FORM REMBOURSEMENT -->
                        <div class="col-md-6">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">
                                        <i class="mdi mdi-cash-multiple"></i> Nouveau remboursement
                                    </h5>

                                    <form id="valideForm" method="POST">
                                        <div class="form-group mb-3">
                                            <label>Montant à rembourser</label>
                                            <input type="number" name="montant_rembourse" class="form-control" placeholder="Ex : 100000"
                                                <?= $credit_solde ? 'disabled' : '' ?>>
                                                <span class="text-danger" id="error_montant_rembourse"></span>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label>Date de paiement</label>
                                            <input type="date" name="date_paiement" class="form-control" value="<?= date('Y-m-d') ?>"
                                                <?= $credit_solde ? 'disabled' : '' ?>>
                                                <span class="text-danger" id="error_date_paiement"></span>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label>Commentaire</label>
                                            <textarea name="commentaire" class="form-control" rows="2"
                                                    <?= $credit_solde ? 'disabled' : '' ?>></textarea>
                                        </div>

                                        <button type="button" id="btn_valide"
                                                onclick="valideremb()" class="btn btn-success w-100" <?= $credit_solde ? 'disabled' : '' ?>>
                                            <i class="mdi mdi-check-circle"></i> Valider rembourssement
                                        </button>

                                        <?php if ($credit_solde): ?>
                                            <div class="alert alert-success mt-3 text-center">
                                                Crédit totalement rembourssé ✅
                                            </div>
                                        <?php endif; ?>
                                    </form>

                                </div>
                            </div>
                        </div>

                        <!-- HISTORIQUES -->
                        <div class="col-md-6">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">
                                        <i class="mdi mdi-history"></i> Historique des paiements
                                    </h5>
                                    <div class="d-flex mb-3">
                                        <div class="me-3">
                                            <button id="btn-remboursement"
                                                class="btn btn-primary btn-sm active"
                                                type="button">
                                                <i class="mdi mdi-cash-multiple"></i> Remboursements
                                            </button>
                                        </div>

                                        <div class="ml-2">
                                            <button id="btn-interet"
                                                class="btn btn-outline-primary btn-sm"
                                                type="button">
                                                <i class="mdi mdi-percent"></i> Intérêts
                                            </button>
                                        </div>
                                    </div>

                                    <!-- ================= REMBOURSEMENTS ================= -->
                                    <div id="bloc-remboursement">
                                        <table class="table table-sm table-responsive table-striped">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Rembourssé</th>
                                                    <th>Reste</th>
                                                    <th>Date</th>
                                                    <th>Statut</th>
                                                    <th>Fait&nbsp;par</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($remboursements)): ?>
                                                <?php foreach ($remboursements as $k => $r): ?>
                                                <tr>
                                                    <td><?= $k + 1 ?></td>
                                                    <td>
                                                        <?= number_format($r['MONTANT_REMBOURSSE'], 0, ',', ' ') ?> BIF
                                                    </td>
                                                    <td>
                                                        <?= number_format($r['MONTANT_RESTANT'], 0, ',', ' ') ?> BIF
                                                    </td>
                                                    <td>
                                                        <?= date('d/m/Y', strtotime($r['DATE_ACTION'])) ?>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge <?= $r['STATUT_REMBOURSSE'] ? 'bg-success' : 'bg-warning' ?>">
                                                            <?= $r['STATUT_REMBOURSSE'] ? 'Validé' : 'Annulé' ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?= $r['NOM_MEMBRES'].' '.$r['PRENOM_MEMBRES']?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                                <?php else: ?>
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">Aucun remboursement
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- ================= INTÉRÊTS ================= -->
                                    <div id="bloc-interet" style="display:none;">
                                        <table class="table table-sm table-responsive table-striped">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Intérêt à payer</th>
                                                    <th>Payé</th>
                                                    <th>Reste</th>
                                                    <th>Date</th>
                                                    <th>Statut</th>
                                                    <th>Fait&nbsp;par</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($interets)): ?>
                                                <?php foreach ($interets as $k => $i): ?>
                                                <tr>
                                                    <td><?= $k + 1 ?></td>
                                                    <td><?= number_format($i['INTERET_A_PAYER'], 0, ',', ' ') ?> BIF
                                                    </td>
                                                    <td><?= number_format($i['INTERET_PAYER'], 0, ',', ' ') ?> BIF</td>
                                                    <td><?= number_format($i['RESTE_A_PAYER'], 0, ',', ' ') ?> BIF</td>
                                                    <td><?= date('d/m/Y', strtotime($i['DATE_PAIEMENT'])) ?></td>
                                                    <td>
                                                        <span
                                                            class="badge <?= $i['IS_PAID'] ? 'bg-success' : 'bg-warning' ?>">
                                                            <?= $i['IS_PAID'] ? 'Payé' : 'Non payé' ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?= $i['NOM_MEMBRES'].' '.$i['PRENOM_MEMBRES']?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                                <?php else: ?>
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">Aucun intérêt</td>
                                                </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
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
 $(document).ready(function() {

    $('#btn-remboursement').on('click', function() {
        $('#bloc-remboursement').show();
        $('#bloc-interet').hide();

        $(this).addClass('btn-primary active')
            .removeClass('btn-outline-primary');

        $('#btn-interet').removeClass('btn-primary active')
            .addClass('btn-outline-primary');
    });

    $('#btn-interet').on('click', function() {
        $('#bloc-interet').show();
        $('#bloc-remboursement').hide();

        $(this).addClass('btn-primary active')
            .removeClass('btn-outline-primary');

        $('#btn-remboursement').removeClass('btn-primary active')
            .addClass('btn-outline-primary');
    });

});

function valideremb() {
    const btn = $('#btn_valide');
    const btnHtml = btn.html();
    const form = document.getElementById('valideForm');

    // Anti double-clic
    if (btn.prop('disabled')) return;

    // UI: loading
    btn.html('<span class="spinner-border spinner-border-sm"></span> Traitement...')
       .prop('disabled', true);

    // Nettoyer les erreurs
    $('.text-danger').text('');

    const formData = new FormData(form);

    $.ajax({
        url: "<?= base_url('remboursseCrdit/confirmRemboursse/'.$credit['ID_CREDIT']) ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",

        success: function (response) {
            // Succès
            if (response.status === 'success') {
                toast('Succès', response.message, 'success');

                // Reset formulaire
                form.reset();

                // Rafraîchir après une courte pause
                setTimeout(() => {
                    location.reload();
                }, 800);

            } else {
                // Erreurs de validation
                if (response.errors) {
                    Object.keys(response.errors).forEach(function (key) {
                        $('#error_' + key).text(response.errors[key]);
                    });
                } else {
                    // Erreur métier
                    toast('Erreur', response.message ?? 'Erreur inconnue', 'error');
                }
            }

            // Restore bouton
            btn.html(btnHtml).prop('disabled', false);
        },

        error: function () {
            toast('Erreur serveur', 'Veuillez réessayer', 'error');
            btn.html(btnHtml).prop('disabled', false);
        }
    });
}


</script>