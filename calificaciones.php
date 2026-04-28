<?php
include("conexion.php");

if(isset($_POST['guardar'])){
    $nombre = $_POST['nombre'];
    $materia = $_POST['materia'];
    $calificacion = $_POST['calificacion'];

    $sql = "INSERT INTO calificaciones(nombre,materia,calificacion)
            VALUES('$nombre','$materia','$calificacion')";

    mysqli_query($conexion,$sql);

    echo "<script>alert('Calificación guardada correctamente')</script>";
}

$sql2 = "SELECT * FROM calificaciones";
$resultado = mysqli_query($conexion,$sql2);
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
    <h1>Capturar Calificaciones 📚</h1>

    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre del alumno" required>

        <input type="text" name="materia" placeholder="Materia" required>

        <input type="number" name="calificacion" placeholder="Calificación" required>

        <button type="submit" name="guardar">
            Guardar Calificación
        </button>
    </form>

    <br><br>

    <table border="1">
        <tr>
            <th>Alumno</th>
            <th>Materia</th>
            <th>Calificación</th>
        </tr>

        <?php while($fila=mysqli_fetch_array($resultado)){ ?>
        <tr>
            <td><?php echo $fila['nombre']; ?></td>
            <td><?php echo $fila['materia']; ?></td>
            <td><?php echo $fila['calificacion']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <br><br>

    <img src="https://img.freepik.com/free-vector/data-report-illustration_114360-883.jpg" width="300">
</div>