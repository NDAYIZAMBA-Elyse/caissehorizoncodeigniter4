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
                        <h3 class="page-title text-dark"> Membres de l'association </h3>
                        <div class="page-title-right">
                                    <a href="javascript:void(0);" onclick="addUsers()" class="btn btn-primary">
                                        <i class="ri ri-zoom-in-fill"></i>Nouveau
                                    </a>
                                </div>
                    </div>
                    <!-- partial -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                
                                    <div class="">
                                        <table id="mytable" class="table table-striped table-responsive mb-0">
                                            <thead>
                                                <tr class="bg-secondary">
                                                    <th>#</th>
                                                    <th>Utilisateur</th>
                                                    <th>Username</th>
                                                    <th>Email</th>
                                                    <th>Téléphone</th>
                                                    <th>Rôle</th>
                                                    <th>Statut</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                        </table>

                                    </div>

                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->
                    </div> <!-- end row-->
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
            url: "<?= base_url('membres/liste') ?>",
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


// Appel initial si nécessaire
$(document).ready(function() {
    liste();
});

function addUsers() {
    mode = 'add';
    $('#users_form')[0].reset();
    $('#id_users').val('');
    $('.text-danger').html('');
    $('#users_modal').modal('show');
    $('.modal-title1').text('Création d\'un nouveau membre');
    $('#btn_save_user .btn-text').text('Créer un membre');
}

function saveUsers() {
    let btn_html = $('#btn_save_user').html();

    // Spinner + disable bouton
    $('#btn_save_user').html(
        '<i class="spinner-grow spinner-grow-sm me-1" role="status" aria-hidden="true"></i><span>Traitement...</span>'
    ).attr("disabled", true);

    const url = mode === 'add' ? "<?= base_url('membres/add') ?>" : "<?= base_url('membres/update') ?>";
    const form = $('#users_form')[0];
    const formData = new FormData(form);

    // Nettoyer les erreurs avant nouvel envoi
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
                $('#users_modal').modal('hide');
                toast('Succès', response.message, 'success');

                // Reset bouton
                $('#btn_save_user').html(btn_html).attr("disabled", false);

                // Rafraîchir DataTable
                if (typeof table !== 'undefined') {
                    table.ajax.reload();
                }
            } else if (response.status === 'error') {
                // Afficher les erreurs sous les champs
                if (response.errors) {
                    for (const [key, value] of Object.entries(response.errors)) {
                        $(`#error_${key}`).text(value);
                    }
                }

                // Reset bouton
                $('#btn_save_user').html(btn_html).attr("disabled", false);
            }
        },
        error: function() {
            toast('Une erreur est survenue lors de l’enregistrement de l’utilisateur.', '', 'error');
            $('#btn_save_user').html(btn_html).attr("disabled", false);
        }
    });
}

</script>

