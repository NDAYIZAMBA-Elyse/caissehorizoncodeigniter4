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
                    <h3 class="page-title text-dark">Paiement d'intérêt</h3>
                    <a href="<?= base_url('interets') ?>" class="btn btn-outline-primary">
                        <i class="mdi mdi-arrow-left"></i> Retour
                    </a>
                </div>

                <!-- ================= FORM + HISTORIQUE ================= -->
                <div class="row mt-4">
                    <div class="container mt-4">
                        <h4 class="mb-3 text-primary">
                            Détails des intérêts du crédit de 
                            <?= $credit_membre['PRENOM_MEMBRES'] . ' ' . $credit_membre['NOM_MEMBRES'] ?>
                        </h4>


                        <!-- Résumé -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="card bg-dark">
                                    <div class="card-body">
                                        <h6>Total intérêts a payés</h6>
                                        <p class="fw-bold text-success">
                                            <?= number_format($total_a_interet_paye, 0, ',', ' ') ?> BIF
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-dark">
                                    <div class="card-body">
                                        <h6>Intérêts payés</h6>
                                        <p class="fw-bold text-primary">
                                            <?= number_format($total_interet_paye, 0, ',', ' ') ?> BIF
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-dark">
                                    <div class="card-body">
                                        <h6>Reste à payer (global)</h6>
                                        <p class="fw-bold text-danger">
                                            <?= number_format($reste_interet, 0, ',', ' ') ?> BIF
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2">

                            <!-- ================= TABLEAU DES INTÉRÊTS ================= -->
                            <div class="col-12 col-lg-7">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-header fw-bold text-primary">
                                        <i class="mdi mdi-history"></i> Historique des intérêts
                                    </div>

                                    <div class="card-body p-2 p-md-3">
                                        <div class="table-responsive"> <!-- scroll mobile -->
                                            <table class="table table-sm table-striped align-middle">
                                                <thead class="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>À payer</th>
                                                    <th>Payé</th>
                                                    <th>Reste</th>
                                                    <th>Date prévue</th>
                                                    <th>Statut</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php if (!empty($interets)): ?>
                                                    <?php foreach ($interets as $k => $i): ?>
                                                        <tr>
                                                            <td><?= $k+1 ?></td>
                                                            <td><?= number_format($i['INTERET_A_PAYER'], 0, ',', ' ') ?> BIF</td>
                                                            <td><?= number_format($i['INTERET_PAYER'], 0, ',', ' ') ?> BIF</td>
                                                            <td><?= number_format($i['RESTE_A_PAYER'], 0, ',', ' ') ?> BIF</td>
                                                            <td><?= date('d/m/Y', strtotime($i['DATE_PAIEMENT'])) ?></td>
                                                            <td>
                                                                <span class="badge <?= $i['IS_PAID'] ? 'bg-success' : 'bg-warning' ?>">
                                                                    <?= $i['IS_PAID'] ? 'Payé' : 'Non payé' ?>
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted">Aucun intérêt enregistré</td>
                                                    </tr>
                                                <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- ================= FORMULAIRE ================= -->
                            <div class="col-12 col-lg-5">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-header fw-bold text-success">
                                        <i class="mdi mdi-percent"></i> Paiement d’un intérêt
                                    </div>

                                    <div class="card-body">
                                        <form id="formInteret" method="POST">
                                            <div class="form-group mb-3">
                                                <label class="fw-semibold">Montant à payer</label>
                                                <input type="number" name="montant" id="montant" 
                                                    class="form-control form-control-sm" placeholder="Ex : 5000"  
                                                    <?= $reste_interet ==0 ? 'disabled' : '' ?>>
                                                <span class="text-danger small" id="error_montant"></span>
                                            </div>

                                            <div class="form-group mb-3">
                                                <label class="fw-semibold">Date de paiement</label>
                                                <input type="date" name="date_paiement" 
                                                    class="form-control form-control-sm"
                                                    value="<?= date('Y-m-d') ?>"
                                                     <?= $reste_interet ==0 ? 'disabled' : '' ?>>
                                                <span class="text-danger small" id="error_date_paiement"></span>
                                            </div>

                                            <div class="form-group mb-3">
                                                <label class="fw-semibold">Commentaire</label>
                                                <textarea name="commentaire" rows="2"
                                                        class="form-control form-control-sm"  
                                                        <?= $reste_interet ==0 ? 'disabled' : '' ?>></textarea>
                                            </div>

                                            <button type="button" class="btn btn-success w-100" onclick="validerInteret()" 
                                            <?= $reste_interet ==0 ? 'disabled' : '' ?>>
                                                <i class="mdi mdi-check-circle"></i> Valider paiement
                                            </button>
                                        </form>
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

function validerInteret() {

    let btn = event.target;
    let btnHtml = btn.innerHTML;

    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Traitement...';
    btn.disabled = true;

    let formData = new FormData(document.getElementById('formInteret'));
    $('.text-danger').text('');

    $.ajax({
        url: "<?= base_url('interets/payerInteret/'.$id_credit )?>",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",

        success: function (res) {

            if (res.status === 'success') {
                toast('Succès', res.message, 'success');
                setTimeout(() => location.reload(), 800);
            } else {

                if (res.errors) {
                    for (const [key, value] of Object.entries(res.errors)) {
                        $('#error_' + key).text(value);
                    }
                } else {
                    toast('Erreur', res.message, 'error');
                }
            }

            btn.innerHTML = btnHtml;
            btn.disabled = false;
        },

        error: function () {
            toast('Erreur serveur', 'Veuillez réessayer', 'error');
            btn.innerHTML = btnHtml;
            btn.disabled = false;
        }
    });
}

</script>

