<?php

class Router {
    private array $routes = [];

    public function get($path, $action) {
        $this->routes["GET"][$path] = $action;
    }

    public function post($path, $action) {
        $this->routes["POST"][$path] = $action;
    }

    public function put($path, $action) {
        $this->routes["PUT"][$path] = $action;
    }

    public function delete($path, $action) {
        $this->routes["DELETE"][$path] = $action;
    }

    public function dispatch() {
        $method = $_SERVER["REQUEST_METHOD"];
        $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

        $basePath = "/novacampus/public";
        $uri = str_replace($basePath, "", $uri);

        foreach ($this->routes[$method] ?? [] as $route => $action) {
            $pattern = preg_replace("#\{[a-zA-Z]+\}#", "([0-9]+)", $route);
            $pattern = "#^" . $pattern . "$#";

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);

                [$controller, $methodName] = $action;

                $controllerInstance = new $controller();

                return call_user_func_array(
                    [$controllerInstance, $methodName],
                    $matches
                );
            }
        }

        http_response_code(404);

        echo json_encode([
            "error" => "Ruta no encontrada",
            "uri" => $uri
        ]);
    }
}

?>