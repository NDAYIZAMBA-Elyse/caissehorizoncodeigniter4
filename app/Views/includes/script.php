    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="<?= base_url() ?>assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="<?= base_url() ?>assets/js/off-canvas.js"></script>
    <script src="<?= base_url() ?>assets/js/hoverable-collapse.js"></script>
    <script src="<?= base_url() ?>assets/js/misc.js"></script>
    <script src="<?= base_url() ?>assets/js/settings.js"></script>
    <script src="<?= base_url() ?>assets/js/todolist.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <!-- End custom js for this page -->

    <!-- DataTables local JS -->
    
    <script src="<?= base_url() ?>assets/datatables/dataTables.min.js"></script>
    <script src="<?= base_url() ?>assets/datatables/dataTables.bootstrap5.min.js"></script>

    <!-- Plugin js for this page -->
    <script src="<?= base_url() ?>assets/vendors/chart.js/Chart.min.js"></script>
    <!-- End plugin js for this page -->

    <!-- Custom js for this page -->
    <script src="<?= base_url() ?>assets/js/chart.js"></script>
    <!-- End custom js for this page -->

    <!-- Select-->
    <script src="<?= base_url() ?>assets/datatables/dataTables.select.min.js"></script>
    <script src="<?= base_url() ?>assets/sweetalert/sweetalert2.all.min.js"></script>
    <script src="<?= base_url() ?>assets/sweetalert/sweetalerts.min.js"></script>
    <script src="<?= base_url() ?>assets/jquery-toast-plugin/jquery.toast.min.js"></script>
    <script src="<?= base_url() ?>assets/js/jquery-3.7.0.min.js"></script>
    
<script>
    // Fonction pour appeler la route de génération des amendes
    function genererAmendesInterets() {
        fetch("<?= base_url('interets/cron/generer-amendes') ?>")
            .then(response => response.json())
            .then(data => {
                console.log("Résultat :", data.message);
            })
            .catch(error => {
                console.error("Erreur lors de la génération des amendes :", error);
            });
    }
    // Exécuter toutes les 10 secondes
    setInterval(genererAmendesInterets, 10000);

    // Fonction pour appeler la route de génération des amendes
    function genererAmendesCotisations() {
        fetch("<?= base_url('cotisationListe/gener-amend/cotisatio') ?>")
            .then(response => response.json())
            .then(data => {
                console.log("Résultat :", data.message);
            })
            .catch(error => {
                console.error("Erreur lors de la génération des amendes :", error);
            });
    }
    // Exécuter toutes les 10 secondes
    setInterval(genererAmendesCotisations, 10000);

    // Fonction pour appeler la route de génération des amendes
    function genererAmendesAutomatiques() {
        fetch("<?= base_url('presences/genererAmandes') ?>")
            .then(response => response.json())
            .then(data => {
                console.log("Résultat :", data.message);
            })
            .catch(error => {
                console.error("Erreur lors de la génération des amendes :", error);
            });
    }

    // Exécuter toutes les 8 secondes
    setInterval(genererAmendesAutomatiques, 10000);

    // Fonction pour appeler la route de génération des amendes
    function verifyCreditInteret() {
        fetch("<?= base_url('credit/verify-credit-interet') ?>")
            .then(response => response.json())
            .then(data => {
                console.log("Résultat :", data.message);
            })
            .catch(error => {
                console.error("Erreur lors de la génération des amendes :", error);
            });
    }

    // Exécuter toutes les 8 secondes
    setInterval(verifyCreditInteret, 10000);
</script>