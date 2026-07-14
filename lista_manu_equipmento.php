<?php
session_start();
include 'conexao.php';
include 'menu.php';
$id = $_GET['id'];
$sql = "SELECT * FROM manutencao WHERE  equipamentos_id_equipamentos = $id";
$result = $conn->query($sql);


?>
<div class="container mt-5">
    <div class='row'>

        <div class='col-sm-2'></div>
        <div class='col-sm-8'>
<?php
if ($result->num_rows > 0) {
    // output data of each row
    while ($row = $result->fetch_assoc()) {


        $capa = $row["capa"];
        $pelicula = $row["pelicula"];
        $carregador = $row["carregador"];
        $data = $row["data"];
        $observacao = $row["observacao"];
        
            echo "<h4 class='text-center p-1' style='background-color: #3e4095;color:white'>MANUTENCAO EQUIPAMENTO</h4>";
          
            echo "<p class='mb-1' style='background-color: #eaeaea;'> <b>CAPA:</b> " . $capa . "</p>";
            echo "<p class='mb-1' style='background-color: #eaeaea;'><b>PELICULA: </b>" . $pelicula . "</p>";

            echo "<p class='mb-1' style='background-color: #eaeaea;'><b>CARREGADOR:</b> " . $carregador . "</p>";
            echo "<p class='mb-1' style='background-color: #eaeaea;'><b>DATA: </b>" . $data . "</p>";
            echo "<p class='mb-5' style='background-color: #eaeaea;'><b>OBSERVACAO: </b>" . $observacao
 . "</p>";
           
        
    }
}





          

            ?>
        </div>
        <div class='col-sm-2'></div>
    </div>
</div>