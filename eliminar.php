<?php
include("conexion.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "DELETE FROM alumnos WHERE id='$id'";
    mysqli_query($conexion,$sql);

    echo "<script>alert('Alumno eliminado correctamente')</script>";
}

$sql2 = "SELECT * FROM alumnos";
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
    <h1>Eliminar Alumno 🗑️</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Grado</th>
            <th>Acción</th>
        </tr>

        <?php while($fila=mysqli_fetch_array($resultado)){ ?>
        <tr>
            <td><?php echo $fila['id']; ?></td>
            <td><?php echo $fila['nombre']; ?></td>
            <td><?php echo $fila['grado']; ?></td>
            <td>
                <a href="eliminar.php?id=<?php echo $fila['id']; ?>">
                    <button>Eliminar</button>
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>