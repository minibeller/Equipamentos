<?php
session_start();
include 'conexao.php';
include 'menu.php';
$id_supervisor = $_POST['id_supervisores'];
$nome_supervisor = $_POST['nome_supervisor'];
$regiao = $_POST['regiao'];

// Verificação simples por segurança para não rodar query vazia
if (!empty($id_supervisor)) {
    $sql = "UPDATE supervisores 
            SET nome_supervisor = '$nome_supervisor', regiao = '$regiao' 
            WHERE id_supervisores = '$id_supervisor'";
            
    $conn->query($sql);
    
    // 💡 Também mude no histórico os registros vinculados a esse ID
    $sql_hist = "UPDATE historico 
                 SET supervisor = '$nome_supervisor', atuacao = '$regiao' 
                 WHERE supervisores_id_supervisores = '$id_supervisor'
                   AND (data_desligamento IS NULL OR data_desligamento = '0000-00-00')";
    $conn->query($sql_hist);
    
    // Redireciona com sucesso de volta para a listagem
   if (!empty($id_supervisor)) {
    // Roda os UPDATES (como já está fazendo)
    $conn->query($sql);
    $conn->query($sql_hist);
    
    // 🚨 ADICIONE ESSA LINHA AQUI:
    $_SESSION['sucesso'] = "Equipe transferida com sucesso para o supervisor <strong>" . $nome_supervisor . "</strong>!";
    
    // Redireciona para a listagem
    header("Location: vendedor.php");
    exit;
}
} else {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Erro: O ID do supervisor não foi informado.</div></div>";
}