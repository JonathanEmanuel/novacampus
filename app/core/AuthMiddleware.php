<?php

class AuthMiddleware {
    public static function check() {
        $headers = getallheaders();

        $authorization = $headers["Authorization"] ?? $headers["authorization"] ?? null;

        if (!$authorization) {
            http_response_code(401);

            echo json_encode([
                "error" => "Token no enviado"
            ]);

            exit;
        }

        if (!str_starts_with($authorization, "Bearer ")) {
            http_response_code(401);

            echo json_encode([
                "error" => "Formato de token inválido"
            ]);

            exit;
        }

        $token = str_replace("Bearer ", "", $authorization);

        $payload = JWT::decode($token);

        if (!$payload) {
            http_response_code(401);

            echo json_encode([
                "error" => "Token inválido o expirado"
            ]);

            exit;
        }

        return $payload;
    }
}

?>