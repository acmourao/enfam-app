<?php
$_SESSION['redirect_after_login'] = '/';
?>
<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark" ng-app="sampleApp">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="educaenfam - Sistema de Gestão Escolar para o ENFAM">
    <meta name="author" content="Anderson C M">
    <meta name="generator" content="Anderson 0.84.0">
    <title>educaenfam - Sistema de Gestão Escolar para o ENFAM</title>
    <?php include_once 'includes/css_config.php' ?>
</head>

<main class="container-sm p-3">

    <body>
        <div class="container-fluid">
            <div class="row">
                <div
                    class="col-sm-12 col-md-12 col-lg-12 col-xl-12 schools-text d-flex flex-column justify-content-center align-items-center">

                    <h1>Página não encontrada</h1>
                    <p>
                        <a class="btn btn-danger" href="/login.php">
                            Login para acessar o sistema
                        </a>
                </div>
            </div>
        </div>
    </body>

</main>

<?php include_once 'includes/rodape.php' ?>

</html>