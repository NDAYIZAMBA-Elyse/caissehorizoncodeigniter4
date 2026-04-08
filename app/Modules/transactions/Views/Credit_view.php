<!DOCTYPE html>
<html lang="en">

<head>
    <!-- include header -->
    <?= view('includes/head') ?>
</head>

<body>
    <div class="container-scroller">
        <!-- include menu -->
        <?= view('includes/menu') ?>

        <div class="container-fluid page-body-wrapper">
            <!-- include topbar -->
            <?= view('includes/topbar') ?>

            <div class="main-panel">
                <div class="content-wrapper bg-secondary">
                    <div class="page-header">
                        <h3 class="page-title text-dark"> Demande de crédit </h3>
                        <div class="page-title-right">
                            <a href="<?= base_url('creditListe') ?>" class="btn btn-primary"> <i class="ri ri-zoom-in-fill"></i>Liste des crédits
                            </a>
                        </div>
                    </div>

                    <!-- Formulaire -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">

                                <form id="creditForm" method="POST">
                                    <div class="row">

                                        <!-- Membre -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Débiteur  <span class="text-danger">*</span></label>
                                                <select name="MEMBRE_ID" id="MEMBRE_ID" class="form-control text-light">
                                                    <option value="">-- Sélectionner --</option>
                                                    <?php foreach ($membre as $m): ?>
                                                        <option value="<?= $m['ID_MEMBRES'] ?>">
                                                            <?= $m['NOM_MEMBRES'].' '.$m['PRENOM_MEMBRES'] ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="text-danger" id="error_MEMBRE_ID"></span>
                                            </div>
                                        </div>

                                        <!-- Montant crédit -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Montant crédité <span class="text-danger">*</span></label>
                                                <input type="number" name="MONTANT_CREDITE" id="MONTANT_CREDITE"
                                                    class="form-control text-light">
                                                <span class="text-danger" id="error_MONTANT_CREDITE"></span>
                                            </div>
                                        </div>

                                        <!-- Intérêt calculé automatiquement -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Intérêt (5%)</label>
                                                <input type="text" name="INTERET_CREDIT" id="INTERET_CREDIT" value="0" class="form-control text-dark" readonly>
                                            </div>
                                        </div>

                                        <!-- Date -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Date crédit <span class="text-danger">*</span></label>
                                                <input type="date" name="DATE_CREDITE" id="DATE_CREDITE"
                                                    class="form-control text-light" value="<?= date('Y-m-d') ?>">
                                                <span class="text-danger" id="error_DATE_CREDITE"></span>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="d-flex justify-content-end mt-3">
                                        <button type="button" id="btn_send_credit"
                                                onclick="addCredit()"
                                                class="btn btn-success">
                                            Soumettre
                                        </button>
                                    </div>
                                </form>

                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->
                    </div> <!-- end row-->

                </div>
                <!-- content-wrapper ends -->
                <?= view('includes/foot') ?>
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- include script -->
    <?= view('includes/script') ?>
</body>

</html>

<script>
const TAUX_INTERET = <?= $interetAPaye ?>;
// alert(TAUX_INTERET);
$('#MONTANT_CREDITE').on('input', function () {
    let montant = parseFloat($(this).val());

    if (!isNaN(montant) && montant > 0) {
        let interet = montant * TAUX_INTERET;

        $('#INTERET_CREDIT_DISPLAY').val(
            interet.toLocaleString('fr-FR')
        );

        $('#INTERET_CREDIT').val(interet);
    } else {
        $('#INTERET_CREDIT_DISPLAY').val('');
        $('#INTERET_CREDIT').val(0);
    }
});
</script>

<script>
function addCredit() {

    let btn = $('#btn_send_credit');
    let btn_html = btn.html();

    btn.html('<span class="spinner-border spinner-border-sm"></span> Traitement...')
       .prop('disabled', true);

    let formData = new FormData($('#creditForm')[0]);
    $('.text-danger').text('');

    $.ajax({
        url: "<?= base_url('credit/add') ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",

        success: function(response) {
            if (response.status === 'success') {

                toast('Succès', response.message, 'success');

                // 🔥 récupérer le membre sélectionné
                let membreId = $('#MEMBRE_ID').val();

                // 🔥 supprimer ce membre du select
                if (membreId) {
                    $('#MEMBRE_ID option[value="' + membreId + '"]').remove();
                }

                // reset formulaire
                $('#creditForm')[0].reset();

            } else if (response.status === 'error') {
                if (response.errors) {
                    for (const [key, value] of Object.entries(response.errors)) {
                        $(`#error_${key}`).text(value);
                    }
                }
            }

            $('#btn_send_credit').html(btn_html).attr("disabled", false);
        },error: function () {
            toast('Erreur serveur', 'Veuillez réessayer', 'error');
            btn.html(btn_html).prop('disabled', false);
        }
    });
}
</script>
