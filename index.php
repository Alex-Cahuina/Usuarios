<?php
    include 'conex.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="main-center">
        <a href="agregar.php" class="add-user-link">Agregar Usuario</a>
        <table>
            <tr>
                <th>ID</th>
                <th>NombreUsuario</th>
            </tr>
            <?php
                $query = "SELECT * FROM usuarios";
                $result = mysqli_query($conexion, $query);

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['NombreUsuario'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No hay usuarios registrados</td></tr>";
                }
            ?>
        </table>
    </div>
</body>
</html>
