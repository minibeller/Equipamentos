<?php
session_start();
include 'conexao.php';
include 'menu.php';

// Recebe o termo pesquisado de forma segura (se não vier nada, fica vazio)
$linha = isset($_POST['linha']) ? $_POST['linha'] : '';

// Busca apenas os equipamentos ativos cuja linha combine com o que foi digitado
// Mudamos para buscar direto de equipamentos para evitar a duplicação do INNER JOIN anterior
$sql = "SELECT * FROM equipamentos 
        WHERE status = 'ATIVO' 
          AND linha LIKE '%$linha%' 
          AND linha IS NOT NULL 
          AND TRIM(linha) != ''";

$result = $conn->query($sql);
?>

<div class="container my-4">
    <div class="row mb-4">
        <div class="col-sm-4">
            <form class="d-flex" action='pesquisa_linha.php' method="POST">
                <input class="form-control me-2" name="linha" type="search" value="<?php echo htmlspecialchars($linha); ?>" placeholder="NÚMERO DA LINHA" aria-label="Search">
                <button class="btn btn-success" type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>



    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-3">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                
                // 💡 BUSCA O USUÁRIO ATUAL: Igual fizemos na index, pega o último do histórico para este ID
                $id_equipamento = $row['id_equipamentos'];
                $sql_historico = "SELECT nome_representante FROM historico 
                                  WHERE equipamentos_id_equipamentos = $id_equipamento 
                                  ORDER BY id_historico DESC LIMIT 1";
                $result_historico = $conn->query($sql_historico);
                
                if ($result_historico && $result_historico->num_rows > 0) {
                    $row_historico = $result_historico->fetch_assoc();
                    $nome_usuario = $row_historico['nome_representante'];
                } else {
                    $nome_usuario = "Sem histórico cadastrado";
                }
        ?>
                <div class="col">
                    <div class="card h-100 p-0 shadow-sm border" style="border-color: #3e4095 !important;">
                        <div class="card-header text-white fw-bold py-3" style="background-color: #3e4095;">
                             <?php echo $row['linha']; ?>
                        </div>
                        
                        <div class="card-body py-2">
                            <p class="card-text my-1">
                                <strong>Aparelho:</strong> 
                                <span class="badge bg-secondary">Nº <?php echo $row['numero_equipamento'] ?? $row['id_equipamentos']; ?></span>
                            </p>
                            <p class="card-text my-1 small text-truncate" title="<?php echo $row['imei']; ?>">
                                <strong>IMEI:</strong> <?php echo $row['imei']; ?>
                            </p>
                            <p class="card-text my-1">
                                <strong>Modelo:</strong> <?php echo $row['marca'] . " " . $row['modelo']; ?>
                            </p>
                            
                            <hr class="my-2 text-muted">
                            
                            <p class="card-text my-1 text-success small text-truncate" title="<?php echo $nome_usuario; ?>">
                                <strong>Usuário Atual:</strong><br>
                                <span class="fw-semibold text-dark"><?php echo $nome_usuario; ?></span>
                            </p>
                        </div>
                        
                        <div class="card-footer bg-transparent border-top-0 text-end pt-0">
                            <a href="visualizar_equipamento.php?id=<?php echo $row['id_equipamentos']; ?>" class="btn btn-sm btn-outline-primary w-100">
                                Ver Equipamento
                            </a>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "<div class='col-12'><div class='alert alert-warning'>Nenhuma linha ativa encontrada para o termo pesquisado.</div></div>";
        }
        ?>
    </div>
</div>