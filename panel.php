<?php
echo "<h2 style='font-family:Segoe UI;'>📊 Registros capturados</h2>";

if(!file_exists("registros.csv")){
  die("<p>No hay registros aún.</p>");
}

$datos = file("registros.csv");

echo "<table border='1' cellpadding='10' style='border-collapse:collapse;font-family:Segoe UI;'>
<tr><th>Fecha</th><th>Correo</th><th>Contraseña</th><th>IP</th></tr>";

foreach($datos as $linea){
  $cols = explode(",", trim($linea));
  echo "<tr>";
  foreach($cols as $c){
    echo "<td>$c</td>";
  }
  echo "</tr>";
}

echo "</table>";

echo "<hr><p><a href='registros.csv'>⬇️ Descargar CSV</a></p>";
echo "<p><a href='index.php'>Volver</a></p>";
?>
