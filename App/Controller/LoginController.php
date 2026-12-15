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
        Application::getInstance()->getRoutes()->getResponse()->redirect('/', 301);
        exit;
    }

    public static function auth()
    {
        include BASE_PATH . 'login.php';
    }

    public static function logoff()
    {
        unset($_SESSION["usuario"]);
        Application::getInstance()->getRoutes()->getResponse()->redirect('/auth', 301);
        exit;
    }
}
