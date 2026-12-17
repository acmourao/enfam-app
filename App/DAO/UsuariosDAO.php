<?php

namespace EnfamApp\DAO;

class UsuariosDAO extends DAO
{
    private static ?UsuariosDAO $instance = null;

    public static function getInstance(): UsuariosDAO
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
        return parent::select("SELECT * FROM educaenfam.vwusuarios limit " . MAX_LISTA);
    }

    /**
     * Retorna um registros por Id
     */

    function find(int $id)
    {
        return parent::where("SELECT * FROM educaenfam.vwusuarios WHERE id = ?", [$id]);
    }

    function describe()
    {
        return parent::describe("DESCRIBE ?", [$id]);
    }

    TestEntity::class

    function save(mixed $request)
    {
        print_r($request);
        $mysqldate = null;
        if (isset($request->nascimento)) {
            $phpdate = strtotime($request->nascimento);
            $mysqldate = date('Y-m-d', $phpdate);
        }
        return parent::update("UPDATE educaenfam.usuarios SET cpf = ?, nome = ?, email = ?, telefone = ?, remember_token = ?, nascimento = ? " .
            "WHERE id = ?", [$request->cpf, $request->nome, $request->email, $request->telefone, $request->remember_token, $mysqldate, $request->id]);
    }

    public function filtro(mixed $nome)
    {
        return parent::where("call buscaUser(?)", [$nome]);
    }
}
