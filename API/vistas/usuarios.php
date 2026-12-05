<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: ../login.php");
    exit;
}
?>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Nombre de usuario</th>
        <th>Nombres</th>
        <th>Apellidos</th>
    </tr>
    <?php
    $json = file_get_contents("http://localhost/API/serviAPI.php");
    $respuesta = json_decode($json, true);

    foreach ($respuesta["datos"] as $u) {
        echo "<tr>";
        echo "<td>" . $u["username"] . "</td>";
        echo "<td>" . $u["nombres"] . "</td>";
        echo "<td>" . $u["apellidos"] . "</td>";
        echo "</tr>";
    }
    ?>
</table>
