<?php
session_start();
include 'conexao.php';
include 'menu.php';

// Pega o ID do histórico que veio pela URL
$id_historico = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Busca o registro do histórico juntando com a tabela de equipamentos para trazer os dados reais do aparelho
// Busca o registro do histórico juntando com a tabela de equipamentos para trazer os dados reais do aparelho
$sql = "SELECT h.*, e.id_equipamentos, e.imei, e.numero_equipamento, e.tipo, e.marca, e.modelo, e.cor, e.linha
        FROM historico AS h
        LEFT JOIN equipamentos AS e ON h.equipamentos_id_equipamentos = e.id_equipamentos
        WHERE h.id_historico = $id_historico";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    // Identifica se o vendedor está ativo
    $esta_ativo = (empty($row['data_desligamento']) || $row['data_desligamento'] == '0000-00-00');
    
    // Formata as datas para o padrão BR
    $data_config = (!empty($row['data_configuracao']) && $row['data_configuracao'] != '0000-00-00') ? date('d/m/Y', strtotime($row['data_configuracao'])) : '-';
    $data_deslig = (!$esta_ativo) ? date('d/m/Y', strtotime($row['data_desligamento'])) : 'Em aberto (Ativo)';
} else {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Vendedor ou histórico não encontrado.</div></div>";
    exit;
}
?>

<div class="container mt-5" style="max-width: 800px;">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header text-white fw-bold py-3 text-center " style="background-color: #3e4095; letter-spacing: 1px;">
           <h5>FICHA REPRESENTANTE RCA</h5> 
        </div>
        
        <div class="card-body p-4">
            <h5 class="text-primary fw-bold mb-3 border-bottom pb-2">Informações do Profissional</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-12">
                    <label class=" text-uppercase">Nome do Representante</label>
                    <div class="fs-5  text-dark"><?php echo $row['nome_representante']; ?></div>
                </div>
                <div class="col-md-4">
                    <label class=" text-uppercase">Atuação</label>
                    <div>
                        <span class="badge <?php echo ($row['atuacao'] == 'CAPITAL') ? 'bg-info' : 'bg-secondary'; ?> px-3 py-2">
                            <?php echo $row['atuacao']; ?>
                        </span>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class=" text-uppercase">Supervisor</label>
                    <div class=" text-secondary"><?php echo $row['supervisor']; ?></div>
                </div>
                <div class="col-md-4">
                    <label class=" text-uppercase">Status no Aparelho</label>
                    <div>
                        <?php if ($esta_ativo): ?>
                            <span class="badge bg-success px-3 py-2">ATIVO ATUALMENTE</span>
                        <?php else: ?>
                            <span class="badge bg-danger px-3 py-2">INATIVO / DEVOLVIDO</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class=" text-uppercase">Data de Entrega/Configuração</label>
                    <div class="font-monospace text-dark "><?php echo $data_config; ?></div>
                </div>
                <div class="col-md-6">
                    <label class=" text-uppercase">Data de Desligamento/Devolução</label>
                    <div class="font-monospace text-danger "><?php echo $data_deslig; ?></div>
                </div>
            </div>

            <h5 class="text-primary fw-bold mb-3 border-bottom pb-2 mt-2">Equipamento Vinculado no Período</h5>
            
            <?php if (!empty($row['id_equipamentos'])): ?>
                <div class="row g-3 bg-light p-3 rounded border">
                    <div class="col-md-4">
                        <label class=" text-uppercase">Nº Equipamento</label>
<div class="fw-bold">Nº <?php echo $row['numero_equipamento'] ?? $row['id_equipamentos']; ?></div>
                    </div>
                    <div class="col-md-4">
                        <label class=" text-uppercase">Linha Telefônica</label>
                        <div class="text-primary fw-bold"> <?php echo !empty($row['linha']) ? $row['linha'] : 'Sem Chip'; ?></div>
                    </div>
                    <div class="col-md-4">
                        <label class=" text-uppercase">Tipo</label>
                        <div><?php echo $row['tipo']; ?></div>
                    </div>
                    <div class="col-md-6">
                        <label class=" text-uppercase">Marca / Modelo</label>
                        <div class=""><?php echo $row['marca'] . " " . $row['modelo']; ?> (<?php echo $row['cor']; ?>)</div>
                    </div>
                    <div class="col-md-6">
                        <label class=" text-uppercase">IMEI do Dispositivo</label>
                        <div class="font-monospace text-muted small"><?php echo $row['imei']; ?></div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning mb-0">Nenhum equipamento físico vinculado a este registro de histórico.</div>
            <?php endif; ?>

            <?php if (!empty($row['observacao'])): ?>
                <div class="mt-4">
                    <label class=" text-uppercase">Observações do Histórico</label>
                    <div class="p-3 bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded text-secondary small">
                        <?php echo $row['observacao']; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="card-footer bg-light p-3 d-flex justify-content-between">
            <a href="vendedor.php" class="btn  btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Voltar para Lista
            </a>
            <?php if (!empty($row['id_equipamentos'])): ?>
                <a href="visualizar_equipamento.php?id=<?php echo $row['id_equipamentos']; ?>" class="btn  btn-primary ">
                  Ficha Completa do Equipamento
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>