<?php
session_start();
include 'conexao.php';
include 'menu.php';

if (isset($_SESSION['sucesso'])) {
    echo '
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 d-flex align-items-center" role="alert">
            <span class="fs-5 me-2"></span>
            <div>' . $_SESSION['sucesso'] . '</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>';
    
    // Limpa a mensagem para não exibir de novo ao atualizar a página
    unset($_SESSION['sucesso']);
}

// Query inteligente: 
// 1. (data_desligamento IS NULL OR data_desligamento = '0000-00-00' OR TRIM(data_desligamento) = '') DESC 
// Isso faz com que a condição de "Estar Ativo" vire 1 (verdadeiro) e 0 (falso). Como ordenamos por DESC, o 1 (Ativo) fica no topo!
// 2. Depois, ordena por nome de A a Z.
$sql = "SELECT * FROM historico 
        ORDER BY 
          (data_desligamento IS NULL OR data_desligamento = '0000-00-00' OR TRIM(data_desligamento) = '') DESC, 
          nome_representante ASC";

$result = $conn->query($sql);
$sql2 =  "SELECT * FROM supervisores";
$result2 = $conn->query($sql2);
?>

<div class="container my-4">
    <div class="row mb-4">
        <div class="col-sm-4">
            <form class="d-flex" action='pesquisa_vendedor.php' method="POST">
                <input class="form-control me-2" name="nome_representante" type="search" placeholder="NOME OU NÚMERO DO RCA" aria-label="Search">
                <button class="btn btn-success" type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
                <div class="col-sm-4">
                    <form class="d-flex" action='pesquisa_vendedor.php' method="POST">
                        <select class="form-select" name="supervisor" aria-label="Default select example">
                            <option selected="">SUPERVISOR</option>
                            <?php
                            if ($result2->num_rows > 0) {
                                // output data of each row
                                while ($row2 = $result2->fetch_assoc()) {
                                    echo "
                            <option value='" . $row2["id_supervisores"] . "'>" . $row2["nome_supervisor"] . "</option>";
                                }
                            }

                            ?>

                        </select>
                        <button class="btn btn-success" type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                    <div class="col-sm-4">
                    <a class="btn btn-success" href="associacao_vendedor.php" style="width: 100%;" type="submit">ASSOCIAÇÃO DE SUPERVISORES</i></a>
                </div>
    </div>
 

    <div class="row">
        <div class="col-12">
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-hover align-middle mb-0">
                    <thead class="text-white" style="background-color: #3e4095;">
                        <tr>
                            <th>NOME REPRESENTANTE / RCA</th>
                            <th>SITUAÇÃO</th>
                            <th>ATUAÇÃO</th>
                            <th>SUPERVISOR</th>
                            <th>DATA CONFIG.</th>
                            <th>DATA DESLIG.</th>
                            <th class="text-center">VER</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                
                                // 💡 Identifica se o vendedor está ativo ou inativo com base na data de desligamento
                                $esta_ativo = (empty($row['data_desligamento']) || $row['data_desligamento'] == '0000-00-00');

                                // Formatação das Datas para o padrão BR
                                $data_config = "-";
                                if (!empty($row['data_configuracao']) && $row['data_configuracao'] != '0000-00-00') {
                                    $data_config = date('d/m/Y', strtotime($row['data_configuracao']));
                                }

                                $data_deslig = "-";
                                if (!$esta_ativo) {
                                    $data_deslig = date('d/m/Y', strtotime($row['data_desligamento']));
                                }

                                // Ajuste visual na linha: se for inativo, ganha um fundo cinza bem claro automático do Bootstrap
                                $classe_linha = $esta_ativo ? '' : 'table-light text-muted';
                        ?>
                                <tr class="<?php echo $classe_linha; ?>">
                                    <td class="fw-semibold"><?php echo $row['nome_representante']; ?></td>
                                    <td>
                                        <?php if ($esta_ativo): ?>
                                            <span class="badge bg-success">ATIVO</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">INATIVO</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo ($row['atuacao'] == 'CAPITAL') ? 'bg-info' : 'bg-secondary'; ?>">
                                            <?php echo $row['atuacao']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $row['supervisor']; ?></td>
                                    <td class="font-monospace"><?php echo $data_config; ?></td>
                                    <td class="font-monospace text-danger fw-semibold"><?php echo $data_deslig; ?></td>
                                    <td class="text-center">
                                         <a href='visualizar_vendedor.php?id=<?php echo $row["id_historico"]; ?>' class="btn btn-sm <?php echo $esta_ativo ? 'btn-primary' : 'btn-outline-secondary'; ?> w-100">
                                            <i class='fas fa-eye'></i>
                                         </a>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center text-muted py-4'>Nenhum vendedor cadastrado.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>