<?php
session_name("Examen3_Curso26_27");
session_start();

require "src/funciones_ctes.php";

if (isset($_POST["btnCerrarSesion"])) {
    session_destroy();
    header("Location:index.php");
    exit;
}

if (isset($_SESSION["usuario"])) {
    //Estoy logueado

    require "src/seguridad.php";

    if ($datos_usu_log["tipo"] == "alumno")
        require "vistas/vista_alumno.php";
    else
        require "vistas/vista_profesor.php";


    mysqli_close($conexion);
} else {
    //No estoy logueado
    require "vistas/vista_login.php";
}
