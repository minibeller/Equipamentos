<?php
session_start();
include 'conexao.php';
include 'menu.php';

// Captura o ID do supervisor selecionado na tela anterior
$supervisor = isset($_POST['supervisor']) ? $_POST['supervisor'] : '';

// Busca todos os vendedores vinculados a esse supervisor antigo
$sql = "SELECT * FROM historico WHERE supervisores_id_supervisores = '$supervisor' ORDER BY nome_representante ASC";
$result = $conn->query($sql);
?>

<div class="container mt-4" style="max-width: 900px;">
    <div class="row">
        <div class="col-12">
            <h4 class="text-center p-3 fw-bold text-white text-uppercase rounded-3 shadow-sm" style="background-color: #3e4095; letter-spacing: 1px;">
                ⚠️ Confirmar Mudança de Supervisor?
            </h4>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-3 my-4 bg-light border">
        <div class="card-body p-4">
            <form action="muda_supervisor.php" method="POST"> 
                <input type="hidden" name="id_supervisores" value="<?php echo htmlspecialchars($supervisor); ?>">
                
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label fw-bold text-secondary text-uppercase small">Nome do Novo Supervisor</label>
                        <input class="form-control" name="nome_supervisor" placeholder="EX: ANDERSON BASSAN" required>
                        <button type="submit" class="mt-3 btn btn-success w-100 fw-bold">MUDAR SUPERVISOR</button>
                    </div>
                    
                    <div class="col-sm-6">
                        <label class="form-label fw-bold text-secondary text-uppercase small">Região de Atuação</label>
                        <input class="form-control" name="regiao" placeholder="EX: CAPITAL OU INTERIOR">
                        <a href='vendedor.php' class="mt-3 btn btn-danger w-100 fw-bold">CANCELAR</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-12">
            <h6 class="text-uppercase fw-bold text-muted font-monospace small">Vendedores afetados por essa mudança:</h6>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead class="text-white" style="background-color: #3e4095;">
                        <tr>
                            <th class="text-start ps-4">NOME REPRESENTANTE</th>
                            <th>ATUAÇÃO</th>
                            <th>SUPERVISOR ATUAL</th>
                            <th>DATA CONFIGURAÇÃO</th>
                            <th>VER</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                
                                // Formatação de Data para o Padrão BR
                                $data_config = "-";
                                if (!empty($row['data_configuracao']) && $row['data_configuracao'] != '0000-00-00') {
                                    $data_config = date('d/m/Y', strtotime($row['data_configuracao']));
                                }
                        ?>
                                <tr>                                 
                                    <td class="fw-semibold text-start ps-4"><?php echo $row["nome_representante"]; ?></td>
                                    <td>
                                        <span class="badge <?php echo ($row['atuacao'] == 'CAPITAL') ? 'bg-info' : 'bg-secondary'; ?>">
                                            <?php echo $row["atuacao"]; ?>
                                        </span>
                                    </td>                                  
                                    <td class="text-muted"><?php echo $row["supervisor"]; ?></td>
                                    <td class="font-monospace"><?php echo $data_config; ?></td>
                                    <td>
                                        <a href="visualizar_vendedor.php?id=<?php echo $row["id_historico"]; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>                                       
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center text-muted py-4'>Nenhum vendedor vinculado a este supervisor no momento.</td></tr>";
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