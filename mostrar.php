<?php
// Datos de conexión a AlwaysData
$servername = "mysql-josearias.alwaysdata.net";
$username = "josearias";
$password = "miguel_28$"; // 👈 coloca tu contraseña de AlwaysData
$dbname = "josearias_colegio";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
  die("<div class='alert alert-danger text-center'>Error al conectar con la base de datos: " . $conn->connect_error . "</div>");
}

// Consulta SQL
$sql = "SELECT * FROM personas";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tabla de Personas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-4">
    <h2 class="text-center text-primary mb-4">Registros de la Tabla Personas</h2>

    <?php
    if ($result->num_rows > 0) {
      echo "<table class='table table-striped table-bordered'>";
      echo "<thead class='table-primary text-center'>";
      echo "<tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Ciudad</th><th>Promedio</th></tr>";
      echo "</thead><tbody>";
      while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['nombre'] . "</td>";
        echo "<td>" . $row['correo'] . "</td>";
        echo "<td>" . $row['telefono'] . "</td>";
        echo "<td>" . $row['ciudad'] . "</td>";
        echo "<td>" . $row['promedio'] . "</td>";
        echo "</tr>";
      }
      echo "</tbody></table>";
    } else {
      echo "<div class='alert alert-warning text-center'>No hay registros en la tabla personas.</div>";
    }
    $conn->close();
    ?>
    <div class="text-center mt-3">
      <a href="index.html" class="btn btn-secondary">Regresar al inicio</a>
    </div>
  </div>

</body>
</html>