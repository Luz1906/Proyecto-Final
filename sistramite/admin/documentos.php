<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'ADMIN') {
    header("Location: ../index.php");
    exit();
}
include("../modelo/conexion.php");

$sql = "SELECT * FROM documentos ORDER BY fecha_ingreso DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Documentos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3 class="mb-3">📁 Gestión de Documentos</h3>

    <a href="dashboardadmin.php" class="btn btn-secondary mb-3">⬅ Volver</a>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Tipo</th>
                <th>Asunto</th>
                <th>Fecha</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['codigo'] ?></td>
                <td><?= $row['tipo_documento'] ?></td>
                <td><?= $row['asunto'] ?></td>
                <td><?= $row['fecha_ingreso'] ?></td>
                <td>
                    <span class="badge bg-info"><?= $row['estado'] ?></span>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
