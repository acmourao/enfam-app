<?php

namespace EnfamApp\Controller;

use EnfamApp\DAO\UsuariosDAO;

class UsuariosController extends Controller
{
    public static function index()
    {
        //parent::isProtected();
        parent::jsonOutput((new UsuariosDAO)->getAll());
    }
    public static function find(int $id)
    {
        //parent::isProtected();
        parent::jsonOutput((new UsuariosDAO)->find($id));
    }
    public static function save()
    {
        //parent::isProtected();
        return parent::jsonOutput((new UsuariosDAO)->save(parent::request()));
    }
}
