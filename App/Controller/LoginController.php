<?php

namespace EnfamApp\Controller;

class LoginController extends Controller
{

    public static function login()
    {
        //print_r($_REQUEST);
        $_SESSION["usuario"] = $_REQUEST;
        //print_r($_SESSION);
        $loginValido = true; // substitua pela verificação real de usuário e senha

        if ($loginValido) {
            session_regenerate_id(true);
            $destino = $_SESSION['redirect_after_login'] ?? '/';
            unset($_SESSION['redirect_after_login']);
            header('Location: ' . $destino, true, 302);
            exit;
        }
    }

    public static function logoff()
    {
        unset($_SESSION["usuario"]);
        header("Location: /");
        exit;
    }
}