<!-- Standard modal for User Management -->
<div id="users_modal" class="modal fade" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="standard-modalLabel" aria-hidden="true">
    <!-- ⚡ Agrandi le modal -->
    <div class="modal-dialog modal-lg"> <!-- ou modal-lg -->
        <form method="POST" enctype="multipart/form-data" id="users_form">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title1">Utilisateurs</h4>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-hidden="true"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_users" id="id_users">
                    <div class="row">
                        <!-- tes champs restent identiques -->
                        <div class="form-group col-md-4">
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom <span style="color: red;">*</span></label>
                                <input type="text" id="nom" name="nom" class="form-control text-secondary" placeholder="Ex:NIYONKURU"
                                    required>
                                <span class="text-danger" id="error_nom"></span>
                            </div>
                        </div>
                        <div class="form-group col-md-4">
                            <div class="mb-3">
                                <label for="prenom" class="form-label">Prénom <span style="color: red;">*</span></label>
                                <input type="text" id="prenom" name="prenom" class="form-control text-secondary" placeholder="Ex:Jean"
                                    required>
                                <span class="text-danger" id="error_prenom"></span>
                            </div>
                        </div>
                        <div class="form-group col-md-4">
                            <div class="mb-3">
                                <label for="genre" class="form-label">Genre <span style="color: red;">*</span></label>
                                <select id="genre" name="genre" class="form-control text-secondary" required>
                                    <option value="">--Choisir--</option>
                                    <option value="1">Masculin</option>
                                    <option value="2">Féminin</option>
                                </select>
                                <span class="text-danger" id="error_genre"></span>
                            </div>
                        </div>
                        <div class="form-group col-md-4">
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail <span style="color: red;">*</span></label>
                                <input type="email" id="email" name="email" class="form-control text-secondary"
                                    placeholder="Ex: abc@gmail.com" required>
                                <span class="text-danger" id="error_email"></span>
                            </div>
                        </div>
                        <div class="form-group col-md-4">
                            <div class="mb-3">
                                <label for="telephone" class="form-label">Téléphone <span style="color: red;">*</span></label>
                                <input type="number" id="telephone" name="telephone" class="form-control text-secondary"
                                    placeholder="Ex:+257 79000000" required>
                                <span class="text-danger" id="error_telephone"></span>
                            </div>
                        </div>
                        <div class="form-group col-md-4">
                            <div class="mb-3">
                                <label for="roles" class="form-label">Role <span style="color: red;">*</span></label>
                                <select id="roles" name="roles" class="form-control text-secondary" required>
                                    <option value="">--Choisir--</option>
                                    <?php foreach($roles as $value){ ?>
                                        <option value="<?= $value['ID_ROLES']?>"><?= $value['DESCRIPTION_ROLE']?></option>
                                   <?php } ?>
                                </select>
                                <span class="text-danger" id="error_roles"></span>
                            </div>
                        </div>
                        <div class="form-group col-md-4">
                            <div class="mb-3">
                                <label for="photo" class="form-label">Image</label>
                                <input type="file" id="photo" name="photo" class="form-control text-secondary">
                                <span class="text-danger" id="error_photo"></span>
                            </div>
                        </div>
                        <!-- Type d'identité -->
                        <div class="form-group col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Type d'identité <span class="text-danger">*</span></label>
                                <select name="type_identite" id="type_identite" class="form-control text-secondary" required>
                                    <option value="">-- Choisir --</option>
                                    <option value="1">Carte Nationale d'identité</option>
                                    <option value="2">Passeport</option>
                                    <option value="3">Permis de conduire</option>
                                </select>
                                <span class="text-danger" id="error_type_identite"></span>
                            </div>
                        </div>

                        <!-- Numéro identité -->
                        <div class="form-group col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Numéro d'identité <span class="text-danger">*</span></label>
                                <input type="text" name="numero_identite" id="numero_identite" class="form-control text-secondary"
                                    placeholder="Ex: 119990012345" required>
                                <span class="text-danger" id="error_numero_identite"></span>
                            </div>
                        </div>

                        <!-- Date naissance -->
                        <div class="form-group col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Date de naissance</label>
                                <input type="date" name="date_naissance" id="date_naissance" class="form-control text-secondary">
                            </div>
                        </div>

                        <!-- Lieu naissance -->
                        <div class="form-group col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Lieu de naissance</label>
                                <input type="text" name="lieu_naissance" id="lieu_naissance" class="form-control text-secondary">
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <div class="mb-3">
                                <label for="reference" class="form-label">Membre de référence <span style="color: red;">*</span></label>
                                <select id="reference" name="reference" class="form-control text-secondary" required>
                                    <option value="">--Choisir--</option>
                                    <?php foreach($membre as $value){ ?>
                                        <option value="<?= $value['ID_MEMBRES'] ?>"><?= $value['NOM_MEMBRES'].' '.$value['PRENOM_MEMBRES'] ?></option>
                                    <?php } ?>
                                </select>
                                <span class="text-danger" id="error_reference"></span>
                            </div>
                        </div>
                        <!-- Adresse -->
                        <div class="form-group col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Adresse</label>
                                <textarea name="adresse" id="adresse" class="form-control text-secondary" rows="2"></textarea>
                            </div>
                        </div>

                    </div>
                </div><!-- /.modal-body -->

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Fermer</button>
                    <button type="button" id="btn_save_user" class="btn btn-primary" onclick="saveUsers()">
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        <span class="btn-text">Enregistrer</span>
                    </button>
                </div>
            </div><!-- /.modal-content -->
        </form>
    </div><!-- /.modal-dialog -->
</div>

<!-- /.modal -->

<script>
function edit_membres(id) {
    mode = 'update';
    $.ajax({
        url: "<?= base_url('membres/getOne') ?>/" + id,
        type: "GET",
        success: function(user) {
            if (user.status === 'error') {
                toast('Erreur', user.message, 'error');
                return;
            }

            $('#id_users').val(user.ID_MEMBRES);
            $('#nom').val(user.NOM_MEMBRES);
            $('#prenom').val(user.PRENOM_MEMBRES);
            $('#email').val(user.EMAIL_MEMBRES);
            $('#telephone').val(user.TELEPHONE);
            $('#genre').val(user.GENRE_MEMBRES);
            $('#roles').val(user.ROLE_ID);
            $('#type_identite').val(user.TYPE_IDENTITE_ID);
            $('#numero_identite').val(user.NUMERO_IDENTITE);
            $('#date_naissance').val(user.DATE_NAISSANCE);
            $('#lieu_naissance').val(user.LIEU_NAISSANCE);
            $('#adresse').val(user.ADRESSE_MEMBRE);
            $('#reference').val(user.REFERENCE_MEMBRE);

            $('.text-danger').html('');
            $('#users_modal').modal('show');
            $('.modal-title1').text('Modifier l\'utilisateur');
            $('#btn_save_user .btn-text').text('Modifier');
        },
        error: function() {
            toast('Erreur serveur', 'Impossible de récupérer les données.', 'error');
        }
    });
}

function changerStatut(user_id,statut) {
    Swal.fire({
        title: '<span style="color:black"> Confirmer le changement du statut</span>',
        html: statut == 1 ? '<span style="color:black">Souhaitez-vous vraiment arrêter l\'utilisateur ?</span>'
                            :'<span style="color:black">Souhaitez-vous vraiment réactiver l\'utilisateur ?</span>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oui, continuer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "<?= base_url('membres/changerStatut') ?>",
                type: 'POST',
                data: {
                    user_id: user_id,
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
                        //  Recharge les données depuis le serveur
                        table.ajax.reload(null, false);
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

</script>