<!DOCTYPE html>
<html lang="fr">

<head>
    <?= view('includes/head') ?>
    <style>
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
                <!-- Loader -->
                    <div id="loader">
                        <div class="spinner"></div>
                        <p>Chargement...</p>
                    </div>
                <div class="content-wrapper bg-secondary">
                    <div class="page-header">
                        <h3 class="page-title text-dark">
                            <i class="mdi mdi-cash-multiple"></i> Gestion des Dépenses
                        </h3>
                        <div class="page-title-right">
                            <a href="javascript:void(0);" onclick="addDepense()" class="btn btn-primary">
                                <i class="mdi mdi-plus-circle"></i> Nouvelle Dépense
                            </a>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title mb-0">Total Dépenses</h6>
                                            <h3 class="mb-0" id="totalDepenses">0 FBU</h3>
                                        </div>
                                        <i class="mdi mdi-cash-remove mdi-48px"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title mb-0">Assistance</h6>
                                            <h3 class="mb-0" id="totalAssistance">0 FBU</h3>
                                        </div>
                                        <i class="mdi mdi-hand-heart mdi-48px"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title mb-0">Autres Dépenses</h6>
                                            <h3 class="mb-0" id="totalAutres">0 FBU</h3>
                                        </div>
                                        <!-- <i class="mdi mdi-wallet mdi-48px"></i> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="">
                                        <table id="mytable" class="table table-striped table-responsive mb-0">
                                            <thead>
                                                <tr class="bg-secondary">
                                                    <th>#</th>
                                                    <th>Date</th>
                                                    <th>Montant</th>
                                                    <th>Type</th>
                                                    <th>Bénéficiaire</th>
                                                    <th>Motif</th>
                                                    <th>Fait par</th>
                                                    <th>Statut</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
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
let table;
let mode = 'add';

function liste() {
    table = $('#mytable').DataTable({
        processing: true,
        serverSide: true,
        destroy: true,
        ajax: {
            url: "<?= base_url('depenses/liste') ?>",
            type: "POST"
        },
        order: [[1, 'desc']],
        language: {
            sProcessing: "Traitement...",
            sSearch: "Rechercher&nbsp;:",
            sLengthMenu: "Afficher _MENU_ éléments",
            sInfo: "Affichage de _START_ à _END_ sur _TOTAL_ éléments",
            sInfoEmpty: "Affichage de 0 à 0 sur 0 élément",
            sZeroRecords: "Aucun enregistrement trouvé"
        }
    });

    // Charger les statistiques
    chargerStatistiques();
}

$(document).ready(function() {
    liste();
});

function chargerStatistiques() {
    $.ajax({
        url: "<?= base_url('depenses/statistiques') ?>",
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.status) {
                const stats = response.data;
                $('#totalDepenses').text(formatMontant(stats.total || 0) + ' FBU');
                $('#totalAssistance').text(formatMontant(stats.total_assistance || 0) + ' FBU');
                $('#totalAutres').text(formatMontant(stats.total_autres || 0) + ' FBU');
            }
        }
    });
}

function formatMontant(montant) {
    return parseFloat(montant).toLocaleString('fr-FR');
}

function addDepense() {
    mode = 'add';
    $('#depense_form')[0].reset();
    $('#id_depense').val('');
    $('.text-danger').html('');
    $('#divMembre').hide();
    $('#id_membre').prop('required', false);
    $('#depense_modal').modal('show');
    $('.modal-title1').text('Nouvelle Dépense');
    $('#btn_save_depense .btn-text').text('Enregistrer');
}

function saveDepense() {
    let btn_html = $('#btn_save_depense').html();

    $('#btn_save_depense').html(
        '<i class="spinner-grow spinner-grow-sm me-1" role="status" aria-hidden="true"></i><span>Traitement...</span>'
    ).attr("disabled", true);

    const url = mode === 'add' ? "<?= base_url('depenses/add') ?>" : "<?= base_url('depenses/update') ?>";
    const form = $('#depense_form')[0];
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
                $('#depense_modal').modal('hide');
                toast('Succès', response.message, 'success');
                $('#btn_save_depense').html(btn_html).attr("disabled", false);
                
                if (typeof table !== 'undefined') {
                    table.ajax.reload();
                }
                chargerStatistiques();
            } else if (response.status === 'error') {
                if (response.errors) {
                    for (const [key, value] of Object.entries(response.errors)) {
                        $(`#error_${key}`).text(value);
                    }
                }
                $('#btn_save_depense').html(btn_html).attr("disabled", false);
            }
        },
        error: function() {
            toast('Erreur', 'Une erreur est survenue', 'error');
            $('#btn_save_depense').html(btn_html).attr("disabled", false);
        }
    });
}

