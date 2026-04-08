<!DOCTYPE html>
<html lang="fr">

<head>
    <!-- include header -->
    <?php require_once __DIR__ . '/includes/head.php'; ?>

    <style>
    /* Variables */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --danger-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    /* Body */
    body.authentication-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        position: relative;
        overflow: hidden;
    }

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

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }

    /* SVG Background */
    .position-absolute svg {
        opacity: 0.4;
        animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-20px);
        }
    }

    /* Container */
    .account-pages {
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 20px;
    }

    /* Card principale */
    .card {
        border-radius: 24px !important;
        overflow: hidden;
        backdrop-filter: blur(20px);
        background: rgba(255, 255, 255, 0.98) !important;
        border: 1px solid rgba(255, 255, 255, 0.3) !important;
        box-shadow: 0 25px 70px rgba(0, 0, 0, 0.2) !important;
        animation: slideUp 0.6s ease;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Card Header */
    .card-header {
        background: var(--primary-gradient) !important;
        border: none !important;
        padding: 30px !important;
        position: relative;
        overflow: hidden;
    }

    .card-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        100% {
            transform: rotate(360deg);
        }
    }

    .card-header img {
        position: relative;
        z-index: 1;
        filter: brightness(0) invert(1);
        transition: all 0.3s ease;
    }

    .card-header:hover img {
        transform: scale(1.05);
    }

    /* Card Body */
    .card-body {
        padding: 40px 35px !important;
    }

    /* Titres */
    .card-body h4 {
        font-size: 26px;
        font-weight: 700;
        color: #333;
        margin-bottom: 10px;
    }

    .card-body p.text-muted {
        color: #888 !important;
        font-size: 14px;
    }

    /* Message inline */
    #formMessage {
        margin-bottom: 20px;
        font-size: 14px;
        display: none;
        border-radius: 12px;
        padding: 15px;
        font-weight: 600;
        animation: slideDown 0.4s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    #formMessage.alert-success {
        background: linear-gradient(135deg, rgba(17, 153, 142, 0.1) 0%, rgba(56, 239, 125, 0.1) 100%);
        border: 2px solid rgba(17, 153, 142, 0.3);
        color: #11998e;
    }

    #formMessage.alert-danger {
        background: linear-gradient(135deg, rgba(240, 147, 251, 0.1) 0%, rgba(245, 87, 108, 0.1) 100%);
        border: 2px solid rgba(245, 87, 108, 0.3);
        color: #f5576c;
    }

    /* Form Controls */
    .form-control-lg {
        padding: 15px 20px;
        border-radius: 12px;
        border: 2px solid #e8e8e8;
        font-size: 15px;
        transition: all 0.3s ease;
        background: rgba(102, 126, 234, 0.03);
        color: #333 !important;
    }

    .form-control-lg:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        background: white;
        outline: none;
    }

    .form-control-lg::placeholder {
        color: #aaa;
    }

    /* Input Group */
    .input-group-lg .input-group-text {
        background: rgba(102, 126, 234, 0.05);
        border: 2px solid #e8e8e8;
        border-left: none;
        border-radius: 0 12px 12px 0;
        padding: 15px 18px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .input-group-lg .input-group-text:hover {
        background: rgba(102, 126, 234, 0.1);
    }

    .input-group-lg .form-control:focus + .input-group-text {
        border-color: #667eea;
        background: rgba(102, 126, 234, 0.1);
    }

    .input-group-lg .input-group-text i {
        color: #667eea;
        font-size: 20px;
        transition: all 0.3s ease;
    }

    .input-group-lg .input-group-text:hover i {
        transform: scale(1.1);
    }

    .input-group-lg .form-control {
        border-radius: 12px 0 0 12px !important;
    }

    /* Button */
    .btn-primary {
        background: var(--primary-gradient);
        border: none;
        padding: 15px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        position: relative;
        overflow: hidden;
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-primary:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
    }

    .btn-primary:active {
        transform: translateY(-1px);
    }

    .btn-primary:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .card-body {
            padding: 30px 25px !important;
        }

        .card-header {
            padding: 25px !important;
        }

        .card-body h4 {
            font-size: 22px;
        }

        .form-control-lg {
            font-size: 14px;
            padding: 12px 15px;
        }

        .btn-primary {
            padding: 13px;
            font-size: 15px;
        }
    }

    /* Animations supplémentaires */
    .mb-3 {
        animation: fadeIn 0.5s ease forwards;
        opacity: 0;
    }

    .mb-3:nth-child(1) {
        animation-delay: 0.1s;
    }

    .mb-3:nth-child(2) {
        animation-delay: 0.2s;
    }

    .text-center:last-child {
        animation: fadeIn 0.5s ease 0.3s forwards;
        opacity: 0;
    }

    @keyframes fadeIn {
        to {
            opacity: 1;
        }
    }
    </style>
