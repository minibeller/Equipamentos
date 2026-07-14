<?php
session_start();
include 'menu.php';
include 'conexao.php';

$num = $_POST['num'];



$sql = "SELECT * FROM equipamentos WHERE numero_equipamento = '$num' ORDER BY numero_equipamento";


$result = $conn->query($sql);

?>


<body>

    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="row mb-2 mt-3">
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
                <div class="table-responsive shadow-sm rounded">
                    <table class="table table-hover align-middle text-center mb-0">
                        <thead class="sticky-top" style="background-color: #3e4095; color: white">
                            <tr>
                                <th scope="col">N° EQUIPAMENTO</th>
                                <th scope="col">IMEI</th>
                                <th scope="col">TIPO</th>
                                <th scope="col">MARCA</th>
                                <th scope="col">MODELO</th>
                                <th scope="col">STATUS</th>
                                <th scope="col">LINHA</th>
                                <th scope="col">VER</th>
                                <th scope="col">EDITAR</th>
                                <th scope="col">APAGAR</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    if ($row['status'] == "ATIVO") {
                                        echo "
                        <tr class='table-success fw-semibold text-dark'>
                            <td>" . $row["numero_equipamento"] . "</td>
                            <td class='font-monospace small'>" . $row["imei"] . "</td>
                            <td><span class='badge bg-secondary'>" . $row["tipo"] . "</span></td>
                            <td>" . $row["marca"] . "</td>
                            <td>" . $row["modelo"] . "</td>
                            <td><span class='badge bg-success'>" . $row["status"] . "</span></td>
                            <td class='text-primary fw-bold'>" . (!empty($row["linha"]) ? $row["linha"] : '-') . "</td> <td><a href='visualizar_equipamento.php?id=" . $row["id_equipamentos"] . "' class='btn btn-sm btn-primary w-100'><i class='fas fa-eye'></i></a></td>
                            <td><a href='editar_equipamento.php?id=" . $row["id_equipamentos"] . "' class='btn btn-sm btn-warning text-dark w-100'><i class='fas fa-pen'></i></a></td>
                            <td><a href='apagar_equipamento.php?id=" . $row["id_equipamentos"] . "' class='btn btn-sm btn-danger w-100'><i class='fas fa-trash-alt'></i></a></td>
                        </tr>";
                                    } else {
                                        echo "
                        <tr class='table-danger fw-semibold text-muted'>
                            <td>" . $row["numero_equipamento"] . "</td>
                            <td class='font-monospace small'>" . $row["imei"] . "</td>
                            <td><span class='badge bg-secondary'>" . $row["tipo"] . "</span></td>
                            <td>" . $row["marca"] . "</td>
                            <td>" . $row["modelo"] . "</td>
                            <td><span class='badge bg-danger'>" . $row["status"] . "</span></td>
                            <td class='text-primary fw-bold'>" . (!empty($row["linha"]) ? $row["linha"] : '-') . "</td> <td><a href='visualizar_equipamento.php?id=" . $row["id_equipamentos"] . "' class='btn btn-sm btn-primary w-100'><i class='fas fa-eye'></i></a></td>
                            <td><a href='editar_equipamento.php?id=" . $row["id_equipamentos"] . "' class='btn btn-sm btn-warning text-dark w-100'><i class='fas fa-pen'></i></a></td>
                            <td><a href='apagar_equipamento.php?id=" . $row["id_equipamentos"] . "' class='btn btn-sm btn-danger w-100'><i class='fas fa-trash-alt'></i></a></td>
                        </tr>";
                                    }
                                }
                            } else {
                                echo "<tr><td colspan='10' class='text-center text-muted py-4'>Nenhum resultado encontrado.</td></tr>";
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