function edit_depense(id) {
    mode = 'update';
    $.ajax({
        url: "<?= base_url('depenses/getOne') ?>/" + id,
        type: "GET",
        success: function(depense) {
            if (depense.status === 'error') {
                toast('Erreur', depense.message, 'error');
                return;
            }

            $('#id_depense').val(depense.ID_DEPENSE);
            $('#date_depense').val(depense.DATE_DEPENSE);
            $('#montant_depense').val(depense.MONTANT_DEPENSE);
            $('#is_assistance').val(depense.IS_ASSISTANCE).trigger('change');
            $('#id_membre').val(depense.ID_MEMBRE);
            $('#motif_depense').val(depense.MOTIF_DEPENSE);
            $('#statut').val(depense.STATUT);

            $('.text-danger').html('');
            $('#depense_modal').modal('show');
            $('.modal-title1').text('Modifier la Dépense');
            $('#btn_save_depense .btn-text').text('Modifier');
        },
        error: function() {
            toast('Erreur serveur', 'Impossible de récupérer les données.', 'error');
        }
    });
}

function changerStatut(id, statut) {
    Swal.fire({
        title: '<span style="color:black">Confirmer le changement du statut</span>',
        html: statut == 1 ? '<span style="color:black">Souhaitez-vous vraiment désactiver cette dépense ?</span>'
                          : '<span style="color:black">Souhaitez-vous vraiment activer cette dépense ?</span>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oui, continuer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "<?= base_url('depenses/changerStatut') ?>",
                type: 'POST',
                data: {
                    depense_id: id,
                    statut: statut
                },
                dataType: 'json',
                success: function(response) {
                    Swal.fire({
                        icon: response.status ? 'success' : 'error',
                        title: response.status ? '<span style="color:black">Succès</span>' : '<span style="color:black">Erreur</span>',
                        html: "<span style='color:black'>" + response.message + "</span>",
                        timer: 2000,
                        showConfirmButton: false
                    });

                    if (response.status) {
                        table.ajax.reload(null, false);
                        chargerStatistiques();
                        toast('Succès', response.message, 'success');
                    }
                },
                error: function() {
                    toast('Erreur serveur', 'Veuillez réessayer plus tard.', 'error');
                }
            });
        }
    });
}

// Afficher/Masquer le champ membre selon le type
$(document).on('change', '#is_assistance', function() {
    if($(this).val() == '1') {
        $('#divMembre').show();
        $('#id_membre').prop('required', true);
    } else {
        $('#divMembre').hide();
        $('#id_membre').prop('required', false).val('');
    }
});
</script>

<!-- Modal Dépense -->
<div id="depense_modal" class="modal fade" data-backdrop="static" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-smd">
        <form method="POST" enctype="multipart/form-data" id="depense_form">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title1">Dépense</h4>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-hidden="true"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_depense" id="id_depense">
                    
                    <div class="row">
                        <div class="form-group col-md-6">
                            <div class="mb-3">
                                <label for="date_depense" class="form-label">Date de la dépense <span style="color: red;">*</span></label>
                                <input type="date" id="date_depense" name="date_depense" class="form-control text-secondary" required>
                                <span class="text-danger" id="error_date_depense"></span>
                            </div>
                        </div>

                        <div class="form-group col-md-6">
                            <div class="mb-3">
                                <label for="montant_depense" class="form-label">Montant (FBU) <span style="color: red;">*</span></label>
                                <input type="number" id="montant_depense" name="montant_depense" class="form-control text-secondary" 
                                    placeholder="Ex: 50000" min="0" required>
                                <span class="text-danger" id="error_montant_depense"></span>
                            </div>
                        </div>

                        <div class="form-group col-md-6">
                            <div class="mb-3">
                                <label for="is_assistance" class="form-label">Type de dépense <span style="color: red;">*</span></label>
                                <select id="is_assistance" name="is_assistance" class="form-control text-secondary" required>
                                    <option value="">-- Sélectionner --</option>
                                    <option value="1">Assistance</option>
                                    <option value="0">Dépense Normale</option>
                                </select>
                                <span class="text-danger" id="error_is_assistance"></span>
                            </div>
                        </div>

                        <div class="form-group col-md-6" id="divMembre" style="display:none;">
                            <div class="mb-3">
                                <label for="id_membre" class="form-label">Bénéficiaire (Membre)</label>
                                <select id="id_membre" name="id_membre" class="form-control text-secondary">
                                    <option value="">-- Sélectionner un membre --</option>
                                    <?php if(isset($membres) && !empty($membres)): ?>
                                        <?php foreach($membres as $membre): ?>
                                            <option value="<?= $membre['ID_MEMBRES'] ?>">
                                                <?= esc($membre['NOM_MEMBRES']) ?> <?= esc($membre['PRENOM_MEMBRES']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <span class="text-danger" id="error_id_membre"></span>
                            </div>
                        </div>

                        <div class="form-group col-md-12">
                            <div class="mb-3">
                                <label for="motif_depense" class="form-label">Motif de la dépense <span style="color: red;">*</span></label>
                                <textarea id="motif_depense" name="motif_depense" class="form-control text-secondary" rows="3" 
                                    placeholder="Décrivez le motif de cette dépense..." required></textarea>
                                <span class="text-danger" id="error_motif_depense"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Fermer</button>
                    <button type="button" id="btn_save_depense" class="btn btn-primary" onclick="saveDepense()">
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        <span class="btn-text">Enregistrer</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>


<script>
    // Masquer le loader une fois la page chargée
    window.addEventListener("load", () => {
        document.getElementById("loader").style.display = "none";
    });
</script>