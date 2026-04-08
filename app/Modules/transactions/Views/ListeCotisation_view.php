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
                        <h3 class="page-title text-dark"> Liste des cotisations </h3>
                        <div class="page-title-right">
                            <a href="<?= base_url('epargne') ?>" class="btn btn-primary">
                                <i class="ri ri-zoom-in-fill"></i>Nouveau
                            </a>
                        </div>
                    </div>
                    <!-- ====== CARDS RÉCAPITULATIVES ====== -->
                    <div class="row mb-4">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card shadow-sm">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="text-muted mb-1">Total Cotisations</h6>
                                        <h4 class="text-success fw-bold" id="totalCotisation">0 FBU</h4>
                                    </div>
                                    <div class="icon icon-box-success">
                                        <i class="mdi mdi-cash-multiple fs-2"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card shadow-sm">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="text-muted mb-1">Total Assistance</h6>
                                        <h4 class="text-primary fw-bold" id="totalAssistance">0 FBU</h4>
                                    </div>
                                    <div class="icon icon-box-primary">
                                        <i class="mdi mdi-cash fs-2"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card shadow-sm">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="text-muted mb-1">Total Amendes</h6>
                                        <h4 class="text-warning fw-bold" id="totalAmende">0 FBU</h4>
                                    </div>
                                    <div class="icon icon-box-warning">
                                        <i class="mdi mdi-alert-circle fs-2"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card shadow-sm">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="text-muted mb-1">Montant Remboursé</h6>
                                        <h4 class="text-danger fw-bold" id="totalRembourse">0 FBU</h4>
                                    </div>
                                    <div class="icon icon-box-danger">
                                        <i class="mdi mdi-cash-refund fs-2"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ====== FIN CARDS ====== -->
                    
                    <!-- partial -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <!-- FILTRES -->
                                    <div class="row align-items-end g-3">

                                        <!-- <div class="col-md-3 col-sm-6">
                                            <label class="form-label fw-semibold">Du</label>
                                            <input type="date" class="form-control" onchange="liste();"
                                                max="<?= date('Y-m-d') ?>" name="date1" id="date1" value="<?= date('Y-m-d') ?>">
                                        </div>

                                        <div class="col-md-3 col-sm-6">
                                            <label class="form-label fw-semibold">Au</label>
                                            <input type="date" class="form-control"onchange="liste();"
                                                max="<?= date('Y-m-d') ?>" name="date2" id="date2" value="<?= date('Y-m-d') ?>">
                                        </div> -->
                                        <div class="col-md-3 col-sm-6">
                                            <select name="filterDate" id="filterDate" class="form-control text-secondary">
                                                    <?php foreach($date as $d){ ?>
                                                        <option value="<?= $d['DATE_COTISE']?>"><?= $d['DATE_COTISE']?></option>
                                                    <?php } ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                        </div>

                                        <div class="col-md-3 col-sm-6 d-flex justify-content-md-end">
                                            <button class="btn btn-danger" onclick="exporterHosto()">
                                                <i class="mdi mdi-file-export-outline me-1"></i>
                                                Exporter
                                            </button>
                                        </div>
                                    </div>
                                    <!-- TABLE -->
                                    <div class="">
                                        <table id="mytable" class="table table-responsive table-striped mb-0">
                                            <thead class="bg-secondary text-dark">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Actionnaire</th>
                                                    <th>Montant Cotisé</th>
                                                    <th>Assistance</th>
                                                    <th>Date&nbsp;de&nbsp;cotisation</th>
                                                    <th>Cumul&nbsp;cotisation</th>
                                                    <th>Cumul&nbsp;d'assistance</th>
                                                    <th>Présence</th>
                                                    <th>Fait&nbsp;Par</th>
                                                    <th>Date&nbsp;d'action</th>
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
            url: "<?= base_url('cotisationListe/liste') ?>",
            type: "POST",
            data: function(d) {
                d.filterDate = $('#filterDate').val();
            }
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


// Appel initial si nécessaire
$(document).ready(function() {
    liste();
});
</script>

<script>
function getDataCards() {

    $.ajax({
        url: "<?= base_url('cotisationListe/getDataCards') ?>",
        type: "POST",               // 🔥 IMPORTANT
        dataType: "json",
        data: {
            filterDate: $('#filterDate').val()
        },
        success: function (res) {

            $('#totalCotisation').text(
                Number(res.cotisation).toLocaleString('fr-FR') + ' BIF'
            );

            $('#totalAssistance').text(
                Number(res.assistance).toLocaleString('fr-FR') + ' BIF'
            );

            $('#totalAmende').text(
                Number(res.amende).toLocaleString('fr-FR') + ' BIF'
            );

            $('#totalRembourse').text(
                Number(res.rembourse).toLocaleString('fr-FR') + ' BIF'
            );
        },
        error: function (xhr) {
            console.error('Erreur chargement cards', xhr.responseText);
        }
    });
}

$(document).ready(function () {
    getDataCards();
    liste();

    $('#filterDate').on('change', function () {
        liste();
        getDataCards();   // 🔥 maintenant ça déclenche bien
    });
});
</script>
