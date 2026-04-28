<?php
session_start();

if($_POST){
    $user=$_POST['usuario'];
    $pass=$_POST['password'];

    if($user=="admin" && $pass=="1234"){
        $_SESSION['usuario']=$user;
        header("Location: dashboard.php");
    }else{
        $error="Datos incorrectos";
    }
}
?>

<link rel="stylesheet" href="estilos.css">

<body class="login-body">
<div class="login-box">
    <h1>MAYSYSTEM</h1>
    <h3>Control Escolar</h3>

    <?php if(isset($error)){ echo $error; } ?>

    <form method="POST">
        <input type="text" name="usuario" placeholder="Usuario">
        <input type="password" name="password" placeholder="Contraseña">
        <button type="submit">Iniciar Sesión</button>
    </form>
</div>
</body>