<?php
session_start();
include 'menu.php';
include 'conexao.php';

// Define a regra de ouro para jogar os vendedores ativos no topo da lista
$ordenacao = " ORDER BY (data_desligamento IS NULL OR data_desligamento = '0000-00-00' OR TRIM(data_desligamento) = '') DESC, nome_representante ASC";

// 💡 CAPTURA INTELIGENTE: Pega o termo digitado, seja vindo como 'rca' ou como 'nome_representante'
$rca = '';
if (!empty($_POST['rca'])) {
    $rca = $_POST['rca'];
} elseif (!empty($_POST['nome_representante'])) {
    $rca = $_POST['nome_representante'];
}

// Executa a Query baseada no que o usuário preencheu (Nome ou Supervisor)
if (!empty($rca)) {
    // Escapa o texto para evitar erros com aspas simples (Ex: Nome com D'Avila)
    $rca_escaped = $conn->real_escape_string($rca);
    $sql = "SELECT * FROM historico WHERE nome_representante LIKE '%$rca_escaped%'" . $ordenacao;
    $result = $conn->query($sql);
} else {
    $supervisor = isset($_POST['supervisor']) ? intval($_POST['supervisor']) : 0;
    $sql = "SELECT * FROM historico WHERE supervisores_id_supervisores = $supervisor" . $ordenacao;
    $result = $conn->query($sql);
}
?>

<body>
<div class="container mt-5">
    <div class="row mb-3">
        <div class="col-sm-4">
            <a href='vendedor.php' class="btn btn-success w-100">NOVA PESQUISA</a>
        </div>
    </div>
    
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-hover align-middle mb-0">
                    <thead class="text-center text-white" style="background-color: #3e4095;">
                        <tr>
                            <th>NOME REPRESENTANTE</th>
                            <th>SITUAÇÃO</th>
                            <th>ATUAÇÃO</th>
                            <th>SUPERVISOR</th>
                            <th>DATA CONFIG.</th>
                            <th>DATA DESLIG.</th>
                            <th>VER</th>     
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                
                                // Identifica se o vendedor está ativo
                                $esta_ativo = (empty($row['data_desligamento']) || $row['data_desligamento'] == '0000-00-00');

                                // Tratamento das datas para padrão BR
                                $data_config = "-";
                                if (!empty($row['data_configuracao']) && $row['data_configuracao'] != '0000-00-00') {
                                    $data_config = date('d/m/Y', strtotime($row['data_configuracao']));
                                }

                                $data_deslig = "-";
                                if (!$esta_ativo) {
                                    $data_deslig = date('d/m/Y', strtotime($row['data_desligamento']));
                                }

                                // Classe para esmaecer a linha caso seja inativo
                                $classe_linha = $esta_ativo ? '' : 'table-light text-muted';
                        ?>
                                <tr class="text-center <?php echo $classe_linha; ?>">
                                    <td class="fw-semibold text-start ps-3"><?php echo $row["nome_representante"]; ?></td>
                                    <td>
                                        <?php if ($esta_ativo): ?>
                                            <span class="badge bg-success">ATIVO</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">INATIVO</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo ($row['atuacao'] == 'CAPITAL') ? 'bg-info' : 'bg-secondary'; ?>">
                                            <?php echo $row["atuacao"]; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $row["supervisor"]; ?></td>
                                    <td class="font-monospace"><?php echo $data_config; ?></td>
                                    <td class="font-monospace text-danger fw-semibold"><?php echo $data_deslig; ?></td>
                                    <td>
                                        <a href='visualizar_vendedor.php?id=<?php echo $row["id_historico"]; ?>' class="btn btn-sm <?php echo $esta_ativo ? 'btn-primary' : 'btn-outline-secondary'; ?> w-100">
                                            <i class='fas fa-eye'></i>
                                        </a>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center text-muted py-4'>Nenhum resultado encontrado para a sua pesquisa.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>