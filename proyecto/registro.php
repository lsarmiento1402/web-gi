<!DOCTYPE>
<html>

<?php

$host = "localhost";
$usuario = "root";
$contrasena = "";
$basededatos = "educa2";

$conexion = new mysqli($host, $usuario, $contrasena, $basededatos);

if($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}


$nombre=$_POST["nombre"];
$email=$_POST["email"];
$comentarios=$_POST["comentario"];
$edad=$_POST["edad"];
$estado=1;

$sql = "INSERT INTO usuarios (nombre, email, edad, comentarios, estado_usuarios) VALUES (?, ?, ?, ?,?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ssisi", $nombre, $email, $edad, $comentarios, $estado);

if($stmt->execute()) {
    echo "Registro guardado correctamente.<br>";
    echo "<a href='listado.php'>Ver registros</a>";
} else {
    echo "Error: " . $stmt->error;
}
?>
<table border="1">
        <tr>
            <th>Nombre</th><th>Edad</th><th>Correo</th><th>Comentario</th>
        </tr>
        <?php
$sql2 = "SELECT nombre, email, edad, comentarios FROM usuarios";
$resultado = $conexion->query($sql2);
if($resultado->num_rows > 0) {
            while($fila = $resultado->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".htmlspecialchars($fila['nombre'])."</td>";
                echo "<td>".htmlspecialchars($fila['edad'])."</td>";
                echo "<td>".htmlspecialchars($fila['email'])."</td>";
                echo "<td>".htmlspecialchars($fila['comentarios'])."</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No hay registros</td></tr>";
        }

      
$stmt->close();
$conexion->close();
  ?>
</html>