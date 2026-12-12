<?php

namespace EnfamApp\Controller;

class HomeController extends Controller
{

    public static function index()
    {
        //parent::isProtected();

        // acessar o sistema somente depois de logado!
        include BASE_PATH . 'home.php';
    }
}
