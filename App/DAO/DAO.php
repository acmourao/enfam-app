<?php

namespace EnfamApp\DAO;

use PDO;
use EnfamApp\DAO\DB;
use EnfamApp\Core\Application;

class DAO
{
    private static $db;

    function __construct()
    {
        self::$db = DB::getInstance();
    }

    function select($qry)
    {
        $stmt = self::$db->query($qry);
        Application::getInstance()->logger->info($qry);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function where($qry, $param)
    {
        $stmt = self::$db->prepare($qry);
        Application::getInstance()->logger->info($qry . " " . json_encode($param));
        $stmt->execute($param);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function update($qry, $param)
    {
        $stmt = self::$db->prepare($qry);
        Application::getInstance()->logger->info($qry . " " . json_encode($param));
        return $stmt->execute($param);
    }
}
