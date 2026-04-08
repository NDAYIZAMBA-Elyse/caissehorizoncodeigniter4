<!DOCTYPE html>
<html lang="en">

<head>
    <!-- include header -->
    <?php require_once __DIR__ . '/includes/head.php'; ?>
</head>

<body>
    <div class="container-scroller">
        <!-- include menu -->
        <?php require_once __DIR__ . '/includes/menu.php'; ?>

        <div class="container-fluid page-body-wrapper">
            <!-- include topbar -->
            <?php require_once __DIR__ . '/includes/topbar.php'; ?>

            <div class="main-panel">
                <div class="content-wrapper bg-secondary">
                    <div class="page-header">
                        <h3 class="page-title text-dark"> Utilisateurs </h3>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Tables</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Utilisateurs</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">

                                    <div class="table-responsive" id="mytable">
                                        <table class="table table-dark">
                                            <thead>
                                                <tr>
                                                    <th> # </th>
                                                    <th> Nom</th>
                                                    <th> Username </th>
                                                    <th> DATE </th>
                                                    <th> OPTIONS </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $url = 'http://localhost/assurbrokers-api/utilisateurs'; // URL de l'API à appeler

                                                    $ch = curl_init($url); // Initialisation de cURL
                                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Option pour récupérer le résultat de la requête

                                                    $response = curl_exec($ch); // Exécution de la requête

                                                    if($response === false) {
                                                        echo 'Erreur cURL : ' . curl_error($ch);
                                                    } else {
                                                        $data = json_decode($response, true); // Conversion de la réponse JSON en tableau associatif
                                                        
                                                        if (!empty($data)) {
                                                            foreach ($data as $key => $user) {
                                                                echo '<tr>';
                                                                echo '<td>' . ($key + 1) . '</td>';
                                                                echo '<td>' . $user['NOM_UTILIS'] . '</td>';
                                                                echo '<td>' . $user['USERNAME'] . '</td>';
                                                                echo '<td>' . $user['DATE_ACTION'] . '</td>';
                                                                echo '<td><div class="dropdown">
                                                                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuOutlineButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Actions </button>
                                                                      <div class="dropdown-menu" aria-labelledby="dropdownMenuOutlineButton2">
                                                                        <a class="dropdown-item" href="#">Modifier</a>
                                                                        <a class="dropdown-item" href="#">Arreter</a>
                                                                      </div>
                                                                    </div>
                                                                    </td>';
                                                                echo '</tr>';
                                                            }
                                                        } else {
                                                            echo '<tr><td colspan="5">Aucun utilisateur trouvé.</td></tr>';
                                                        }
                                                    }

                                                    curl_close($ch); // Fermeture de la ressource cURL
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content-wrapper ends -->
                <?php require_once __DIR__ . '/includes/foot.php'; ?>
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- include topbar -->
    <?php require_once __DIR__ . '/includes/script.php'; ?>
</body>

</html>