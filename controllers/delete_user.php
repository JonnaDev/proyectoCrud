<?php
require_once('../model/database.php');

if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $con = connection();

    $consulta_sql = "DELETE FROM users WHERE id = ?";
    $stmt = mysqli_prepare($con, $consulta_sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: ../views/index.php?mensaje=Usuario eliminado con éxito");
            exit;
        } else {
            echo "Error al eliminar el usuario.";
        }
    } else {
        echo "Error al preparar la consulta.";
    }
} else {
    echo "ID no válido.";
}
?>
