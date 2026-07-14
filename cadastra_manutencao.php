<?php
session_start();
include 'conexao.php';
include 'menu.php';

/*ATIVANDO STATUS DO EQUIPAMENTO */

$capa = $_POST['capa'];
$carregador = $_POST['carregador'];
$pelicula  = $_POST['pelicula'];
$data  = $_POST['data'];
$observacao  = $_POST['observacao'];
$id_equipamentos  = $_POST['id_equipamentos'];



$sql = "INSERT INTO manutencao (capa ,
carregador,
pelicula,
data,
observacao,
equipamentos_id_equipamentos)
VALUES ('$capa ',
'$carregador',
'$pelicula',
'$data',
'$observacao',
$id_equipamentos)";

if ($conn->query($sql) === TRUE) {
   header('Location: index.php');
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}
