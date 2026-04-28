<?php
include("conexion.php");

/* contar alumnos reales */
$consultaAlumnos = mysqli_query($conexion, "SELECT COUNT(*) as total FROM alumnos");
$datosAlumnos = mysqli_fetch_assoc($consultaAlumnos);

/* contar inscripciones reales */
$consultaIns = mysqli_query($conexion, "SELECT COUNT(*) as total FROM inscripciones");
$datosIns = mysqli_fetch_assoc($consultaIns);

/* contar calificaciones reales */
$consultaCal = mysqli_query($conexion, "SELECT COUNT(*) as total FROM calificaciones");
$datosCal = mysqli_fetch_assoc($consultaCal);
?>

<link rel="stylesheet" href="estilos.css">

<div class="sidebar">
    <h2>MAYSYSTEM</h2>
    <p style="text-align:center;">Control Escolar</p>

    <a href="dashboard.php">🏠 Inicio</a>
    <a href="alumnos.php">👩‍🎓 Agregar Alumno</a>
    <a href="inscribir.php">📝 Inscribir Alumno</a>
    <a href="consultar.php">🔍 Consultar Alumno</a>
    <a href="eliminar.php">🗑️ Eliminar Alumno</a>
    <a href="calificaciones.php">📚 Calificaciones</a>
    <a href="cerrar.php">🚪 Cerrar sesión</a>
</div>

<div class="content">
    <h1>¡Bienvenida Administradora! 💖</h1>

    <div class="card">
        <h2><?php echo $datosAlumnos['total']; ?></h2>
        <p>Alumnos Registrados</p>
    </div>

    <div class="card">
        <h2><?php echo $datosIns['total']; ?></h2>
        <p>Inscripciones</p>
    </div>

    <div class="card">
        <h2><?php echo $datosCal['total']; ?></h2>
        <p>Calificaciones</p>
    </div>

    <br><br>

    <img src="https://img.freepik.com/free-vector/cute-girl-studying_1308-134079.jpg" width="300">
</div>