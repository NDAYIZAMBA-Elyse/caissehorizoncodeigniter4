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
                        <h3 class="page-title text-dark"> Liste des présences</h3>
                        <div class="page-title-right">
                            <a href="<?= base_url('presences') ?>" class="btn btn-primary">
                                <i class="ri ri-zoom-in-fill"></i>Feuille de présence
                            </a>
                        </div>
                    </div>

                    <!-- partial -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <!-- FILTRES -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <select name="filterDate" id="filterDate" class="form-control text-secondary">
                                                    <?php foreach($date as $d){ ?>
                                                        <option value="<?= $d['DATE_REUNION']?>"><?= $d['DATE_REUNION']?></option>
                                                    <?php } ?>
                                            </select>
                                        </div>
                                        <div class="ms-auto">
                                            <button type="button" class="btn btn-danger btn-sm" onclick="ExporterPresence()">
                                                <i class="mdi mdi-download"></i> Exporter
                                            </button>
                                        </div>
                                    </div>

                                    <!-- TABLE -->
                                    <div class="">
                                        <table id="mytable" class="table table-responsive table-striped mb-0">
                                            <thead class="bg-secondary text-dark">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Membre&nbsp;du&nbsp;coopérative</th>
                                                    <th>Date&nbsp;de&nbsp;présence</th>
                                                    <th>Type&nbsp;de&nbsp;présence</th>
                                                    <th>Date&nbsp;d'arrivé</th>
                                                    <th>Date&nbsp;d'action</th>
                                                    <th>Statut</th>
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
    let date = document.getElementById('filterDate').value; // récupérer la valeur
    table = $('#mytable').DataTable({
        processing: true,
        serverSide: true,
        destroy: true,
        ajax: {
            url: "<?= base_url('presencesListe/liste') ?>",
            type: "POST",
            data: function(d) {
                d.date = $('#filterDate').val(); // envoyer la date choisie
            }
        },
        order: [[0, 'asc']],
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
    // Charger la liste au démarrage 
    liste(); 
    //Recharger la liste quand la date change 
    $('#filterDate').on('change', function() { 
        liste(); 

    });
});
</script>

<script>
function ExporterPresence() {
    let date = document.getElementById('filterDate').value;
    let url = "<?= base_url('presencesListe/exportPresence') ?>?date=" + date;
    window.open(url, "_blank"); // ouvre le PDF directement
}
</script>



