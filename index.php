<?php

$conexion = new mysqli("localhost", "root", "", "crud_usuarios");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

/* REGISTRAR USUARIO */
if (isset($_POST['registrar'])) {

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $edad = $_POST['edad'];

    $conexion->query("INSERT INTO usuarios (nombre, correo, edad)
                      VALUES ('$nombre', '$correo', '$edad')");

    header("Location: index.php");
    exit();
}

/* EDITAR USUARIO */
if (isset($_POST['editar'])) {

    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $edad = $_POST['edad'];

    $conexion->query("UPDATE usuarios
                      SET nombre='$nombre',
                          correo='$correo',
                          edad='$edad'
                      WHERE id=$id");

    header("Location: index.php");
    exit();
}

/* ELIMINAR USUARIO */
if (isset($_POST['eliminar'])) {

    $id = $_POST['id'];

    $conexion->query("DELETE FROM usuarios WHERE id=$id");

    header("Location: index.php");
    exit();
}

/* MOSTRAR USUARIOS */
$resultado = $conexion->query("SELECT * FROM usuarios");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>CRUD de Usuarios</title>
</head>

<body>

    <h1>CRUD de Usuarios</h1>

    <!-- REGISTRAR USUARIO -->

    <h2>Registrar usuario</h2>

    <form method="POST">

        <input type="text" name="nombre" placeholder="Nombre" required>

        <input type="email" name="correo" placeholder="Correo" required>

        <input type="number" name="edad" placeholder="Edad" required>

        <button type="submit" name="registrar">
            Registrar
        </button>

    </form>

    <hr>

    <!-- LISTA DE USUARIOS -->

    <h2>Lista de usuarios</h2>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Edad</th>
            <th>Acciones</th>
        </tr>

        <?php while ($usuario = $resultado->fetch_assoc()) { ?>

        <tr>

            <td>
                <?php echo $usuario['id']; ?>
            </td>

            <td>
                <?php echo $usuario['nombre']; ?>
            </td>

            <td>
                <?php echo $usuario['correo']; ?>
            </td>

            <td>
                <?php echo $usuario['edad']; ?>
            </td>

            <td>

                <!-- EDITAR -->

                <form method="POST">

                    <input type="hidden"
                           name="id"
                           value="<?php echo $usuario['id']; ?>">

                    <input type="text"
                           name="nombre"
                           value="<?php echo $usuario['nombre']; ?>"
                           required>

                    <input type="email"
                           name="correo"
                           value="<?php echo $usuario['correo']; ?>"
                           required>

                    <input type="number"
                           name="edad"
                           value="<?php echo $usuario['edad']; ?>"
                           required>

                    <button type="submit" name="editar">
                        Editar
                    </button>

                </form>

                <!-- ELIMINAR -->

                <form method="POST">

                    <input type="hidden"
                           name="id"
                           value="<?php echo $usuario['id']; ?>">

                    <button type="submit" name="eliminar">
                        Eliminar
                    </button>

                </form>

            </td>

        </tr>

        <?php } ?>

    </table>

</body>

</html>