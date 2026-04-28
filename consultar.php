<?php
include("conexion.php");

$sql = "SELECT * FROM alumnos";
$resultado = mysqli_query($conexion,$sql);
?>

<link rel="stylesheet" href="estilos.css">

<div class="sidebar">
    <h2>MAYSYSTEM</h2>
    <a href="dashboard.php">🏠 Inicio</a>
    <a href="alumnos.php">👩‍🎓 Agregar Alumno</a>
    <a href="inscribir.php">📝 Inscribir Alumno</a>
    <a href="consultar.php">🔍 Consultar Alumno</a>
    <a href="eliminar.php">🗑️ Eliminar Alumno</a>
    <a href="calificaciones.php">📚 Calificaciones</a>
    <a href="cerrar.php">🚪 Cerrar sesión</a>
</div>

<div class="content">
    <h1>Consultar Alumnos 🔍</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Grado</th>
        </tr>

        <?php while($fila=mysqli_fetch_array($resultado)){ ?>
        <tr>
            <td><?php echo $fila['id']; ?></td>
            <td><?php echo $fila['nombre']; ?></td>
            <td><?php echo $fila['grado']; ?></td>
        </tr>
        <?php } ?>

    </table>

    <br><br>

    <img src="https://img.freepik.com/free-vector/business-team-discussing-ideas-startup_74855-4380.jpg" width="250">
</div>