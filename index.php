<?php
session_start();
include 'conexao.php';
include 'menu.php';
$sql = "SELECT * FROM equipamentos.equipamentos where status = 'ATIVO' ORDER BY numero_equipamento";
$result = $conn->query($sql);

$sql2 = "SELECT * FROM equipamentos.equipamentos where status = 'INATIVO' ORDER BY numero_equipamento";
$result2 = $conn->query($sql2);
?>


</div>
<div class="container">

    <div class="row">
        <div class="col-sm-12">
            <div class="row mt-2 fw-bold">
                <div class="col-sm-3">
                    <div class="card    border-success " style="max-width: 18rem;">
                        <div class="card-header text-white bg-success">SMARTPHONE ATIVO</div>
                        <div class="card-body text-success ">
                            <?php
                            $ativos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM equipamentos WHERE status = 'ATIVO' AND tipo = 'SMARTPHONE'"))['total'];

                            echo "<p class='card-title display-4 fw-bold  text-end'>" . $ativos . "</p>";
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="card    border-success " style="max-width: 18rem;">
                        <div class="card-header text-white bg-success">TABLET ATIVO</div>
                        <div class="card-body text-success ">
                            <?php
                            $ativos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM equipamentos WHERE status = 'ATIVO' AND tipo = 'TABLET'"))['total'];

                            echo "<p class='card-title display-4 fw-bold  text-end'>" . $ativos . "</p>";
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="card  border-success   " style="max-width: 18rem;">
                        <div class="card-header text-white bg-success">EQUIPAMENTO ATIVO</div>
                        <div class="card-body text-success">
                            <?php
                            $ativos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM equipamentos WHERE status = 'ATIVO'"))['total'];

                            echo "<p class='card-title display-4 fw-bold  text-end'>" . $ativos . "</p>";
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="card    border-danger " style="max-width: 18rem;">
                        <div class="card-header bg-danger text-white">SMARTPHONE INATIVO</div>
                        <div class="card-body text-danger">
                            <?php
                            $ativos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM equipamentos WHERE status = 'INATIVO' AND tipo = 'SMARTPHONE'"))['total'];

                            echo "<p class='card-title display-4 fw-bold text-end'>" . $ativos . "</p>";
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-2 fw-bold">
                <div class="col-sm-3">
                    <div class="card    border-warning  " style="max-width: 18rem;">
                        <div class="card-header text-white bg-warning ">SMARTPHONE ATIVO S/CHIP</div>
                        <div class="card-body text-warning  ">
                            <?php
                            $ativos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM equipamentos WHERE status = 'ATIVO' AND tipo = 'SMARTPHONE'  AND TRIM(linha) = ''"))['total'];

                            echo "<p class='card-title display-4 fw-bold  text-end'>" . $ativos . "</p>";
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="card    border-warning  " style="max-width: 18rem;">
                        <div class="card-header text-white bg-warning ">SMARTPHONE ATIVO C/CHIP</div>
                        <div class="card-body text-warning  ">
                            <?php
                            $ativos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM equipamentos WHERE status = 'ATIVO' AND tipo = 'SMARTPHONE'  AND TRIM(linha) != ''"))['total'];

                            echo "<p class='card-title display-4 fw-bold  text-end'>" . $ativos . "</p>";
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="card    border-info  " style="max-width: 18rem;">
                        <div class="card-header text-white bg-info ">EQUIPAMENTO INATIVO C/CHIP</div>
                        <div class="card-body text-info  ">
                            <?php
                            $ativos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM equipamentos WHERE status = 'INATIVO' AND tipo = 'SMARTPHONE'  AND TRIM(linha) != ''"))['total'];

                            echo "<p class='card-title display-4 fw-bold  text-end'>" . $ativos . "</p>";
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="card    border-danger " style="max-width: 18rem;">
                        <div class="card-header bg-danger text-white">SMARTPHONE INATIVO S/CHIP</div>
                        <div class="card-body text-danger">
                            <?php
                            $ativos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM equipamentos WHERE status = 'INATIVO' AND tipo = 'SMARTPHONE' AND TRIM(linha) = ''"))['total'];

                            echo "<p class='card-title display-4 fw-bold text-end'>" . $ativos . "</p>";
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row ">

                <div class="row mb-2 mt-4">
                    <div class="col-sm-4">

                        <form class="d-flex" action='num.php' method="POST">
                            <input class="form-control me-2" name="num" type="search" placeholder="NÚMERO EQUIPAMENTO" aria-label="Search">
                            <button class="btn btn-success" type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                    <div class="col-sm-4">
                        <form class="d-flex" action='emei.php' method="POST">
                            <input class="form-control me-2" name="imei" placeholder="IMEI" aria-label="Search">
                            <button class="btn btn-success" type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                    <div class="col-sm-4">
                        <form class="d-flex" action='tipo.php' method="POST">
                            <input class="form-control me-2" name="tipo" type="search" placeholder="TIPO" aria-label="Search">
                            <button class="btn btn-success" type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                </div>

                <!-- 1. Botões das Abas -->
                <ul class="nav nav-tabs mb-3" id="smartphoneTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="ativos-tab" data-bs-toggle="tab" data-bs-target="#ativos" type="button" role="tab" aria-controls="ativos" aria-selected="true">
                            ATIVOS
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="inativos-tab" data-bs-toggle="tab" data-bs-target="#inativos" type="button" role="tab" aria-controls="inativos" aria-selected="false">
                            INATIVOS
                        </button>
                    </li>
                </ul>

                <!-- 2. Conteúdo das Abas -->
                <div class="tab-content" id="smartphoneTabsContent">

                    <div class="tab-pane fade show active" id="ativos" role="tabpanel" aria-labelledby="ativos-tab">
                        <div class="table-responsive shadow-sm rounded">
                            <table class="table table-hover align-middle mb-0 text-center">
                                <thead class="text-white" style="background-color: #3e4095;">
                                    <tr>
                                        <th>Nº EQUIPAMENTO</th>
                                        <th>IMEI</th>
                                        <th>TIPO</th>
                                        <th>MARCA</th>
                                        <th>MODELO</th>
                                        <th>STATUS</th>
                                        <th>LINHA</th>
                                        <th>VER</th>
                                        <th>EDITAR</th>
                                        <th>APAGAR</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            if ($row['status'] == 'ATIVO') {
                                                echo "
                                    <tr class='table-success fw-semibold text-dark'>                                
                                        <td>" . $row["numero_equipamento"] . "</td>
                                        <td class='font-monospace small'>" . $row["imei"] . "</td>                                    
                                        <td><span class='badge bg-secondary'>" . $row["tipo"] . "</span></td>
                                        <td>" . $row["marca"] . "</td>
                                        <td>" . $row["modelo"] . "</td>
                                        <td><span class='badge bg-success'>" . $row["status"] . "</span></td>
                                        <td class='text-primary fw-bold'>" . (!empty($row["linha"]) ? $row["linha"] : '-') . "</td>
                                        <td><a href='visualizar_equipamento.php?id=" . $row["id_equipamentos"] . "' class='btn btn-sm btn-primary'><i class='fas fa-eye'></i></a></td>    
                                        <td><a href='editar_equipamento.php?id=" . $row["id_equipamentos"] . "' class='btn btn-sm btn-warning text-dark'><i class='fas fa-pen'></i></a></td>                                     
                                        <td><a href='apagar_equipamento.php?id=" . $row["id_equipamentos"] . "' class='btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></a></td>    
                                    </tr>";
                                            }
                                        }
                                    } else {
                                        echo "<tr><td colspan='10' class='text-center text-muted py-3'>Nenhum equipamento ativo cadastrado.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="inativos" role="tabpanel" aria-labelledby="inativos-tab">
                        <div class="table-responsive shadow-sm rounded">
                            <table class="table table-hover align-middle mb-0 text-center">
                                <thead class="text-white" style="background-color: #3e4095;">
                                    <tr>
                                        <th>Nº EQUIPAMENTO</th>
                                        <th>IMEI</th>
                                        <th>TIPO</th>
                                        <th>MARCA</th>
                                        <th>MODELO</th>
                                        <th>STATUS</th>
                                        <th>LINHA</th>
                                        <th>VER</th>
                                        <th>EDITAR</th>
                                        <th>APAGAR</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result2->num_rows > 0) {
                                        while ($row2 = $result2->fetch_assoc()) {
                                            if ($row2['status'] == 'INATIVO') {
                                                echo "
                                    <tr class='table-danger fw-semibold text-muted'>                                
                                        <td>" . $row2["numero_equipamento"] . "</td>
                                        <td class='font-monospace small'>" . $row2["imei"] . "</td>                                    
                                        <td><span class='badge bg-secondary'>" . $row2["tipo"] . "</span></td>
                                        <td>" . $row2["marca"] . "</td>
                                        <td>" . $row2["modelo"] . "</td>
                                        <td><span class='badge bg-danger'>" . $row2["status"] . "</span></td>
                                        <td class='text-primary fw-bold'>" . (!empty($row2["linha"]) ? $row2["linha"] : '-') . "</td>
                                        <td><a href='visualizar_equipamento.php?id=" . $row2["id_equipamentos"] . "' class='btn btn-sm btn-primary'><i class='fas fa-eye'></i></a></td>    
                                        <td><a href='editar_equipamento.php?id=" . $row2["id_equipamentos"] . "' class='btn btn-sm btn-warning text-dark'><i class='fas fa-pen'></i></a></td>                                     
                                        <td><a href='apagar_equipamento.php?id=" . $row2["id_equipamentos"] . "' class='btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></a></td>    
                                    </tr>";
                                            }
                                        }
                                    } else {
                                        echo "<tr><td colspan='10' class='text-center text-muted py-3'>Nenhum equipamento inativo cadastrado.</td></tr>";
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
    </body>

    </html>