</head>

<body class="authentication-bg">
    <!-- Loader -->
    <div id="loader">
        <div class="spinner"></div>
        <p>Chargement...</p>
    </div>

    <!-- SVG décoratif -->
    <div class="position-absolute start-0 end-0 start-0 bottom-0 w-100 h-100">
        <svg xmlns='http://www.w3.org/2000/svg' width='100%' height='100%' viewBox='0 0 800 800'>
            <g fill-opacity='0.22'>
                <circle style="fill: rgba(255, 255, 255, 0.1);" cx='400' cy='400' r='600' />
                <circle style="fill: rgba(255, 255, 255, 0.15);" cx='400' cy='400' r='500' />
                <circle style="fill: rgba(255, 255, 255, 0.2);" cx='400' cy='400' r='300' />
                <circle style="fill: rgba(255, 255, 255, 0.25);" cx='400' cy='400' r='200' />
                <circle style="fill: rgba(255, 255, 255, 0.3);" cx='400' cy='400' r='100' />
            </g>
        </svg>
    </div>

    <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5 position-relative">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-4 col-lg-5">
                    <div class="card shadow-lg border-0">
                        <!-- Logo -->
                        <div class="card-header py-4 text-center bg-primary">
                            <span><img src="<?= base_url() ?>assets/images/LogoHorizon.png" alt="logo" height="40"></span>
                        </div>

                        <div class="card-body p-4">

                            <!-- Section Login -->
                            <section id="sectionLogin">
                                <div class="text-center w-75 m-auto">
                                    <h4 class="fw-bold text-dark">Connexion</h4>
                                    <p class="text-muted mb-4">Identifiez-vous pour accéder à l'application.</p>
                                </div>

                                <!-- Message inline -->
                                <div id="formMessage" class="alert" role="alert"></div>

                                <form id="login_form" method="POST">
                                    <!-- Email -->
                                    <div class="mb-3">
                                        <input class="form-control form-control-lg" type="text" name="email" id="email"
                                            placeholder="Email ou matricule" required>
                                    </div>

                                    <!-- Mot de passe -->
                                    <div class="mb-3">
                                        <div class="input-group input-group-lg">
                                            <input type="password" name="passWord" id="passWord" class="form-control form-control-lg"
                                                placeholder="Mot de passe" autocomplete="off" required>
                                            <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                                                <i class="mdi mdi-eye-off" id="eyeIcon"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Bouton connexion -->
                                    <div class="text-center">
                                        <button type="button" class="btn btn-primary btn-lg w-100" id="sign"
                                            onclick="login()">
                                            S'authentifier
                                        </button>
                                    </div>
                                </form>
                            </section>

                        </div> <!-- end card-body -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Vendor js -->
    <script src="<?= base_url() ?>assets/js/vendor.min.js"></script>
    <?= view('includes/script') ?>

    <script>
    // Masquer le loader une fois la page chargée
    window.addEventListener("load", () => {
        document.getElementById("loader").style.display = "none";
    });

    function login() {
        $('#sign').html('<i class="mdi mdi-loading mdi-spin"></i> Authentification...').attr('disabled', true);

        let data = $('#login_form').serialize();

        $.ajax({
            url: "<?= base_url('check_login') ?>",
            type: "POST",
            data: data,
            dataType: "JSON",
            success: function(response) {
                if (response.status) {
                    showMessage(response.message, 'success');
                    setTimeout(() => {
                        window.location.href = "<?= base_url('dashboard') ?>";
                    }, 1000);
                } else {
                    showMessage(response.message, 'error');
                    $('#sign').html("S'authentifier").attr('disabled', false);
                }
            },
            error: function() {
                showMessage('Erreur serveur. Veuillez réessayer', 'error');
                $('#sign').html("S'authentifier").attr('disabled', false);
            }
        });
    }

    function showMessage(message, type) {
        const msgBox = document.getElementById("formMessage");
        msgBox.style.display = "block";
        msgBox.classList.remove("alert-success", "alert-danger");

        if (type === "error") {
            msgBox.classList.add("alert-danger");
        } else {
            msgBox.classList.add("alert-success");
        }

        msgBox.textContent = message;

        // Auto-hide après 5 secondes pour les messages d'erreur
        if (type === "error") {
            setTimeout(() => {
                msgBox.style.display = "none";
            }, 5000);
        }
    }

    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('passWord');
        const eyeIcon = document.getElementById('eyeIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('mdi-eye-off');
            eyeIcon.classList.add('mdi-eye');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('mdi-eye');
            eyeIcon.classList.add('mdi-eye-off');
        }
    });

    // Permettre la connexion avec la touche Entrée
    document.getElementById('passWord').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            login();
        }
    });

    document.getElementById('email').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            login();
        }
    });
    </script>
</body>

</html>