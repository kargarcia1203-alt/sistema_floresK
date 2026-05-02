<?php

class Router {
    private $routes = [];

    /**
     * Registra una ruta con un callback
     * @param string $name Nombre de la ruta
     * @param callable $callback Función a ejecutar
     */
    public function add($name, $callback) {
        $this->routes[$name] = $callback;
    }

    /**
     * Ejecuta la ruta
     * @param string $action Nombre de la acción/ruta
     */
    public function dispatch($action) {
        if (!isset($this->routes[$action])) {
            die("❌ Ruta no encontrada: $action");
        }

        $callback = $this->routes[$action];

        if (is_callable($callback)) {
            $callback();
        } else {
            die("❌ La ruta no es ejecutable");
        }
    }
}
