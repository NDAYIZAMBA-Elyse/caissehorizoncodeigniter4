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
                        <h3 class="page-title text-dark">Paiement d'amandes de <?= $NOM_MEMBRES; ?></h3>
                        <a href="<?= base_url('amandes') ?>" class="btn btn-outline-primary">
                            <i class="mdi mdi-arrow-left"></i> Retour
                        </a>
                    </div>

                    <div class="container mt-4">

                        <!-- Résumé -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="card bg-dark text-white">
                                    <div class="card-body">
                                        <h6>Total amendes</h6>
                                        <p class="fw-bold text-success">
                                            <?= number_format($total_a_payer, 0, ',', ' ') ?> BIF
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-dark text-white">
                                    <div class="card-body">
                                        <h6>Amendes payées</h6>
                                        <p class="fw-bold text-primary">
                                            <?= number_format($total_paye, 0, ',', ' ') ?> BIF
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-dark text-white">
                                    <div class="card-body">
                                        <h6>Reste à payer (global)</h6>
                                        <p class="fw-bold text-danger">
                                            <?= number_format($reste_global, 0, ',', ' ') ?> BIF
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2">
                            <!-- ================= TABLEAU DES AMENDES ================= -->
                            <div class="col-12 col-lg-7">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-header fw-bold text-primary">
                                        <i class="mdi mdi-alert-circle"></i> Détails des amendes
                                    </div>
                                    <div class="card-body p-2 p-md-3">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-striped align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Montant à payer</th>
                                                        <th>Payé</th>
                                                        <th>Reste</th>
                                                        <th>Date</th>
                                                        <th>Statut</th>
                                                        <th>Type&nbsp;d'amande</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (!empty($amandes)): ?>
                                                    <?php foreach ($amandes as $k => $a): ?>
                                                    <tr>
                                                        <td><?= $k+1 ?></td>
                                                        <td><?= number_format($a['MONTANT_A_PAYER'], 0, ',', ' ') ?> BIF
                                                        </td>
                                                        <td><?= number_format($a['MONTANT_PAYER'], 0, ',', ' ') ?> BIF
                                                        </td>
                                                        <td><?= number_format($a['MONTANT_RESTANT'], 0, ',', ' ') ?> BIF
                                                        </td>
                                                        <td><?= date('d/m/Y', strtotime($a['DATE_ACTION'])) ?></td>
                                                        <td>
                                                            <span
                                                                class="badge <?= $a['IS_PAID'] ? 'bg-success' : 'bg-warning' ?>">
                                                                <?= $a['IS_PAID'] ? 'Payé' : 'Non payé' ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <?= $a['TYPE_AMANDE'] == 3 ? 'Retard de paiement intérêt' : ($a['TYPE_AMANDE'] == 4 ? 'Absence de cotisation' : ($a['TYPE_AMANDE'] == 2 ? 'retard a la réunion' : 'Absence a la réunion')) ?>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                    <?php else: ?>
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted">Aucune amende
                                                            enregistrée</td>
                                                    </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ================= FORMULAIRE DE PAIEMENT ================= -->
                            <div class="col-12 col-lg-5">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-header fw-bold text-success">
                                        <i class="mdi mdi-cash"></i> Paiement d’une amende
                                    </div>
                                    <div class="card-body">
                                        <form id="formAmande" method="POST">
                                            <div class="form-group mb-3">
                                                <label class="fw-semibold">Montant à payer</label>
                                                <input type="number" name="montant" id="montant"
                                                    class="form-control form-control-sm" placeholder="Ex : 5000"
                                                    <?= $reste_global == 0 ? 'disabled' : '' ?>>
                                                <span class="text-danger small" id="error_montant"></span>
                                            </div>
                                            <button type="button" class="btn btn-success w-100"
                                                onclick="validerPaiement()" <?= $reste_global == 0 ? 'disabled' : '' ?>>
                                                <i class="mdi mdi-check-circle"></i> Valider paiement
                                            </button>
                                        </form>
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
function validerPaiement() {
    let btn = event.target;
    let btnHtml = btn.innerHTML;

    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Traitement...';
    btn.disabled = true;

    let formData = new FormData(document.getElementById('formAmande'));
    $('.text-danger').text('');

    $.ajax({
        url: "<?= base_url('amandes/payerAmandes/'.$id_membre) ?>",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function(res) {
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
        error: function() {
            toast('Erreur serveur', 'Veuillez réessayer', 'error');
            btn.innerHTML = btnHtml;
            btn.disabled = false;
        }
    });
}
</script>