<?php

namespace EnfamApp\DAO;

use PDO;
use EnfamApp\DAO\DB;
use EnfamApp\Core\Application;
use EnfamApp\Core\Container;

class DAO
{
    private static $db;
    private Container $container;

    function __construct()
    {
        self::$db = DB::getInstance();
        $this->container = Application::getInstance()->getContainer();
        $this->container->logger->info(static::class . " iniciado ...");
    }

    function select($qry)
    {
        $stmt = self::$db->query($qry);
        $this->container->logger->info($qry);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function where($qry, $param)
    {
        $stmt = self::$db->prepare($qry);
        $this->container->logger->info($qry . " " . json_encode($param));
        $stmt->execute($param);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function describe($qry, $class)
    {
        $stmt = self::$db->query($qry);
        $this->container->logger->info($qry);
        return $stmt->fetchAll(PDO::FETCH_CLASS, $class);
    }
   

    function update($qry, $param)
    {
        $stmt = self::$db->prepare($qry);
        $this->container->logger->info($qry . " " . json_encode($param));
        return $stmt->execute($param);
    }
}
