<?php

namespace EnfamApp\Controller;

use EnfamApp\DAO\EstadosDAO;

class EstadosController extends Controller
{
    public static function index()
    {
        // parent::isProtected();
        parent::jsonOutput(EstadosDAO::getInstance()->getAll());
    }
    public static function find(mixed $uf)
    {
        // parent::isProtected();
        parent::jsonOutput(EstadosDAO::getInstance()->find($uf));
    }
}
