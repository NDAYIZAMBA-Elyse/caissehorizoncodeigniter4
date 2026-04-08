<!DOCTYPE html>
<html lang="fr">

<head>
    <?= view('includes/head') ?>
</head>

<body>
    <div class="container-scroller">
        <?= view('includes/menu') ?>
        <div class="container-fluid page-body-wrapper">
            <?= view('includes/topbar') ?>
            <div class="main-panel">
                <div class="content-wrapper bg-secondary">

                    <!-- PAGE HEADER -->
                    <div class="page-header d-flex justify-content-between align-items-center">
                        <h3 class="page-title text-dark">
                            <i class="mdi mdi-account-check"></i> Feuille de présence
                        </h3>
                        <a href="<?= base_url('presencesListe') ?>" class="btn btn-outline-primary">
                            <i class="mdi mdi-arrow-left"></i> Retour à la liste
                        </a>
                    </div>

                    <!-- TABLEAU DES MEMBRES -->
                    <div class="card mt-1 shadow-sm">


                        <div class="card-body">
                            <form id="formPresence" method="POST">
                                <div
                                    class="card-header fw-bold text-primary d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="mdi mdi-account-group"></i> Presence des membres
                                    </div>
                                    <div>
                                        <input type="datetime-local" name="date_reunion" id="date_reunion"
                                            class="form-control form-control-sm" value="<?= date('Y-m-d H:i')?>"
                                            max="<?= date('Y-m-d H:i')?>">
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Nom & Prénom</th>
                                                <th class="text-center">
                                                    Présent <br>
                                                    <input type="checkbox" id="checkAllPresent">
                                                </th>
                                                <th class="text-center">
                                                    Absent <br>
                                                    <input type="checkbox" id="checkAllAbsent">
                                                </th>
                                                <th class="text-center">
                                                    Retard <br>
                                                    <input type="checkbox" id="checkAllRetard">
                                                </th>
                                                <th class="text-center">
                                                    Justifié <br>
                                                    <input type="checkbox" id="checkAllJustifie">
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($membres as $k => $m): ?>
                                            <tr>
                                                <td><?= $k+1 ?></td>
                                                <td><?= $m['NOM_MEMBRES'].' '.$m['PRENOM_MEMBRES'] ?></td>

                                                <!-- Présent -->
                                                <td class="text-center">
                                                    <input type="checkbox" class="presence present"
                                                        data-id="<?= $m['ID_MEMBRES'] ?>"
                                                        name="presence[<?= $m['ID_MEMBRES'] ?>][present]" value="1">
                                                </td>

                                                <!-- Absent -->
                                                <td class="text-center">
                                                    <input type="checkbox" class="presence absent"
                                                        data-id="<?= $m['ID_MEMBRES'] ?>"
                                                        name="presence[<?= $m['ID_MEMBRES'] ?>][absent]" value="0">
                                                </td>

                                                <!-- Justifié -->
                                                <td class="text-center">
                                                    <input type="checkbox" class="presence retard"
                                                        data-id="<?= $m['ID_MEMBRES'] ?>"
                                                        name="presence[<?= $m['ID_MEMBRES'] ?>][retard]" value="2">
                                                </td>
                                                <!-- Justifié -->
                                                <td class="text-center">
                                                    <input type="checkbox" class="presence justifie"
                                                        data-id="<?= $m['ID_MEMBRES'] ?>"
                                                        name="presence[<?= $m['ID_MEMBRES'] ?>][justifie]" value="3">
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <button type="button" class="btn btn-success w-100 mt-3" onclick="validerPresence()">
                                    <i class="mdi mdi-check-circle"></i> Enregistrer les présences
                                </button>
                            </form>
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
function validerPresence() {
    let btn = event.target;
    let btnHtml = btn.innerHTML;

    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Traitement...';
    btn.disabled = true;

    let formData = new FormData(document.getElementById('formPresence'));

    $.ajax({
        url: "<?= base_url('presences/enreistrePresences') ?>",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function(res) {
            if (res.status === 'success') {
                toast('Succès', res.message, 'success');
                window.location.href = "<?= base_url('presencesListe') ?>";
            } else {
                toast('Erreur', res.message, 'error');
            }
            btn.innerHTML = btnHtml;
            btn.disabled = false;
        },
        error: function() {
            toast('Erreur serveur', 'Veuillez réessayer', 'error');
            btn.innerHTML = btnHtml;
            btn.disabled = false;
        }
    });
}

// Exclusivité par membre: un seul état actif
$(document).on('change', '.presence', function() {
    const membreId = $(this).data('id');
    const checked = this;

    // Décoche toutes les autres cases (présent/absent/justifié) du même membre
    $(`.presence[data-id="${membreId}"]`).each(function() {
        if (this !== checked) this.checked = false;
    });
});

// Cocher/décocher toute la colonne Présent en respectant l'exclusivité
$('#checkAllPresent').on('change', function() {
    const checked = this.checked;
    $('.present').each(function() {
        const membreId = $(this).data('id');
        this.checked = checked;
        if (checked) {
            // si on coche présent via entête, on décoche absent/justifié
            $(`.absent[data-id="${membreId}"], .retard[data-id="${membreId}"], .justifie[data-id="${membreId}"]`).prop('checked',false);
        }
    });
});

// Colonne Absent
$('#checkAllAbsent').on('change', function() {
    const checked = this.checked;
    $('.absent').each(function() {
        const membreId = $(this).data('id');
        this.checked = checked;
        if (checked) {
            $(`.present[data-id="${membreId}"], .retard[data-id="${membreId}"], .justifie[data-id="${membreId}"]`).prop('checked',false);
        }
    });
});

// Colonne Retard
$('#checkAllRetard').on('change', function() {
    const checked = this.checked;
    $('.retard').each(function() {
        const membreId = $(this).data('id');
        this.checked = checked;
        if (checked) {
            $(`.present[data-id="${membreId}"], .absent[data-id="${membreId}"], .justifie[data-id="${membreId}"]`).prop('checked',false);
        }
    });
});

// Colonne Justifié
$('#checkAllJustifie').on('change', function() {
    const checked = this.checked;
    $('.justifie').each(function() {
        const membreId = $(this).data('id');
        this.checked = checked;
        if (checked) {
            $(`.present[data-id="${membreId}"], .retard[data-id="${membreId}"], .absent[data-id="${membreId}"]`).prop('checked', false);
        }
    });
});
</script>