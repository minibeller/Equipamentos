<?php
session_start();
include 'conexao.php';
include 'menu.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query 1: Dados do Equipamento
$sql = "SELECT * FROM equipamentos WHERE id_equipamentos = $id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $id_equipamentos = $row["id_equipamentos"];
    $imei = $row["imei"];
    $numero_equipamento = $row["numero_equipamento"];
    $tipo = $row["tipo"];
    $marca = $row["marca"];
    $modelo = $row["modelo"];
    $cor = $row["cor"];
    $conta_google = $row["conta_google"];
    $senha_google = $row["senha_google"];
    $linha = $row["linha"];
    $status = $row["status"];
    $observacao = $row["observacao"];
} else {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Equipamento não encontrado.</div></div>";
    exit;
}


// Query 2: Buscar histórico de manutenções cadastradas para este ID
$sql_manu = "SELECT * FROM manutencao WHERE equipamentos_id_equipamentos = $id_equipamentos ORDER BY data DESC";

$result_manu = $conn->query($sql_manu);
?>

<div class="container mt-5" style="max-width: 750px;">
    <div class="row">
        <div class="col-12">
            <h4 class="text-center p-2 mb-0 fw-bold text-white text-uppercase" style="background-color: #3e4095;">
                Visualizar Equipamento
            </h4>
            
            <div class="list-group list-group-flush border-bottom shadow-sm">
                <div class="list-group-item bg-light"><b class="text-secondary">ID EQUIPAMENTO:</b> <?php echo $id_equipamentos; ?></div>
                <div class="list-group-item"><b class="text-secondary">IMEI:</b> <?php echo $imei; ?></div>
                <div class="list-group-item bg-light"><b class="text-secondary">NUMERO EQUIPAMENTO:</b> <?php echo $numero_equipamento; ?></div>
                <div class="list-group-item"><b class="text-secondary">TIPO:</b> <?php echo $tipo; ?></div>
                <div class="list-group-item bg-light"><b class="text-secondary">MARCA:</b> <?php echo $marca; ?></div>
                <div class="list-group-item"><b class="text-secondary">MODELO:</b> <?php echo $modelo; ?></div>
                <div class="list-group-item bg-light"><b class="text-secondary">COR:</b> <?php echo !empty($cor) ? $cor : '-'; ?></div>
                <div class="list-group-item"><b class="text-secondary">CONTA GOOGLE:</b> <?php echo !empty($conta_google) ? $conta_google : '-'; ?></div>
                <div class="list-group-item bg-light"><b class="text-secondary">SENHA GOOGLE:</b> <?php echo !empty($senha_google) ? $senha_google : '-'; ?></div>
                <div class="list-group-item"><b class="text-secondary">LINHA:</b> <?php echo !empty($linha) ? $linha : 'Sem Chip'; ?></div>
                <div class="list-group-item bg-light">
                    <b class="text-secondary">STATUS:</b> 
                    <span class="badge <?php echo ($status == 'ATIVO') ? 'bg-success' : 'bg-danger'; ?>"><?php echo $status; ?></span>
                </div>
                <div class="list-group-item"><b class="text-secondary">OBSERVAÇÃO:</b> <?php echo !empty($observacao) ? $observacao : '-'; ?></div>
            </div>
        </div>
        <div id="secao-manutencao" class="row  pt-2">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="text-center p-2 mb-0 fw-bold text-white text-uppercase" style="background-color: #3e4095;">
                     Histórico de Intervenções e Manutenções
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light text-uppercase text-secondary small">
                                <tr>
                                    <th scope="col" style="width: 20%;">Data</th>
                                    <th scope="col" style="width: 35%;">Acessórios Presentes</th>
                                    <th scope="col" style="width: 45%;" class="text-start">Observação / Defeito</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($result_manu && $result_manu->num_rows > 0) {
                                    while ($manu = $result_manu->fetch_assoc()) {
                                        // Formata data do banco (AAAA-MM-DD) para BR (DD/MM/AAAA)
                                        $data_br = (!empty($manu['data']) && $manu['data'] != '0000-00-00') ? date('d/m/Y', strtotime($manu['data'])) : '-';
                                        
                                        // Filtra os acessórios selecionados
                                        $acessorios = [];
                                        if (!empty($manu['capa'])) $acessorios[] = "<span class='badge bg-secondary'>Capa</span>";
                                        if (!empty($manu['pelicula'])) $acessorios[] = "<span class='badge bg-info text-dark'>Película</span>";
                                        if (!empty($manu['carregador'])) $acessorios[] = "<span class='badge bg-dark'>Carregador</span>";
                                        
                                        $exibir_acessorios = !empty($acessorios) ? implode(' ', $acessorios) : "<span class='text-muted small italic'>Nenhum</span>";
                                        ?>
                                        <tr>
                                            <td class="font-monospace fw-bold"><?php echo $data_br; ?></td>
                                            <td><?php echo $exibir_acessorios; ?></td>
                                            <td class="text-start text-secondary small py-2" style="white-space: pre-line;"><?php echo htmlspecialchars($manu['observacao']); ?></td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='3' class='text-center text-muted py-4 small italic'><i class='fas fa-check-circle text-success me-1'></i> Este equipamento nunca deu entrada em manutenção.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <div class="row mt-2 mb-5" >
        <div class="col-sm-4 mb-2">
            <a href="manu_equipmento.php?id=<?php echo $id_equipamentos; ?>" class="btn btn-info text-white w-100 fw-semibold">
                ADICIONAR ACESSÓRIOS
            </a>
        </div>
     
        <div class="col-sm-4 mb-2">
            <a href="his_equipmento.php?id=<?php echo $id_equipamentos; ?>" class="btn btn-secondary w-100">
                HISTÓRICO EQUIPAMENTO
            </a>
        </div>
        <div class="col-sm-4 mb-2">
            <?php if ($status == 'ATIVO'): ?>
                <a href="del_vendedor.php?id=<?php echo $id_equipamentos; ?>" class="btn btn-danger w-100">
                    DESVINCULAR VENDEDOR
                </a>
            <?php else: ?>
                <a href="add_vendedor.php?id=<?php echo $id_equipamentos; ?>" class="btn btn-success w-100">
                    VINCULAR VENDEDOR
                </a>
            <?php endif; ?>
        </div>
    </div>

    
</div>

</body>
</html>