<?php

namespace EnfamApp\Controller;

use EnfamApp\Core\Application;

class LoginController extends Controller
{

    public static function login()
    {
        // print_r($_REQUEST);
        $_SESSION["usuario"] = $_REQUEST;
        // print_r($_SESSION);
        header("Location: /", true, 301);
        exit;
    }

    public static function auth()
    {
        require BASE_PATH . 'login.php';
    }

    public static function logoff()
    {
        unset($_SESSION["usuario"]);
        header("Location: /auth", true, 301);
        exit;
    }
}
