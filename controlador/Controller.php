<?php
class Controller {
    private $model;
    private $view;

    public function __construct($model, $view) {
        $this->model = $model;
        $this->view = $view;
    }

    public function index() {
        // El controlador pide datos al modelo y los envía a la vista

        $data = $this->model->message;

        $this->view->render($data);
    }
}
?>
