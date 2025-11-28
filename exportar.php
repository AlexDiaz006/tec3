<?php
include("conexion.php");

$id_curso = isset($_GET["id_curso"]) ? intval($_GET["id_curso"]) : 0;

// Obtener datos de asistencia
$sql = "SELECT e.apellido, e.nombre, a.fecha, a.estado
        FROM estudiantes e
        LEFT JOIN asistencias a ON e.id_estudiante = a.id_estudiante
        WHERE e.id_curso = $id_curso
        ORDER BY e.apellido, e.nombre, a.fecha";
$result = $conn->query($sql);

// Exportar como CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=reporte_asistencia.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['Apellido', 'Nombre', 'Fecha', 'Estado']);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [$row["apellido"], $row["nombre"], $row["fecha"], $row["estado"]]);
    }
}
fclose($output);
exit;
?>
