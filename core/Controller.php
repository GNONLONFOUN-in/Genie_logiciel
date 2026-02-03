<?php
// core/Controller.php

class Controller {
    protected function render($view, $data = []) {
        extract($data); // crée des variables à partir du tableau
        require __DIR__ . '/../views/layout/base.php';
    }
}
