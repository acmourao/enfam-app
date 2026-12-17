<?php

namespace EnfamApp\Controller;

use EnfamApp\DAO\UsuariosDAO;

class UsuariosController extends Controller
{
    public static function index()
    {
        parent::jsonOutput(UsuariosDAO::getInstance()->getAll());
    }
    public static function find(int $id)
    {
        parent::jsonOutput(UsuariosDAO::getInstance()->find($id));
    }
    public static function save() : void
    {
        parent::jsonOutput(UsuariosDAO::getInstance()->save(parent::request()));
    }
}
