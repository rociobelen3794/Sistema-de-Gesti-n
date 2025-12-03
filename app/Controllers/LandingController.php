<?php
class LandingController extends BaseController {
    
    public function __construct(){
        // Puedes añadir lógica de inicialización si es necesario
    }

    public function index() {
        // Cargar la vista principal del landing
        $this->view('pages/index');
    }

    // Nuevo método para la política de privacidad
    public function privacidad() {
        // Cargar la vista de la política de privacidad
        $this->view('pages/privacidad');
    }

    public function serviciocondiciones() {
        // Cargar la vista de las condiciones del servicio
        $this->view('pages/serviciocondiciones');  // Corregir el nombre de la vista
    }
}
?>
