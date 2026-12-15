<?php

namespace EnfamApp\Controller;

use EnfamApp\Core\Application;

abstract class Controller
{
    protected static function jsonOutput(mixed $data)
    {
        // header('Content-Type: application/json');
        // echo json_encode($data);
        Application::getInstance()->getRoutes()->getResponse()->header('Content-Type', 'application/json');
        Application::getInstance()->getRoutes()->getResponse()->end(json_encode($data));
    }

    protected static function request()
    {
        return json_decode(file_get_contents("php://input"));
    }
}