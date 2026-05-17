<?php

    require_once __DIR__ . "/../app/Core/Database.php";

    $db = Database::connect();

    $email = "admin2@test.com";
    $password = password_hash("1234", PASSWORD_DEFAULT);
    $id_rol = 1;

    $stmt = $db->prepare("INSERT INTO users (email, password, id_rol) VALUES (?, ?, ?)");
    $stmt->execute([$email, $password, $id_rol]);

    echo "Usuario creado correctamente";

?>