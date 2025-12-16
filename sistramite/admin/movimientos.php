<?php
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'ADMIN') {
    header("Location: ../index.php");
    exit();
}

include("../modelo/conexion.php");

$sql = "SELECT 
            m.id,
            d.codigo,
            a1.nombre_area AS origen,
            a2.nombre_area AS destino,
            m.fecha_envio,
            m.estado
        FROM movimientos m
        INNER JOIN documentos d ON m.id_documento = d.id
        LEFT JOIN areas a1 ON m.id_area_origen = a1.id
        INNER JOIN areas a2 ON m.id_area_destino = a2.id
        ORDER BY m.fecha_envio DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Movimientos de Documentos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3 class="mb-3">🔄 Movimientos de Documentos</h3>

    <a href="dashboardadmin.php" class="btn btn-secondary mb-3">⬅ Volver</a>

    <table class="table table-striped table-bordered">
        <thead class="table-primary text-center">
            <tr>
                <th>Código</th>
                <th>Área Origen</th>
                <th>Área Destino</th>
                <th>Fecha Envío</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td class="text-center"><?= $row['codigo'] ?></td>
                <td><?= $row['origen'] ?? 'Mesa de Partes' ?></td>
                <td><?= $row['destino'] ?></td>
                <td class="text-center"><?= $row['fecha_envio'] ?></td>
                <td class="text-center">
                    <?php
                        $color = 'secondary';
                        if ($row['estado'] == 'ENVIADO') $color = 'warning';
                        if ($row['estado'] == 'RECEPCIONADO') $color = 'info';
                        if ($row['estado'] == 'FINALIZADO') $color = 'success';
                    ?>
                    <span class="badge bg-<?= $color ?>">
                        <?= $row['estado'] ?>
                    </span>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
