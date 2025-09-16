<?php 
//conexion base de datos
require_once "model/basedatos.php";
if(isset($_GET['url'])){
    $url = $_GET['url']; 
    $ruta = "controller/$url.controlador.php";
    if (file_exists($ruta)){
        require_once $ruta;
        $controlador_class = $url."Controlador";
        $controlador = new $controlador_class;
        $accion = isset($_GET['accion']) ? $_GET['accion'] : "inicio";
        call_user_func(array($controlador,$accion));
    }else{
        echo "The file $url does not exist";
    }
}else{
    require_once "controller/inicio.controlador.php";
    $controlador =  new inicio_controlador();
    call_user_func(array($controlador,"inicio"));
}
