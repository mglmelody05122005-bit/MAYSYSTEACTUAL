<?php
include("conexion.php");

if(isset($_POST['guardar'])){
    $nombre = $_POST['nombre'];
    $grado = $_POST['grado'];

    $sql = "INSERT INTO alumnos(nombre, grado)
            VALUES('$nombre','$grado')";

    mysqli_query($conexion,$sql);

    echo "<script>alert('Alumno guardado correctamente')</script>";
}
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
    <h1>Agregar Alumno</h1>

    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre del alumno" required>

        <input type="text" name="grado" placeholder="Grado" required>

        <button type="submit" name="guardar">Guardar Alumno</button>
    </form>

    <img src="https://img.freepik.com/free-vector/student-learning-concept-illustration_114360-6186.jpg" width="250">
</div>