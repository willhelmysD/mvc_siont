<?php
//require_once "model/pais.model.php";

class IndexControlador{
    private $modelo;

    public function __construct(){
        //$this->modelo = new Pais();
    }

    public function Inicio(){
        //$bd = BaseDatos::Conectar();
        require_once "view/index.view.php";
    }

}