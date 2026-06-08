<?php
$nodo = getenv('NODE_NAME');
$conn = @new mysqli('db', getenv('DB_USER'), getenv('DB_PASS'), 'portal');
$estado = $conn->connect_errno ? 'KO' : 'OK';
echo "<h1>Portal corporativo</h1>";
echo "<p>Peticion atendida por el nodo: <b>$nodo</b></p>";
echo "<p>Conexion con la base de datos: $estado</p>";
