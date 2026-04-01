<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mysqli = new mysqli("localhost", "root", "", "ecovigilant");
    $nombre = trim($mysqli->real_escape_string($_POST['nombre']));
    $email = trim($mysqli->real_escape_string($_POST['email']));
    $mensaje = trim($mysqli->real_escape_string($_POST['mensaje']));

    if (empty($nombre) || empty($email) || empty($mensaje)) {
        echo "<div class='alert alert-danger'>Todos los campos son obligatorios.</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<div class='alert alert-danger'>El correo electrónico no es válido.</div>";
    } else {
        $mysqli->query("INSERT INTO contacto (nombre, email, mensaje) VALUES ('$nombre', '$email', '$mensaje')");
        echo "<div class='alert alert-success'>¡Tu mensaje fue enviado correctamente!</div>";
    }
}
?>
