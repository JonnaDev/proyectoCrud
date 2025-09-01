<?php 
include('../model/database.php');

$row = null;

if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $con = connection();
    $consulta_sql = "SELECT * FROM users WHERE id = ?";
    $stmt = mysqli_prepare($con, $consulta_sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($con);
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = intval($_POST['id']);
    $name = $_POST['user_name'];
    $gmail = $_POST['email'];
    $contrasena = $_POST['password_hash'];
    
    $con = connection();
    $sql = "UPDATE users SET user_name = ?, email = ?, password_hash = ? WHERE id = ?";
    $prepare = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($prepare, "sssi", $name, $gmail, $contrasena, $id);

    if (mysqli_stmt_execute($prepare)) {
        header("Location: ../views/index.php?mensaje=Usuario editado con exito");
        exit();
    } else {
        header("Location: ../views/index.php?mensaje=Error al actualizar");
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="../assets/index.css">
</head>
<body>

<div class="formulario">
    <?php if ($row): ?>
        <form action="./edit_user.php" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']) ?>">

            <label for="user_name">Nombre</label>
            <input type="text" name="user_name" id="user_name" value="<?= htmlspecialchars($row['user_name']) ?>" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($row['email']) ?>" required>

            <label for="password_hash">Contraseña</label>
            <input type="password" name="password_hash" id="password_hash" value="<?= htmlspecialchars($row['password_hash']) ?>" required>

            <button type="submit">Actualizar usuario</button>
        </form>
    <?php else: ?>
        <p>No se encontró el usuario.</p>
    <?php endif; ?>
</div>

</body>
</html>
