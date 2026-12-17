<?php

namespace EnfamApp\Controller;

abstract class Controller
{
    protected static function jsonOutput(mixed $data)
    {
        // header('Content-Type: application/json');
        echo json_encode($data);
    }

    protected static function request()
    {
        return json_decode(file_get_contents("php://input"));
    }
}