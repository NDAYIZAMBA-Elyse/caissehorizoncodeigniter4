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
                        <h3 class="page-title text-dark"> Liste des crédits rembourssé</h3>
                        <div class="page-title-right">
                            <a href="#" class="btn btn-danger">
                                <i class="ri ri-zoom-in-fill"></i>Exporter
                            </a>
                        </div>
                    </div>

                    <!-- partial -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <!-- FILTRES -->


                                    <!-- TABLE -->
                                    <div class="">
                                        <table id="mytable" class="table table-responsive table-striped mb-0">
                                            <thead class="bg-secondary text-dark">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Débiteur </th>
                                                    <th>Montant&nbsp;rembourssé</th>
                                                    <th>Montant&nbsp;reste</th>
                                                    <th>Date&nbsp;crédit</th>
                                                    <th>Date&nbsp;d'action</th>
                                                    <th>Nombre</th>
                                                    <th>Etat&nbsp;du&nbsp;crédit</th>
                                                    <th>Emprunteur</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- end row-->

                    <!-- main-panel ends -->
                </div>
                <!-- content-wrapper ends -->
                <?= view('includes/foot') ?>
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- include topbar -->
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
            url: "<?= base_url('remboursse/liste') ?>",
            type: "POST"
        },
        order: [
            [0, 'asc']
        ],
        language: {
            sProcessing: "Traitement...",
            sSearch: "Rechercher&nbsp;:",
            sLengthMenu: "Afficher _MENU_ éléments",
            sInfo: "Affichage de _START_ à _END_ sur _TOTAL_ éléments",
            sInfoEmpty: "Affichage de 0 à 0 sur 0 élément",
            sZeroRecords: "Aucun enregistrement trouvé"
        }
    });

}

$(document).ready(function() {
    liste();
});

function voirDetails(id) {
    $.ajax({
        url: "<?= base_url('remboursse/getDetailRemboursse') ?>/" + id,
        type: "GET",
        dataType: "json",
        success: function(res) {
            if (res.status === 'error') {
                toast('Erreur', res.message, 'error');
                return;
            }

            // Infos crédit
            $('#credit_info').html(`
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        Débiteur #${res.credit.ID_CREDIT} - ${res.credit.NOM_MEMBRES} ${res.credit.PRENOM_MEMBRES}<br>
                        Montant crédité : ${res.TotalRemboursse} BIF | Intérêt : ${res.interets}%
                    </div>
                    <div>
                        <a href="#" class="btn btn-danger">
                            <i class="ri ri-zoom-in-fill"></i> Exporter
                        </a>
                    </div>
                </div>
            `);


            // Remboursements
            let rembHtml = '';
            res.remboursements.forEach((r, i) => {
                rembHtml += `
                    <tr>
                        <td>${i+1}</td>
                        <td>${r.MONTANT_REMBOURSSE} BIF</td>
                        <td>${r.MONTANT_RESTANT} BIF</td>
                        <td>${r.DATE_ACTION}</td>
                        <td>${r.COMMENTAIRE_CREDIT ?? ''}</td>
                        <td>${r.NOM_USER} ${r.PRENOM_USER}</td>
                        <td>${r.STATUT_REMBOURSSE == 1 ? '<span class="badge bg-success">Validé</span>' : '<span class="badge bg-warning">En cours</span>'}</td>
                    </tr>`;
            });
            $('#remboursements_table').html(rembHtml);

            $('#users_modal').modal('show');
        },
        error: function() {
            toast('Erreur serveur', 'Impossible de récupérer les données.', 'error');
        }
    });
}
</script>

<!-- Modal Détails Remboursement -->
<div id="users_modal" class="modal fade" tabindex="-1" data-backdrop="static" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="mdi mdi-cash-multiple"></i> Détails des remboursements
                </h5>
                <button type="button" class="btn-close btn-close-white" data-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <!-- Infos crédit -->
                <div class="mb-3">
                    <h6 class="fw-bold">Informations du crédit</h6>
                    <p id="credit_info" class="mb-2 text-muted"></p>
                </div>

                <!-- Tableau remboursements -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Montant remboursé</th>
                                <th>Reste</th>
                                <th>Date action</th>
                                <th>Commentaire</th>
                                <th>Utilisateur</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody id="remboursements_table"></tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="mdi mdi-close-circle"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- /.modal -->