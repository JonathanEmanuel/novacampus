<?php

    $router->post("/api/login", [AuthController::class, "login"]);

    $router->get("/api/institutions", [InstitutionController::class, "index"]);
    /*
    $router->post("/api/institutions", [InstitutionController::class, "store"]);
    $router->get("/api/institutions/{id}", [InstitutionController::class, "show"]);
    $router->put("/api/institutions/{id}", [InstitutionController::class, "update"]);
    $router->delete("/api/institutions/{id}", [InstitutionController::class, "destroy"]);
    */

?>