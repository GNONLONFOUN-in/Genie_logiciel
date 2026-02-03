<?php
// core/Router.php

class Router {
    public function run() {
        $controllerName = isset($_GET['controller']) ? $_GET['controller'] : 'auth';
        $actionName     = isset($_GET['action']) ? $_GET['action'] : 'login';

        $controllerClass = ucfirst($controllerName) . 'Controller';
        $controllerFile  = __DIR__ . '/../controllers/' . $controllerClass . '.php';

        if (!file_exists($controllerFile)) {
            die('Controller not found');
        }
        require_once $controllerFile;

        if (!class_exists($controllerClass)) {
            die('Controller class not found');
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $actionName)) {
            die('Action not found');
        }

        $controller->{$actionName}();
    }
}
