<?php
include("conexion.php");

$carreraSeleccionada = "";

if(isset($_POST['guardar'])){
    $nombre = $_POST['nombre'];
    $carrera = $_POST['carrera'];
    $materia = $_POST['materia'];
    $calificacion = $_POST['calificacion'];

    $sql = "INSERT INTO calificaciones(nombre,carrera,materia,calificacion)
            VALUES('$nombre','$carrera','$materia','$calificacion')";

    mysqli_query($conexion,$sql);

    echo "<script>alert('Calificación guardada correctamente')</script>";
}

if(isset($_POST['carrera'])){
    $carreraSeleccionada = $_POST['carrera'];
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

<!-- SELECT CARRERA -->
<select name="carrera" onchange="this.form.submit()" required>
<option value="">Selecciona carrera</option>
<option value="Sistemas" <?php if($carreraSeleccionada=="Sistemas") echo "selected"; ?>>Sistemas</option>
<option value="Contabilidad" <?php if($carreraSeleccionada=="Contabilidad") echo "selected"; ?>>Contabilidad</option>
<option value="Administracion" <?php if($carreraSeleccionada=="Administracion") echo "selected"; ?>>Administración</option>
<option value="Industrias" <?php if($carreraSeleccionada=="Industrias") echo "selected"; ?>>Industrias</option>
</select>

<!-- SELECT MATERIAS -->
<?php if($carreraSeleccionada != ""){ 
    $materias = mysqli_query($conexion,"SELECT * FROM materias WHERE carrera='$carreraSeleccionada'");
?>
<select name="materia" required>
<option value="">Selecciona materia</option>
<?php while($m=mysqli_fetch_array($materias)){ ?>
<option><?php echo $m['nombre']; ?></option>
<?php } ?>
</select>
<?php } ?>

<input type="number" name="calificacion" placeholder="Calificación" required>

<button type="submit" name="guardar">
Guardar Calificación
</button>

</form>

<br><br>

<table border="1">
<tr>
<th>Alumno</th>
<th>Carrera</th>
<th>Materia</th>
<th>Calificación</th>
</tr>

<?php while($fila=mysqli_fetch_array($resultado)){ ?>
<tr>
<td><?php echo $fila['nombre']; ?></td>
<td><?php echo $fila['carrera']; ?></td>
<td><?php echo $fila['materia']; ?></td>
<td><?php echo $fila['calificacion']; ?></td>
</tr>
<?php } ?>

</table>

</div>