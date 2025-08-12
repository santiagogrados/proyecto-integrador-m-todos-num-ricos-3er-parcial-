<?php
$username = "root";
$password = "";
$database = "cursos";

$mysqli = new mysqli("localhost", $username, $password, $database);

$field1 = $mysqli->real_escape_string($_POST['field1']);
$field2 = $mysqli->real_escape_string($_POST['field2']);
$field3 = $mysqli->real_escape_string($_POST['field3']);
$field4 = $mysqli->real_escape_string($_POST['field4']);

$query = "INSERT INTO mensajes (id, nombre, email, mensaje)
            VALUES ('{$field1}','{$field2}','{$field3}','{$field4}')";

$mysqli->query($query);
$mysqli->close();
?>