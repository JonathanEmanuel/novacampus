<?php

    header("Content-Type: application/json; charset=utf-8");

    require_once __DIR__ . "/../app/Core/Database.php";
    require_once __DIR__ . "/../app/Core/Router.php";
    require_once __DIR__ . "/../app/Core/JWT.php";
    require_once __DIR__ . "/../app/Core/AuthMiddleware.php";
    
    require_once __DIR__ . "/../app/Models/User.php";
    require_once __DIR__ . "/../app/Models/Institution.php";

    require_once __DIR__ . "/../app/Controllers/AuthController.php";
    require_once __DIR__ . "/../app/Controllers/InstitutionController.php";
  
    $router = new Router();

    require_once __DIR__ . "/../routes/api.php";

    $router->dispatch();
?>