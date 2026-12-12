<?php

namespace EnfamApp\Controller;

abstract class Controller
{
    public static function isProtected()
    {
        if ($_SESSION["usuario"] == null) {
            header("Location: /error.php");
            return false;
        }
        return true;
    }

    protected static function jsonOutput(mixed $data)
    {
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    protected static function rawOutput(mixed $data)
    {
        header('Content-Type: application/octet-stream');
        echo json_encode($data);
    }

    protected static function request()
    {
        return json_decode(file_get_contents("php://input"));
    }
}