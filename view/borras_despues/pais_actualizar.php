<?php 
    //require_once 'comun/settings.php';
?>
<!DOCTYPE html>
<html lang="en">
<?php include 'comun/head.php'?>
<body>    
    <div class="wrapper">
    <?php include 'comun/aside.php'?>        
        <div class="main">
            <?php include 'comun/header.php'?>                 
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb p-3 bg-body-tertiary rounded-3">
                  <li class="breadcrumb-item"><a href="#">Pais</a></li>
                </ol>
            </nav>              
            <div class="container">
                <h1>Pais</h1>
                <!--Inicio Contenido -->
                <div class="card">
                    <div class="card-body">
                        <form action="?url=pais&accion=editar" method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <input name="id" type="text" value="<?php echo $rta->get_id();?>"><br>
                                    <label>Pais</label><br>
                                    <input name="pais" type="text" value="<?php echo $rta->get_pais();?>"><br>
                                    <label>Continente</label><br>
                                    <input name="continente" type="text" value="<?php echo $rta->get_continente();?>"><br>
                                    <label>Idioma</label><br>
                                    <input name="idioma" type="text" value="<?php echo $rta->get_idioma();?>"><br>
                                    <button type="submit">Enviar</button>
                                </div>                                                      
                            </div>  
                        </form>                       
                    </div>
                </div>

                <!--Fin Contenido -->
            </div>                        
            <?php include 'comun/footer.php'?>     
        </div>   
    </div>
    <?php include 'comun/js.php'?>
</body>
</html>