<?php

class user_controlador{
    private $modelo;

    public function __construct(){
        //$this->modelo = new producto();
    }

    public function Inicio(){
        $bd = BaseDatos::Conectar();
        require_once "view/users.php";

    }

}
