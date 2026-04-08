<!DOCTYPE html>
<html lang="fr">
<head>
    <?= view('includes/head') ?>
    <style>
        .stepwizard { display: flex; gap: 12px; margin-bottom: 16px; }
        .stepwizard-step { flex: 1; text-align: center; }
        .stepwizard-step .badge { display: inline-block; width: 36px; height: 36px; border-radius: 50%; line-height: 36px; }
        .stepwizard-step .label { margin-top: 6px; font-size: 14px; color: #333; }
        .hidden { display: none; }
        .progress { height: 6px; }
    </style>
</head>
<body>
<div class="container-scroller">
    <?= view('includes/menu') ?>
    <div class="container-fluid page-body-wrapper">
        <?= view('includes/topbar') ?>
        <div class="main-panel">
            <div class="content-wrapper bg-secondary">

                <div class="page-header d-flex justify-content-between align-items-center">
                    <h3 class="page-title text-dark">
                        <i class="mdi mdi-office-building"></i> Création d'une Coopérative
                    </h3>
                    <a href="<?= base_url('ListeCooperative') ?>" class="btn btn-outline-primary">
                        <i class="mdi mdi-arrow-left"></i> Retour à la liste
                    </a>
                </div>

                <div class="card mt-1 shadow-sm">
                    <div class="card-body">
                        <div class="container">

                            <!-- Barre d’étapes + progression -->
                            <div class="stepwizard">
                                <div class="stepwizard-step" id="stepBadge1">
                                    <span class="badge bg-primary">1</span>
                                    <div class="label text-secondary">Souscription</div>
                                </div>
                                <div class="stepwizard-step" id="stepBadge2">
                                    <span class="badge bg-secondary">2</span>
                                    <div class="label text-secondary">Amendes</div>
                                </div>
                                <div class="stepwizard-step" id="stepBadge3">
                                    <span class="badge bg-secondary">3</span>
                                    <div class="label text-secondary">Représentant</div>
                                </div>
                            </div>
                            <div class="progress mb-3">
                                <div id="progressBar" class="progress-bar bg-primary" style="width: 33%"></div>
                            </div>

                            <!-- Formulaire -->
                            <form id="coopForm" method="POST" enctype="multipart/form-data" novalidate>
                                <!-- Étape 1 : Souscription -->
                                <div id="step1">
                                    <h5 class="mb-3">Souscription de l'entreprise</h5>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="NOM_COOPER" class="form-label">Nom de la coopérative</label>
                                            <input type="text" name="NOM_COOPER" id="NOM_COOPER" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_NOM_COOPER"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="NIF_COOPER" class="form-label">NIF</label>
                                            <input type="text" name="NIF_COOPER" id="NIF_COOPER" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_NIF_COOPER"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="RC_COOPER" class="form-label">Registre de commerce</label>
                                            <input type="text" name="RC_COOPER" id="RC_COOPER" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_RC_COOPER"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="TELEPHONE_COOPER" class="form-label">Téléphone</label>
                                            <input type="text" name="TELEPHONE_COOPER" id="TELEPHONE_COOPER" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_TELEPHONE_COOPER"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="EMAIL_COOPER" class="form-label">Email</label>
                                            <input type="email" name="EMAIL_COOPER" id="EMAIL_COOPER" class="form-control text-secondary">
                                            <span class="text-danger" id="error_EMAIL_COOPER"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="ADRESSE_COOPER" class="form-label">Adresse</label>
                                            <input type="text" name="ADRESSE_COOPER" id="ADRESSE_COOPER" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_ADRESSE_COOPER"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="LOGO_CAMPANY" class="form-label">Logo</label>
                                            <input type="file" name="LOGO_CAMPANY" id="LOGO_CAMPANY" class="form-control text-secondary" accept="image/*">
                                            <span class="text-danger" id="error_LOGO_CAMPANY"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="INTERET" class="form-label">Intérêt (%)</label>
                                            <input type="number" name="INTERET" id="INTERET" class="form-control text-secondary" step="0.01" required>
                                            <span class="text-danger" id="error_INTERET"></span>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-primary" id="btnNext1">Suivant</button>
                                    </div>

                                </div>

                                <!-- Étape 2 : Paramètres des amendes -->
                                <div id="step2" class="hidden">
                                    <h5 class="mb-3">Paramètres des amendes</h5>

                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label for="AMANDE_INT" class="form-label">Amende intérêt</label>
                                            <input type="number" name="AMANDE_INT" id="AMANDE_INT" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_AMANDE_INT"></span>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="AMANDE_COTISATION" class="form-label">Amende cotisation</label>
                                            <input type="number" name="AMANDE_COTISATION" id="AMANDE_COTISATION" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_AMANDE_COTISATION"></span>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="AMANDE_ABS_REUNION" class="form-label">Amende absence réunion</label>
                                            <input type="number" name="AMANDE_ABS_REUNION" id="AMANDE_ABS_REUNION" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_AMANDE_ABS_REUNION"></span>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="AMANDE_RETAR_REUNION" class="form-label">Amende retard réunion</label>
                                            <input type="number" name="AMANDE_RETAR_REUNION" id="AMANDE_RETAR_REUNION" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_AMANDE_RETAR_REUNION"></span>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-secondary" id="btnPrev2">Précédent</button>
                                        <button type="button" class="btn btn-primary" id="btnNext2">Suivant</button>
                                    </div>
                                </div>

                                <!-- Étape 3 : Représentant -->
                                <div id="step3" class="hidden">
                                    <h5 class="mb-3">Configuration du représentant</h5>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="NOM_MEMBRES" class="form-label">Nom</label>
                                            <input type="text" name="NOM_MEMBRES" id="NOM_MEMBRES" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_NOM_MEMBRES"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="PRENOM_MEMBRES" class="form-label">Prénom</label>
                                            <input type="text" name="PRENOM_MEMBRES" id="PRENOM_MEMBRES" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_PRENOM_MEMBRES"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="TELEPHONE" class="form-label">Téléphone</label>
                                            <input type="text" name="TELEPHONE" id="TELEPHONE" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_TELEPHONE"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="EMAIL_MEMBRES" class="form-label">Email</label>
                                            <input type="email" name="EMAIL_MEMBRES" id="EMAIL_MEMBRES" class="form-control text-secondary">
                                            <span class="text-danger" id="error_EMAIL_MEMBRES"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="GENRE_MEMBRES" class="form-label">Genre</label>
                                            <select name="GENRE_MEMBRES" id="GENRE_MEMBRES" class="form-control text-secondary" required>
                                                <option value="">-- Choisir --</option>
                                                <option value="1">Masculin</option>
                                                <option value="2">Féminin</option>
                                            </select>
                                            <span class="text-danger" id="error_GENRE_MEMBRES"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="TYPE_IDENTITE_ID" class="form-label">Type d'identité</label>
                                            <select name="TYPE_IDENTITE_ID" id="TYPE_IDENTITE_ID" class="form-control text-secondary" required>
                                                <option value="">-- Choisir --</option>
                                                <option value="1">CNI</option>
                                                <option value="2">Passeport</option>
                                                <option value="3">Permis</option>
                                            </select>
                                            <span class="text-danger" id="error_TYPE_IDENTITE_ID"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="NUMERO_IDENTITE" class="form-label">Numéro d'identité</label>
                                            <input type="text" name="NUMERO_IDENTITE" id="NUMERO_IDENTITE" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_NUMERO_IDENTITE"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="ADRESSE_MEMBRE" class="form-label">Adresse</label>
                                            <input type="text" name="ADRESSE_MEMBRE" id="ADRESSE_MEMBRE" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_ADRESSE_MEMBRE"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="DATE_NAISSANCE" class="form-label">Date de naissance</label>
                                            <input type="date" name="DATE_NAISSANCE" id="DATE_NAISSANCE" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_DATE_NAISSANCE"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="LIEU_NAISSANCE" class="form-label">Lieu de naissance</label>
                                            <input type="text" name="LIEU_NAISSANCE" id="LIEU_NAISSANCE" class="form-control text-secondary" required>
                                            <span class="text-danger" id="error_LIEU_NAISSANCE"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <label for="ROLE_ID" class="form-label">Rôle</label>
                                            <select name="ROLE_ID" id="ROLE_ID" class="form-control text-secondary" required>
                                                <option value="">-- Choisir --</option>
                                                <?php foreach($roles as $r){ ?>
                                                    <option value="<?= $r['ID_ROLES']?>"><?= $r['DESCRIPTION_ROLE']?></option>
                                                <?php   } ?>
                                            </select>
                                            <span class="text-danger" id="error_ROLE_ID"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="PHOTO_PATH" class="form-label">Photo (optionnel)</label>
                                            <input type="file" name="PHOTO_PATH" id="PHOTO_PATH" class="form-control text-secondary" accept="image/*">
                                            <span class="text-danger" id="error_PHOTO_PATH"></span>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-secondary" id="btnPrev3">Précédent</button>
                                        <button type="submit" id="btnSend" onclick="addCooperat()" class="btn btn-success">
                                            <i class="mdi mdi-check"></i> Créer la coopérative
                                        </button>
                                    </div>
                                </div>
                            </form>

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
(function(){
    let current = 1;

    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    const progressBar = document.getElementById('progressBar');

    const badge1 = document.querySelector('#stepBadge1 .badge');
    const badge2 = document.querySelector('#stepBadge2 .badge');
    const badge3 = document.querySelector('#stepBadge3 .badge');

    function render() {
        step1.classList.toggle('hidden', current !== 1);
        step2.classList.toggle('hidden', current !== 2);
        step3.classList.toggle('hidden', current !== 3);

        badge1.className = 'badge ' + (current >= 1 ? 'bg-primary' : 'bg-secondary');
        badge2.className = 'badge ' + (current >= 2 ? 'bg-primary' : 'bg-secondary');
        badge3.className = 'badge ' + (current >= 3 ? 'bg-primary' : 'bg-secondary');

        const pct = current === 1 ? 33 : (current === 2 ? 66 : 100);
        progressBar.style.width = pct + '%';
    }

    function clearErrors(stepEl) {
        stepEl.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        stepEl.querySelectorAll('.text-danger').forEach(span => { if (span.id.startsWith('error_')) span.textContent = ''; });
    }

    function validateStep(stepId) {
        const stepEl = document.getElementById(stepId);
        clearErrors(stepEl);

        let valid = true;
        const inputs = stepEl.querySelectorAll('input[required], select[required], textarea[required]');
        inputs.forEach(input => {
            const spanId = 'error_' + input.id;
            const errorSpan = document.getElementById(spanId);
            const value = (input.type === 'file') ? input.files.length : input.value.trim();

            if (!value) {
                valid = false;
                input.classList.add('is-invalid');
                if (errorSpan) errorSpan.textContent = 'Ce champ est obligatoire.';
            } else {
                // validations additionnelles
                if (input.type === 'email' && input.value) {
                    const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value);
                    if (!ok) {
                        valid = false;
                        input.classList.add('is-invalid');
                        if (errorSpan) errorSpan.textContent = 'Adresse email invalide.';
                    }
                }
                if (input.type === 'number' && input.value) {
                    const num = Number(input.value);
                    if (isNaN(num)) {
                        valid = false;
                        input.classList.add('is-invalid');
                        if (errorSpan) errorSpan.textContent = 'Valeur numérique requise.';
                    }
                }
            }
        });
        return valid;
    }

    document.getElementById('btnNext1').addEventListener('click', function(){
        if (validateStep('step1')) { current = 2; render(); }
    });
    document.getElementById('btnPrev2').addEventListener('click', function(){
        current = 1; render();
    });
    document.getElementById('btnNext2').addEventListener('click', function(){
        if (validateStep('step2')) { current = 3; render(); }
    });
    document.getElementById('btnPrev3').addEventListener('click', function(){
        current = 2; render();
    });

    // Validation finale sur submit (bloque si step3 invalide)
    document.getElementById('coopForm').addEventListener('submit', function(e){
        // On peut aussi revalider toutes les étapes si tu veux être plus strict:
        // if (!validateStep('step1') || !validateStep('step2') || !validateStep('step3')) { e.preventDefault(); return; }
        if (!validateStep('step3')) { e.preventDefault(); return; }
        // Sinon, submit normal (ou AJAX si tu préfères)
    });

    render();
})();
</script>

<script>
function addCooperat() {

    let btn = $('#btnSend');
    let btn_html = btn.html();

    btn.html('<span class="spinner-border spinner-border-sm"></span> Traitement...')
       .prop('disabled', true);

    let formData = new FormData($('#coopForm')[0]);
    $('.text-danger').text('');

    $.ajax({
        url: "<?= base_url('cooperative/sendCooperat') ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",

        success: function(response) {
            if (response.status === 'success') {

                toast('Succès', response.message, 'success');
                window.location.href = "<?= base_url('ListeCooperative') ?>";
                // reset formulaire
                $('#coopForm')[0].reset();

            } else if (response.status === 'error') {
                if (response.errors) {
                    for (const [key, value] of Object.entries(response.errors)) {
                        $(`#error_${key}`).text(value);
                    }
                }
            }

            $('#btnSend').html(btn_html).attr("disabled", false);
        },error: function () {
            toast('Erreur serveur', 'Veuillez réessayer', 'error');
            btn.html(btn_html).prop('disabled', false);
        }
    });
}
</script>
