<?php
require_once('../model/database.php');
$con = connection();

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $name_user = $_POST['user_name'] ?? "";
    $email = $_POST['email'] ?? "";
    $password_hash = $_POST['password_hash'] ?? "";


    $sql = "INSERT INTO users (user_name, email, password_hash) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $name_user, $email, $password_hash);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../views/index.php?mensaje=Usuario agregado con éxito");
        exit();
    } else {
        header("Location: ../views/index.php?mensaje=Error al agregar usuario");
        exit();
    }
}
?>
