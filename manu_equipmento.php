<?php
session_start();
include 'conexao.php';
include 'menu.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM equipamentos WHERE id_equipamentos = $id";
$result = $conn->query($sql);
?>

<div class="container mt-5" style="max-width: 800px;">
    <div class="card shadow-sm border-0 rounded-3 mb-5">
        
        <div class="card-header text-white fw-bold py-3 text-center text-uppercase" style="background-color: #3e4095; letter-spacing: 1px;">
            Adicionar Manutenção de Equipamento
        </div>
        
        <div class="card-body p-4">
            <form action="cadastra_manutencao.php" method='POST'>
                
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-secondary text-uppercase small mb-2">Acessórios Enviados</label>
                        <div class="p-3 bg-light rounded border">
                            
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="capa" name="capa" id="capa">
                                <label class="form-check-label fw-semibold text-dark" for="capa">
                                    Capa Protetora
                                </label>
                            </div>
                            
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="pelicula" name="pelicula" id="pelicula">
                                <label class="form-check-label fw-semibold text-dark" for="pelicula">
                                    Película Protetora
                                </label>
                            </div>
                            
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" value="carregador" name="carregador" id="carregador">
                                <label class="form-check-label fw-semibold text-dark" for="carregador">
                                    Carregador completo
                                </label>
                            </div>

                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-secondary text-uppercase small mb-2">Data de Entrada</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary text-white border-0"><i class="fas fa-calendar-alt"></i></span>
                            <input type="date" class="form-control" name="data" required value="<?php echo date('Y-m-content'); ?>">
                        </div>
                        <div class="form-text text-muted small">Informe o dia em que o aparelho deu entrada na TI.</div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <label class="form-label fw-bold text-secondary text-uppercase small mb-2">Descrição da Manutenção / Defeito</label>
                        <div class="form-floating">
                            <textarea class="form-control" name="observacao" id="floatingTextarea2" placeholder="Descreva os defeitos relatados pelo vendedor..." style="height: 120px" required></textarea>
                            <label for="floatingTextarea2" class="text-muted">Descreva os detalhes do problema apresentado...</label>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="id_equipamentos" value="<?php echo $id; ?>">

                <hr class="my-3 text-muted">

                <div class="row g-3">
                    <div class="col-sm-6">
                        <a href="index.php" class="btn btn-outline-secondary w-100 fw-bold py-2">
                            <i class="fas fa-arrow-left me-1"></i> CANCELAR
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <button type="submit" class="btn btn-success w-100 fw-bold py-2 shadow-sm">
                            <i class="fas fa-save me-1"></i> CADASTRAR MANUTENÇÃO
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>