<?php

class InstitutionController {
    public function index() {
        $user = AuthMiddleware::check();

        $model = new Institution();

        echo json_encode([
            "data" => $model->all()
        ]);
    }

    public function show($id) {

        $user = AuthMiddleware::check();
        $model = new Institution();

        $institution = $model->find($id);

        if (!$institution) {
            http_response_code(404);

            echo json_encode([
                "error" => "Institución no encontrada"
            ]);

            return;
        }

        echo json_encode([
            "data" => $institution
        ]);
    }

    public function store() {
        $user = AuthMiddleware::check();

        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data["name"])) {
            http_response_code(400);

            echo json_encode([
                "error" => "El nombre es obligatorio"
            ]);

            return;
        }

        $model = new Institution();

        echo json_encode([
            "message" => "Institución creada correctamente",
            "data" => $model->create($data)
        ]);
    }

    public function update($id) {
        $user = AuthMiddleware::check();

        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data["name"])) {
            http_response_code(400);

            echo json_encode([
                "error" => "El nombre es obligatorio"
            ]);

            return;
        }

        $model = new Institution();

        echo json_encode([
            "message" => "Institución actualizada correctamente",
            "data" => $model->update($id, $data)
        ]);
    }

    public function destroy($id) {
        $user = AuthMiddleware::check();

        $model = new Institution();

        $model->delete($id);

        echo json_encode([
            "message" => "Institución eliminada correctamente"
        ]);
    }
}

?>