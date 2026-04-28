<?php
include("conexion.php");

/* guardar inscripción */
if(isset($_POST['inscribir'])){
    $nombre = $_POST['nombre'];
    $grado = $_POST['grado'];

    $sql = "INSERT INTO inscripciones(nombre, grado)
            VALUES('$nombre','$grado')";

    mysqli_query($conexion,$sql);

    echo "<script>alert('Alumno inscrito correctamente')</script>";
}

/* mostrar inscripciones */
$sql2 = "SELECT * FROM inscripciones";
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
    <h1>Inscribir Alumno ✨</h1>

    <form method="POST">
        <input 
            type="text"
            name="nombre"
            placeholder="Nombre del alumno"
            required
        >

        <input 
            type="text"
            name="grado"
            placeholder="Grado o carrera"
            required
        >

        <button type="submit" name="inscribir">
            Inscribir
        </button>
    </form>

    <br><br>

    <h2>Alumnos Inscritos</h2>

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

    <img src="https://img.freepik.com/free-vector/online-certification-illustration_23-2148575636.jpg" width="250">
</div>