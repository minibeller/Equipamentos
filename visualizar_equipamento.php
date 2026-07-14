<?php
session_start();
include 'conexao.php';
include 'menu.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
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
    </div>

    <div class="row mt-3">
        <div class="col-sm-6 mb-2">
            <a href="manu_equipmento.php?id=<?php echo $id_equipamentos; ?>" class="btn btn-info text-white w-100 fw-semibold">
                MANUTENÇÃO EQUIPAMENTO
            </a>
        </div>
        <div class="col-sm-6 mb-2">
            <a href="lista_manu_equipmento.php?id=<?php echo $id_equipamentos; ?>" class="btn btn-warning text-dark w-100 fw-semibold">
                HISTORICO MANUTENÇÃO EQUIPAMENTO
            </a>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-sm-6 mb-2">
            <a href="his_equipmento.php?id=<?php echo $id_equipamentos; ?>" class="btn btn-secondary w-100">
                HISTÓRICO EQUIPAMENTO
            </a>
        </div>
        <div class="col-sm-6 mb-2">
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