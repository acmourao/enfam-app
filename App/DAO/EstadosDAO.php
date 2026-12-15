<?php

namespace EnfamApp\DAO;

class EstadosDAO extends DAO
{
    private static ?EstadosDAO $instance = null;

    public static function getInstance(): EstadosDAO
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    /**
     * Retorna todos os registros da tabela 
     */
    function getAll()
    {
        return parent::select("SELECT * FROM educaenfam.estados");
    }

    /**
     * Retorna um registros por Id
     */

    function find(mixed $sigla)
    {
        return parent::where("SELECT * FROM educaenfam.estados WHERE sigla = ?", [$sigla]);
    }
}
