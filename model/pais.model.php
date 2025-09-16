<?php

class Pais{
    private $id;
    private $pdo;
    private $pais;
    private $continente;
    private $idioma;

    public function __construct(){
        $this->pdo = BaseDatos::Conectar();
    }
    public function get_id(){
        return $this->id;
    }

    public function set_id($id){
        $this->id = $id;
    }

    public function get_pais(){
        return $this->pais;
    }
    public function set_pais($pais){
        $this->pais = $pais;
    }

    public function get_idioma(){
        return $this->idioma;
    }
    public function set_idioma($idioma){
        $this->idioma = $idioma;
    }

    
    public function get_continente(){
        return $this->continente;
    }
    public function set_continente($continente){
        $this->continente = $continente;
    }

    public function listar($idioma){
        try{
            $consulta =  $this->pdo->prepare("select * from pais");
            //$sentencia = $this->pdo->prepare($sql);			
            //$consulta->bindParam(':idioma', $idioma);		            
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        }catch(Exception $e){
            die($e->getMessage());
        }
    }

    public function listar_dos(){
        try{

            $sql="select * from pais";				
            $sentencia=$this->pdo->prepare($sql);						
            $sentencia->execute();			
            $resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);					
            return $resultados;

        }catch(Exception $e){
            die($e->getMessage());
        }
	}

    
    public function detalle($id){
        try{
            $sql = "select * from pais where id = :id";				
            $sentencia = $this->pdo->prepare($sql);
            $sentencia->bindParam(':id', $id);						
            $sentencia->execute();			
            
            $resultados = $sentencia->fetch(PDO::FETCH_ASSOC);	
            
            $pa = new Pais();
            $pa->set_pais($resultados['pais']);
            $pa->set_idioma($resultados['idioma']);
            $pa->set_continente($resultados['continente']);
            $pa->set_id($resultados['id']);

            return $pa;

        }catch(Exception $e){
            die($e->getMessage());
        }
	}


    public function Insertar(Pais $pais){
        try{
           $p = $pais->get_pais();
           $c = $pais->get_continente();
           $i = $pais->get_idioma();

            $sql = "INSERT INTO pais (pais, continente, idioma) VALUES (:pais, :continente, :idioma)";
            $sentencia = $this->pdo->prepare($sql);	
            $sentencia->bindParam(':pais', $p);		
            $sentencia->bindParam(':continente',$c);				
            $sentencia->bindParam(':idioma', $i);		            
            $sentencia->execute();
            //$result = $this->pdo->lastInsertId();
            return 1;
        }catch(Exception $e){
            die($e->getMessage());
        }
    }


    
    public function Actualizar(Pais $pais){
        try{
           $p = $pais->get_pais();
           $c = $pais->get_continente();
           $i = $pais->get_idioma();
           $id = $pais->get_id();

            $sql = "UPDATE pais SET pais = :pais , continente = :continente, idioma = :idioma WHERE id = :id";
            $sentencia = $this->pdo->prepare($sql);	
            $sentencia->bindParam(':pais', $p);		
            $sentencia->bindParam(':continente',$c);				
            $sentencia->bindParam(':idioma', $i);		
            $sentencia->bindParam(':id', $id);		            
            $sentencia->execute();
            //$result = $this->pdo->lastInsertId();
            return 1
        }catch(Exception $e){
            die($e->getMessage());
        }
    }


 
    public function Eliminar(Pais $pais){
        try{
           //$e = $pais->get_estado();
           $id = $pais->get_id();

            $sql = "UPDATE pais SET estado = :estado WHERE id = :id";
            $sentencia = $this->pdo->prepare($sql);	
            $sentencia->bindParam(':estado', $i);		
            $sentencia->bindParam(':id', $id);		            
            $sentencia->execute();
            
            return 1;
        }catch(Exception $e){
            die($e->getMessage());
        }
    }

}