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
                        <h3 class="page-title text-dark"> Liste des amandes </h3>
                        <div class="page-title-right">
                            <a href="<?= base_url('credit') ?>" class="btn btn-primary">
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
                                        <h6 class="text-muted mb-1">Total d'amandes</h6>
                                        <h4 class="text-success fw-bold" id="totalAmande">0 FBU</h4>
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
                                        <h6 class="text-muted mb-1">Amandes cotisation</h6>
                                        <h4 class="text-primary fw-bold" id="amandeCotisation">0 FBU</h4>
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
                                        <h6 class="text-muted mb-1">Amendes d'interets</h6>
                                        <h4 class="text-warning fw-bold" id="amandeInteret">0 FBU</h4>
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
                                        <h6 class="text-muted mb-1">Amandes presences</h6>
                                        <h4 class="text-danger fw-bold" id="amandePresence">0 FBU</h4>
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
                                    <div class="row align-items-end">

                                        <!-- FILTRES DATE -->
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-sm-4 mb-2">
                                                    <label>DU</label>
                                                    <input type="date" class="form-control" max="<?= date('Y-m-d') ?>"
                                                        onchange="liste();validedate()" name="date1" id="date1"
                                                        value="<?= date('Y-m-d') ?>">
                                                </div>

                                                <div class="col-sm-4 mb-2">
                                                    <label>AU</label>
                                                    <input type="date" class="form-control" max="<?= date('Y-m-d') ?>"
                                                        onchange="liste();validedate()" name="date2" id="date2"
                                                        value="<?= date('Y-m-d') ?>">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Onglets (placés à droite) -->
                                        <div class="col-md-6 d-flex justify-content-end">
                                            <ul class="nav nav-tabs">
                                                <li class="nav-item">
                                                    <a class="nav-link active" data-bs-toggle="tab" role="tab"
                                                        href="javascript:void(0);" aria-selected="true" id="tab_cotisation"
                                                        onclick="showFactures(4)">
                                                        Cotisations</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                        href="javascript:void(0);" aria-selected="false" id="tab_interet"
                                                        onclick="showFactures(3)">Interets</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                        href="javascript:void(0);" aria-selected="false" id="tab_presence"
                                                        onclick="showFactures(2)">Presences</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <!-- TABLE -->
                                    <div class="table-responsive">
                                        <table id="mytable" class="table w-100 table-striped mb-0">
                                            <thead class="bg-secondary text-dark">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Débiteur</th>
                                                    <th>Montant&nbsp;a&nbsp;payé</th>
                                                    <th>Montant&nbsp;payé</th>
                                                    <th>Montant&nbsp;resté</th>
                                                    <th>Date&nbsp;crédit</th>
                                                    <th>Date&nbsp;action</th>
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

function liste(statut) {
    console.log('Statut: ' + statut);

    date1 = document.getElementById('date1').value;
    date2 = document.getElementById('date2').value;
    // alert(statut);
    table = $('#mytable').DataTable({
        processing: true,
        serverSide: true,
        destroy: true,
        ajax: {
            url: "<?= base_url('amandes/liste') ?>",
            type: "POST",
            data: {
                date1: date1,
                date2: date2,
                statut: statut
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

$(document).ready(function() {
    liste();
    showFactures(4)
    getDataCards();

    $('#date1').on('change', function () {
        liste();
        getDataCards();   // 🔥 maintenant ça déclenche bien
    });
});

function showFactures(newStatut) {
    var statut = newStatut;
    // alert('Statut sélectionné: ' + statut); // Affiche le statut sélectionné pour vérification
    // Onglets actifs
    $('#tab_cotisation, #tab_interet, #tab_presence').removeClass('active');

    // Motif colonne : on ne change plus le display, on cache seulement le contenu
    if (statut === 4) {
        $('#tab_cotisation').addClass('active');
    } else if (statut === 3) {
        $('#tab_interet').addClass('active');
    } else if (statut === 2) {
        $('#tab_presence').addClass('active');
    }

    // Reset DataTable
    if ($.fn.DataTable.isDataTable('#mytable')) {
        $('#mytable').DataTable().clear().destroy();
    }

    liste(statut); // recharge les données
}

function validedate() {
    var date1Input = document.getElementById("date1");
    var date2Input = document.getElementById("date2");

    var date1 = new Date(date1Input.value);
    var date2 = new Date(date2Input.value);

    if (date1Input.value === "") {
        alert("Veuillez sélectionner une date de début!");
        date2Input.value = "";
        date2Input.disabled = true;
    } else {
        date2Input.disabled = false;

        if (date2Input.value !== "" && date2 < date1) {
            alert("La date de fin doit être supérieure à la date du début");
            date2Input.value = "";
        }

        var minDate = new Date(date1);
        if (minDate < date2) {
            minDate = date1;
        }
        var minDateString = minDate.toISOString().split('T')[0];
        date2Input.setAttribute("min", minDateString);
    }
}

function getDataCards() {
    date1 = document.getElementById('date1').value;
    date2 = document.getElementById('date2').value;
    $.ajax({
        url: "<?= base_url('amandes/getDataCards') ?>",
        type: "POST",
        dataType: "json",
        data: {
                date1: date1,
                date2: date2
            },
        success: function (res) {
            // Total global des amendes (somme des 3 types)
            $('#totalAmande').text(
                Number(res.amende_cotisation + res.amende_interet + res.amende_presence)
                    .toLocaleString('fr-FR') + ' BIF'
            );

            // Amendes par type
            $('#amandeCotisation').text(
                Number(res.amende_cotisation).toLocaleString('fr-FR') + ' BIF'
            );

            $('#amandeInteret').text(
                Number(res.amende_interet).toLocaleString('fr-FR') + ' BIF'
            );

            $('#amandePresence').text(
                Number(res.amende_presence).toLocaleString('fr-FR') + ' BIF'
            );
        },
        error: function (xhr) {
            console.error('Erreur chargement cards', xhr.responseText);
        }
    });
}

</script>