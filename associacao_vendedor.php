<?php
session_start();
include 'conexao.php';
include 'menu.php';

// Busca a lista de supervisores atuais para saber qual equipe vai esvaziar (Origem)
$sql = "SELECT * FROM supervisores ORDER BY nome_supervisor";
$result = $conn->query($sql);
?>

<div class="container mt-5" style="max-width: 700px;">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="text-center p-3 fw-bold text-white text-uppercase rounded-3 shadow-sm" style="background-color: #3e4095; letter-spacing: 1px;">
                🔄 Transferir Equipe para Novo Supervisor
            </h4>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4">
            <form action='muda_supervisor.php' method="POST">
                
                <div class="mb-4 bg-light p-3 rounded border border-danger-subtle">
                    <label class="form-label fw-bold text-danger text-uppercase small">
                        <i class="fas fa-users"></i> 1. Selecione a Equipe Atual (Origem)
                    </label>
                    <select class="form-select" name="id_supervisores" required>
                        <option value="" selected disabled>Quem é o supervisor atual dessa equipe?</option>
                        <?php
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='" . $row["id_supervisores"] . "'>" . $row["nome_supervisor"] . "</option>";
                            }
                        }
                        ?>
                    </select>
                    <div class="form-text text-muted small">Todos os vendedores ativos vinculados a este supervisor mudarão de chefe.</div>
                </div>

                <div class="mb-4 bg-light p-3 rounded border border-success-subtle">
                    <label class="form-label fw-bold text-success text-uppercase small">
                        <i class="fas fa-user-plus"></i> 2. Dados do Novo Supervisor (Destino)
                    </label>
                    
                    <div class="mb-3">
                        <label class="form-label small text-secondary fw-semibold">Nome Completo</label>
                        <input class="form-control" name="nome_supervisor" placeholder="Ex: ANDERSON BASSAN" required>
                    </div>

                    <div>
                        <label class="form-label small text-secondary fw-semibold">Região de Atuação</label>
                        <input class="form-control" name="regiao" placeholder="Ex: CAPITAL ou INTERIOR">
                    </div>
                </div>

                <hr class="my-3 text-muted">

                <div class="row g-2">
                    <div class="col-sm-6">
                        <a href="vendedor.php" class="btn btn-outline-secondary w-100 fw-bold">CANCELAR</a>
                    </div>
                    <div class="col-sm-6">
                        <button class="btn btn-success w-100 fw-bold" type="submit">GRAVAR E MUDAR EQUIPE</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>