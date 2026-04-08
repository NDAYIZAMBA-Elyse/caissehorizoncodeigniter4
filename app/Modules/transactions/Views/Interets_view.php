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
                        <h3 class="page-title text-dark"> Liste des intérêts</h3>
                        <div class="page-title-right">
                            <a href="<?= base_url('credit') ?>" class="btn btn-primary">
                                <i class="ri ri-zoom-in-fill"></i>Nouveau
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
                                                    <th>intérêt&nbsp;à&nbsp;payer</th>
                                                    <th>intérêt&nbsp;payé</th>
                                                    <th>intérêts&nbsp;restant</th>
                                                    <th>Date&nbsp;de&nbsp;paiement</th>
                                                    <th>Etat&nbsp;d'intérêt</th>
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
            url: "<?= base_url('interets/liste') ?>",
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
</script>
