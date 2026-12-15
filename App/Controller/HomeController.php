<?php

namespace EnfamApp\Controller;

class HomeController extends Controller
{

    public static function index()
    {
        include BASE_PATH . 'home.php';
    }

    public static function listar_usuarios()
    {
        include VIEW_PATH . 'listar_usuarios.php';
    }

    public static function editar_usuario()
    {
        include VIEW_PATH . 'form_edit_usuario.php';
    }

}
