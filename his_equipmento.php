<?php
session_start();
include 'conexao.php';
include 'menu.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM historico WHERE equipamentos_id_equipamentos = $id ORDER BY data_configuracao DESC";
$result = $conn->query($sql);
?>

<body>
    <div class="container mt-5" style="max-width: 800px;">
        <div class="row">
            <div class="col-12 mb-5">
                <h4 class='text-center p-2 mb-3 fw-bold text-white text-uppercase' style="background-color: #3e4095;">
                    Histórico do Equipamento
                </h4>

                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        
                        // Verifica se este registro do histórico é o atual (ainda sem data de desligamento)
                        $esta_ativo_no_aparelho = (empty($row['data_desligamento']) || $row['data_desligamento'] == '0000-00-00');

                        // Formatação das datas para o padrão brasileiro
                        $data_configuracao = (!empty($row["data_configuracao"]) && $row["data_configuracao"] != '0000-00-00') ? date('d/m/Y', strtotime($row["data_configuracao"])) : '-';
                        $data_desligamento = (!$esta_ativo_no_aparelho) ? date('d/m/Y', strtotime($row["data_desligamento"])) : 'Posse Atual (Ativo)';
                ?>
                        <div class='card shadow-sm mb-4 border-0'>
                            <div class='card-header text-white d-flex justify-content-between align-items-center fw-bold' style='background-color: #3e4095;'>
                                <span> REGISTRO #<?php echo $row["id_historico"]; ?></span>
                                <?php if ($esta_ativo_no_aparelho): ?>
                                    <span class="badge bg-success">POSSE ATUAL</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">HISTÓRICO PASSADO</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class='list-group list-group-flush border-bottom'>
                                <div class='list-group-item bg-light'><b class='text-secondary'>NOME REPRESENTANTE:</b> <?php echo $row["nome_representante"]; ?></div>
                                <div class='list-group-item'><b class='text-secondary'>ATUAÇÃO:</b> <?php echo $row["atuacao"]; ?></div>
                                <div class='list-group-item bg-light'><b class='text-secondary'>SUPERVISOR:</b> <?php echo $row["supervisor"]; ?></div>
                                <div class='list-group-item'><b class='text-secondary'>DATA CONFIGURAÇÃO:</b> <?php echo $data_configuracao; ?></div>
                                <div class='list-group-item bg-light <?php echo $esta_ativo_no_aparelho ? "text-success fw-bold" : "text-danger"; ?>'>
                                    <b class='text-secondary'>DATA DESLIGAMENTO:</b> <?php echo $data_desligamento; ?>
                                </div>
                                <div class='list-group-item'><b class='text-secondary'>OBSERVAÇÃO:</b> <?php echo !empty($row["observacao"]) ? $row["observacao"] : '-'; ?></div>
                            </div>
                        </div>
                <?php
                    }
                } else {
                    echo "<div class='alert alert-info text-center shadow-sm'>Nenhum histórico de atribuição encontrado para este equipamento.</div>";
                }
                ?>
                
                <div class="row mt-3">
                    <div class="col-12">
                        <a href="visualizar_equipamento.php?id=<?php echo $id; ?>" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-arrow-left me-1"></i> Voltar para a Ficha do Equipamento
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>