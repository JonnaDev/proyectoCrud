<?php
include('../model/database.php');

// Consulta index
$con = connection();
$consulta_sql = "SELECT * FROM users";
$stmt = mysqli_prepare($con, $consulta_sql);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$users = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página principal</title>
    <link rel="stylesheet" href="../assets/index.css">
</head>
<body>

    <h1>Ingresar nuevo usuario</h1>

    <div class="formulario">
        
        <?php if (isset($_GET['mensaje'])): ?>
        <div class="mensaje"><?= htmlspecialchars($_GET['mensaje']) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
        <div class="mensaje"><?= htmlspecialchars($_GET['success']) ?></div>
        <?php endif; ?>

        <form action="../controllers/create_user.php" method="post">
            <label for="user_name">Nombre</label>
            <input type="text" name="user_name" id="user_name" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>

            <label for="password_hash">Contraseña</label>
            <input type="password" name="password_hash" id="password_hash" required>

            <button type="submit">Crear usuario</button>
        </form>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Contraseña</th>
                <th colspan="2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $usuario): ?>
        <tr>
            <td><?= $usuario['id'] ?></td>
            <td><?= $usuario['user_name'] ?></td>
            <td><?= $usuario['email'] ?></td>
            <td><?= $usuario['password_hash'] ?></td>
            <td><a href="../controllers/edit_user.php?id=<?= $usuario['id'] ?>"><button>Editar</button></a></td>
            <td><a href="../controllers/delete_user.php?id=<?= $usuario['id'] ?>"><button>Eliminar</button></a></td>
        </tr>
            <?php endforeach; ?>
        </tbody>

    </table>

</body>
</html>
