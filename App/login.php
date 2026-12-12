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

                    <h1>Página de Login</h1>
                    <form method="POST" action="/login">
                        <div class="mb-3">
                            <label for="username" class="form-label">Usuário</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Entrar</button>
                    </form>
                    <p class="mt-3">Não possui uma conta? <a href="/register">Cadastre-se</a></p>
                    <p class="mt-3">Esqueceu sua senha? <a href="/forgot-password">Recupere sua senha</a></p>
                    <p class="mt-3">Voltar para a <a href="/">Página Inicial</a></p>
                    <p class="mt-3">Precisa de ajuda? <a href="/support">Entre em contato com o suporte</a></p>
                    <p class="mt-3">Leia nossos <a href="/terms">Termos de Serviço</a> e <a href="/privacy">Política de Privacidade</a></p>
                </div>
            </div>
        </div>
    </body>

</main>

<?php include_once 'includes/rodape.php' ?>

</html>