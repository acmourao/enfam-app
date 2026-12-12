<?php

namespace EnfamApp\Controller;

use EnfamApp\DAO\UsuariosDAO;

class UsuariosController extends Controller
{
    public static function index()
    {
        parent::jsonOutput((new UsuariosDAO)->getAll());
    }
    public static function find(int $id)
    {
        parent::jsonOutput((new UsuariosDAO)->find($id));
    }
    public static function save()
    {
        return parent::jsonOutput((new UsuariosDAO)->save(parent::request()));
    }
}
