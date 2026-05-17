<?php

    header("Content-Type: application/json; charset=utf-8");

    require_once __DIR__ . "/../app/core/Database.php";
    require_once __DIR__ . "/../app/core/Router.php";
    require_once __DIR__ . "/../app/core/JWT.php";
    require_once __DIR__ . "/../app/core/AuthMiddleware.php";

    require_once __DIR__ . "/../app/models/User.php";
    require_once __DIR__ . "/../app/models/Institution.php";

    require_once __DIR__ . "/../app/controllers/AuthController.php";
    require_once __DIR__ . "/../app/controllers/InstitutionController.php";

    $router = new Router();

    require_once __DIR__ . "/../routes/api.php";

    $router->dispatch();
?>