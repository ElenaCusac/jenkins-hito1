<?php
try
{
    $consulta="select denominacion, nombre , nota from notas JOIN usuarios ON profesor=id_usuario JOIN asignaturas ON asignatura=id_asignatura where alumno='".$datos_usu_log["id_usuario"]."'";
    $resultado_notas=mysqli_query($conexion,$consulta);
}
catch(Exception $e)
{
    mysqli_close($conexion);
    session_destroy();
    die(error_page("Examen3 26-27","<h1>Examen3 26-27</h1><p>Error al hacer la consulta: ".$e->getMessage()."</p>"));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen3 26-27</title>
    <style>
        .enlace{border:none;background:none;color:blue;text-decoration: underline;cursor: pointer;}
        table, td, th{border:1px solid black}
        table{width:90%;margin:0 auto; border-collapse:collapse; text-align: center;}
        th{background-color:#CCC}
    </style>
</head>
<body>
    <h1>Examen3 26-27</h1>
    <form action="index.php" method="post">
        <p>Bienvenido <strong><?php echo $datos_usu_log["nombre"];?></strong> - <button type="submit" class='enlace' name="btnCerrarSesion">Salir</button></p>
    </form>
    <?php
    if(mysqli_num_rows($resultado_notas)>0)
    {
        echo "<h3>Estas son tus asignaturas calificadas hasta el momento:</h3>";
        echo "<table>";
        echo "<tr><th>Asignatura</th><th>Profesor</th><th>Nota</th></tr>";
        while($tupla=mysqli_fetch_assoc($resultado_notas))
        {
            echo "<tr>";
            echo "<td>".$tupla["denominacion"]."</td>";
            echo "<td>".$tupla["nombre"]."</td>";
            echo "<td>".$tupla["nota"]."</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    else
    {
        echo "<h3>Todavía no tienes asignaturas calificadas</h3>";
    }
    mysqli_free_result($resultado_notas);
    ?>
</body>
</html>