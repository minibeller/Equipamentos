<?php
session_start();
include 'conexao.php';
include 'menu.php';
$id = $_GET['id'];
$sql = "SELECT * FROM equipamentos WHERE  id_equipamentos = $id";
$result = $conn->query($sql);

?>

<div class="container mt-5">

     <div class="col-sm-12">
         <form action="cadastra_manutencao.php" method='POST'>
             <div class='row'>
                <div class='col-sm-12'>
                    <h4 class='text-center p-2 mb-2' style="background-color: #3e4095;color: white;">ADICIONAR MANUTENÇÃO EQUIPAMENTO</h4>
                </div>
             </div>
             <div class="row">
                <div class='col-sm-6' >
                    <div class=" input-group-sm mb-3">
                        <div class="row">
                            <div class="col-12" style="background-color:#e9ecef">
                                <div class="form-check">                           
                                  <input class="form-check-input" type="checkbox" value="capa" name="capa" id="capa">
                                  <label class="form-check-label" for="flexCheckDefault">
                                    CAPA PROTETORA
                                  </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">                                
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" value="pelicula" name="pelicula" id="pelicula">
                                  <label class="form-check-label" for="flexCheckDefault">
                                    PELICULA PROTETORA
                                  </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12" style="background-color:#e9ecef">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" value="carregador" name="carregador" id="carregador">
                                  <label class="form-check-label" for="flexCheckDefault">
                                    CARREGADOR
                                  </label>
                                </div>
                            </div>
                        </div>
                  
                  
                        
                    </div>
                    
                </div>
              <div class="col-sm-6">
                <span class="input-group-text" id="inputGroup-sizing-sm">DATA</span>
                <input type="date" class="form-control" name="data" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm">
             </div>
                  
             </div>
             <div class="row">
                 <div class="col-12">
                    <div class="form-floating">
                        <textarea class="form-control" name="observacao" id="floatingTextarea2" style="height: 100px"></textarea>
                        <label for="floatingTextarea2">OBSERVAÇÃO</label>
                    </div>
                 </div>
             </div>
             <input type="hidden" name="id_equipamentos" value="<?php echo $id?>">
                 <div class='row'>
                    <div class='col-sm-6 mt-5'>
                        <a type='button' style='width:100%' href="index.php" class='btn btn-secondary'>CANCELAR</a>
                    </div>
                    <div class='col-sm-6 mt-5'>
                        <button type="submit" style="width: 100%;" class="btn btn-success">CADASTRAR</button>
                    </div>
                </div>

         </form>
    </div>
  
</div>