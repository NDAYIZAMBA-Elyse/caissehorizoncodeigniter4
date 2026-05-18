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
                        <h3 class="page-title text-dark"> Nouvelle Cotisation </h3>
                        <div class="page-title-right">
                            <a href="<?= base_url('cotisationListe') ?>" class="btn btn-primary"> <i
                                    class="ri ri-zoom-in-fill"></i>Liste des cotisations
                            </a>
                        </div>
                    </div>

                    <!-- Formulaire -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">

                                    <form id="cotisationForm" method="POST">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="MEMBRE_ID">Actionnaire<span
                                                            style="color:red;">*</span></label>
                                                    <select name="MEMBRE_ID" id="MEMBRE_ID"
                                                        class="form-control text-secondary">
                                                        <option value="">-- Sélectionner un membre --</option>
                                                        <?php foreach($membre as $m): ?>
                                                        <option value="<?= $m['ID_MEMBRES'] ?>">
                                                            <?= $m['NOM_MEMBRES'] ?> <?= $m['PRENOM_MEMBRES'] ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <span id="error_MEMBRE_ID" class="text-danger"></span>
                                                </div>
                                            </div>


                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="CUMURE_COTISATION">Cumul Cotisation</label>
                                                    <input type="number" step="0.01" name="CUMURE_COTISATION"
                                                        id="CUMURE_COTISATION" class="form-control text-dark" value="0"
                                                        readonly>
                                                    <span id="error_CUMURE_COTISATION" class="text-danger"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="MONTANT_COTISE">Montant Cotisé<span
                                                            style="color:red;">*</span></label>
                                                    <input type="number" step="0.01" name="MONTANT_COTISE"
                                                        id="MONTANT_COTISE" class="form-control text-secondary">
                                                    <span id="error_MONTANT_COTISE" class="text-danger"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="CUMURE_ASSISTANCE">Cumul Assistance</label>
                                                    <input type="number" step="0.01" name="CUMURE_ASSISTANCE"
                                                        id="CUMURE_ASSISTANCE" class="form-control text-dark" value="0"
                                                        readonly>
                                                    <span id="error_CUMURE_ASSISTANCE" class="text-danger"></span>
                                                </div>
                                            </div>


                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="ASSISATANCE">Assistance<span
                                                            style="color:red;">*</span></label>
                                                    <input type="number" step="0.01" name="ASSISATANCE" id="ASSISATANCE"
                                                        class="form-control text-secondary">
                                                    <span id="error_ASSISATANCE" class="text-danger"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="DATE_COTISE">Date de Cotisation<span
                                                            style="color:red;">*</span></label>
                                                    <input type="date" name="DATE_COTISE" id="DATE_COTISE"
                                                        class="form-control" value="<?= date('2026-04-17')?>">
                                                    <span id="error_DATE_COTISE" class="text-danger"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="PRESENCE_ID">Présence<span
                                                            style="color:red;">*</span></label>
                                                    <select name="PRESENCE_ID" id="PRESENCE_ID"
                                                        class="form-control text-secondary">
                                                        <option value="1">Présent</option>
                                                        <option value="2">Absent</option>
                                                        <option value="3">Justifié</option>
                                                    </select>
                                                    <span id="error_PRESENCE_ID" class="text-danger"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="commentaire">Commentaire</label>
                                                    <textarea type="text" name="COMMENTAIRE" id="COMMENTAIRE"
                                                        class="form-control text-secondary"></textarea>
                                                    <span id="error_COMMENTAIRE" class="text-danger"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end">
                                            <button id="btn_send_cotisation" type="button" onclick="addCotisation()"
                                                class="btn btn-success">Soumette</button>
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
function addCotisation(mode = 'add') {
    let btn_html = $('#btn_send_cotisation').html();

    $('#btn_send_cotisation').html(
        '<i class="spinner-grow spinner-grow-sm me-1" role="status" aria-hidden="true"></i><span>Chargement...</span>'
    ).attr("disabled", true);

    const url = mode === 'add' ? "<?= base_url('epargne/add') ?>" : "<?= base_url('epargne/update') ?>";
    const form = $('#cotisationForm')[0];
    const formData = new FormData(form);

    $('.text-danger').text('');

    $.ajax({
        url: url,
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
                $('#cotisationForm')[0].reset();

            } else if (response.status === 'error') {
                if (response.errors) {
                    for (const [key, value] of Object.entries(response.errors)) {
                        $(`#error_${key}`).text(value);
                    }
                }
            }

            $('#btn_send_cotisation').html(btn_html).attr("disabled", false);
        },

        error: function() {
            toast('Une erreur est survenue lors de l’enregistrement.', '', 'error');
            $('#btn_send_cotisation').html(btn_html).attr("disabled", false);
        }
    });
}


$(document).ready(function() {
    // Quand on change de membre → récupérer ses cumuls
    $('#MEMBRE_ID').on('change', function() {
        const membreId = $(this).val();
        if (membreId) {
            getDataMembre(membreId);
        } else {
            $('#CUMURE_COTISATION').val('');
            $('#CUMURE_ASSISTANCE').val('');
        }
    });

    // Quand on tape un montant cotisé → mettre à jour cumul cotisation
    $('#MONTANT_COTISE').on('input', function() {
        updateCumuls();
    });

    // Quand on tape un montant assistance → mettre à jour cumul assistance
    $('#ASSISATANCE').on('input', function() {
        updateCumuls();
    });
});

// Fonction Ajax pour récupérer cumuls existants
function getDataMembre(membreId) {
    const url = "<?= base_url('epargne/getDataMembre') ?>";

    $.ajax({
        url: url,
        type: "POST",
        data: {
            MEMBRE_ID: membreId
        },
        dataType: "json",
        success: function(response) {
            if (response.status === 'success') {
                // Stocker les cumuls initiaux dans des data attributes
                $('#CUMURE_COTISATION').data('base', parseFloat(response.data.CUMURE_COTISATION) || 0);
                $('#CUMURE_ASSISTANCE').data('base', parseFloat(response.data.CUMURE_ASSISTANCE) || 0);

                // Mettre les valeurs initiales
                $('#CUMURE_COTISATION').val(response.data.CUMURE_COTISATION);
                $('#CUMURE_ASSISTANCE').val(response.data.CUMURE_ASSISTANCE);

                // recalculer si déjà des montants saisis
                updateCumuls();
            } else {
                toast('Erreur', response.message, 'error');
            }
        },
        error: function() {
            toast('Une erreur est survenue lors de la récupération des données.', '', 'error');
        }
    });
}

// Fonction pour recalculer cumuls en temps réel
function updateCumuls() {
    const baseCotisation = parseFloat($('#CUMURE_COTISATION').data('base')) || 0;
    const baseAssistance = parseFloat($('#CUMURE_ASSISTANCE').data('base')) || 0;

    const montantCotise = parseFloat($('#MONTANT_COTISE').val()) || 0;
    const montantAssistance = parseFloat($('#ASSISATANCE').val()) || 0;

    // cumul cotisation = base + nouveau montant cotisé
    $('#CUMURE_COTISATION').val(baseCotisation + montantCotise);

    // cumul assistance = base + nouveau montant assistance
    $('#CUMURE_ASSISTANCE').val(baseAssistance + montantAssistance);
}
</script>
