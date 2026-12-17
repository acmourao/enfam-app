<?php

namespace EnfamApp\Controller;

class ViewController extends Controller
{

    public static function index()
    {
        require BASE_PATH . 'home.php';
    }

    public static function listar_usuarios()
    {
        require VIEW_PATH . 'listar_usuarios.php';
    }

    public static function editar_usuario($id)
    {
        $_SESSION['user_id'] = $id;
        require VIEW_PATH . 'form_edit_usuario.php';
    }

}
