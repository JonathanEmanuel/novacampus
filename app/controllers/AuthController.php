<?php

class AuthController {
    public function login()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        $email = $data["email"] ?? null;
        $password = $data["password"] ?? null;

        if (!$email || !$password) {
            http_response_code(400);

            echo json_encode([
                "error" => "Email y contraseña son obligatorios"
            ]);

            return;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user["password"])) {
            http_response_code(401);

            echo json_encode([
                "error" => "Credenciales inválidas"
            ]);

            return;
        }

        $payload = [
            "id_user" => $user["id_user"],
            "email" => $user["email"],
            "id_role" => $user["id_role"],
            "iat" => time(),
            "exp" => time() + 3600
        ];

        $token = JWT::encode($payload);

        echo json_encode([
            "message" => "Login correcto",
            "token" => $token,
            "user" => [
                "id_user" => $user["id_user"],
                "email" => $user["email"],
                "id_role" => $user["id_role"]
            ]
        ]);
    }
}
?>