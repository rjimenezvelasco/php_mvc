<?php
require_once './modelo/Model.php';
require_once './vista/View.php';
require_once './controlador/Controller.php';

$model = new Model();
$view = new View();

$controller = new Controller($model, $view);

// Ejecuta la acción principal
$controller->index();
?>
