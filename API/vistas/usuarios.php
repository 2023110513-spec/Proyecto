<table border="1" cellpadding="2" cellspacing="0">
    <tr>
        <th>Nombre de usuario</th>
        <th>Nombres</th>
        <th>Apellidos</th>
    </tr>
    <?php
    $json = file_get_contents("http://localhost/API/serviAPI.php");
    $respuesta = json_decode($json, true);
    $usuarios = $respuesta["datos"] ?? [];

    foreach ($usuarios as $u) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($u["username"]) . "</td>";
        echo "<td>" . htmlspecialchars($u["nombres"]) . "</td>";
        echo "<td>" . htmlspecialchars($u["apellidos"]) . "</td>";
        echo "</tr>";
    }
    ?>
</table>