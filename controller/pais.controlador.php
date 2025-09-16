<?php
require_once "model/pais.model.php";
class pais_controlador{
    private $modelo;

    public function __construct(){
        $this->modelo = new Pais();
    }

    public function Inicio(){
        require_once "view/pais.php";
    }

    public function nuevo(){
        require_once "view/pais_nuevo.php";
    }

    public function actualizar(){        
        if(isset($_GET['id'])){
            $rta = $this->modelo->detalle($_GET['id']);
        }
        require_once "view/pais_actualizar.php";
    }
    public function guardar(){
        
       $p = $_POST['pais'];
       $c = $_POST['continente'];
       $i = $_POST['idioma'];

       $pa = new Pais();
       $pa->set_idioma($i);
       $pa->set_pais($p);
       $pa->set_continente($c);

       $this->modelo->Insertar($pa);
       header("location:?url=pais");
   }

   public function editar(){
        
    $p = $_POST['pais'];
    $c = $_POST['continente'];
    $i = $_POST['idioma'];
    $id = $_POST['id'];

    $pa = new Pais();
    $pa->set_idioma($i);
    $pa->set_pais($p);
    $pa->set_continente($c);
    $pa->set_id($id);

    $this->modelo->Actualizar($pa);
    header("location:?url=pais");
}


}