<?php
if(isset($_POST["btnEditar"]))
{


    $_SESSION["mensaje_accion"]="¡¡ La nota con id_nota='".$_POST["btnEditar"]."' ha sido cambiada con éxito !!";
    $_SESSION["alumno"]=$_POST["alumno"];
    header("Location:index.php");
    exit;
}

if(isset($_POST["btnBorrar"]))
{


    $_SESSION["mensaje_accion"]="¡¡ La nota con id_nota='".$_POST["btnBorrar"]."' ha sido cambiada con éxito !!";
    $_SESSION["alumno"]=$_POST["alumno"];
    header("Location:index.php");
    exit;
}

if(isset($_POST["btnCalificar"]))
{
    $error_form=$_POST["nota"]=="" || !is_numeric($_POST["nota"]) || $_POST["nota"]<0 || $_POST["nota"]>10;
    if(!$error_form)
    {
         try
        {
            $consulta="insert into notas (profesor,alumno,asignatura,nota) values('".$datos_usu_log["id_usuario"]."','".$_POST["alumno"]."','".$_POST["asignatura"]."','".$_POST["nota"]."')";
            mysqli_query($conexion,$consulta);
        }
        catch(Exception $e)
        {
            mysqli_close($conexion);
            session_destroy();
            die(error_page("Examen3 26-27","<h1>Examen3 26-27</h1><p>Error al hacer la consulta: ".$e->getMessage()."</p>"));
        }
        $_SESSION["mensaje_accion"]="¡¡ Nota calificada con éxito !!";
        $_SESSION["alumno"]=$_POST["alumno"];
        header("Location:index.php");
        exit;
    }
}



if(isset($_SESSION["alumno"]))
{
    $_POST["alumno"]=$_SESSION["alumno"];
    unset($_SESSION["alumno"]);
}



if(isset($_POST["alumno"]))
{
    try
    {
        $consulta="select id_nota, profesor, nota , denominacion from notas JOIN asignaturas ON asignatura=id_asignatura where alumno='".$_POST["alumno"]."'";
        $resultado_notas_alumno=mysqli_query($conexion,$consulta);
    }
    catch(Exception $e)
    {
        mysqli_close($conexion);
        session_destroy();
        die(error_page("Examen3 26-27","<h1>Examen3 26-27</h1><p>Error al hacer la consulta: ".$e->getMessage()."</p>"));
    }


    try
    {
        $consulta="select id_asignatura, denominacion from asignaturas where id_asignatura not in(select asignatura from notas where alumno='".$_POST["alumno"]."')";
        $resultado_asig_noeval=mysqli_query($conexion,$consulta);
    }
    catch(Exception $e)
    {
        mysqli_close($conexion);
        session_destroy();
        die(error_page("Examen3 26-27","<h1>Examen3 26-27</h1><p>Error al hacer la consulta: ".$e->getMessage()."</p>"));
    }



}


try
{
    $consulta="select id_usuario, nombre from usuarios where tipo='alumno'";
    $resultado_alumnos=mysqli_query($conexion,$consulta);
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
        .mensaje{color:blue;font-size:1.25rem}
        .error{color:red}
    </style>
</head>
<body>
    <h1>Examen3 26-27</h1>
    <form action="index.php" method="post">
        <p>Bienvenido <strong><?php echo $datos_usu_log["nombre"];?></strong> - <button type="submit" class='enlace' name="btnCerrarSesion">Salir</button></p>
    </form>
    <?php
    if(mysqli_num_rows($resultado_alumnos)>0)
    {
    ?>
        <form action="index.php" method="post">
            <p>
                <label for="alumno">Seleccione un alumno: </label>
                <select name="alumno" id="alumno">
                <?php
                while($tupla=mysqli_fetch_assoc($resultado_alumnos))
                {
                    if(isset($_POST["alumno"]) && $_POST["alumno"]==$tupla["id_usuario"])
                    {
                        echo "<option selected value='".$tupla["id_usuario"]."'>".$tupla["nombre"]."</option>";
                        $nombre_alumno_selec=$tupla["nombre"];
                    }
                    else
                        echo "<option value='".$tupla["id_usuario"]."'>".$tupla["nombre"]."</option>";
                }
                ?>
                </select>
                <button type="submit" name="btnVerNotas">Ver Notas</button>
            </p>
        </form>
    <?php
        if(isset($_POST["alumno"]))
        {
            echo "<h2>Notas en las asignaturas evaluadas al alumno: ".$nombre_alumno_selec."</h2>";
            echo "<table>";
            echo "<tr><th>Asignatura</th><th>Nota</th><th>Acción</th></tr>";
            while($tupla=mysqli_fetch_assoc($resultado_notas_alumno))
            {
                echo "<tr>";
                echo "<td>".$tupla["denominacion"]."</td>";
                echo "<td>".$tupla["nota"]."</td>";
                if($tupla["profesor"]==$datos_usu_log["id_usuario"])
                {
                    echo "<td><form action='index.php' method='post'><input type='hidden' name='alumno' value='".$_POST["alumno"]."'><button type='submit' class='enlace' name='btnEditar' value='".$tupla["id_nota"]."'>Editar</button> - <button type='submit' class='enlace' name='btnBorrar' value='".$tupla["id_nota"]."'>Borrar</button></form></td>";
                }
                else
                    echo "<td> - </td>";
                echo "</tr>";
            }
            echo "</table>";

            mysqli_free_result($resultado_notas_alumno);

            if(isset($_SESSION["mensaje_accion"]))
            {
                echo "<p class='mensaje'>".$_SESSION["mensaje_accion"]."</p>";
                unset($_SESSION["mensaje_accion"]);
            }


            /// Montar o no montar formulario para calificar 

            if(mysqli_num_rows($resultado_asig_noeval)>0)
            {
            ?>
                <h3>Al alumno <?php echo $nombre_alumno_selec;?> aún le quedan asignaturas por calificar:</h3>
                <form method="post" action="index.php">
                    <p>
                        <label for="asignatura">Elija un asignatura</label>
                        <select id="asignatura" name="asignatura">
                        <?php
                            while($tupla=mysqli_fetch_assoc($resultado_asig_noeval))
                            {
                                if(isset($_POST["asignatura"]) && $_POST["asignatura"]==$tupla["id_asignatura"])
                                    echo "<option selected value='".$tupla["id_asignatura"]."'>".$tupla["denominacion"]."</option>";
                                else
                                    echo "<option value='".$tupla["id_asignatura"]."'>".$tupla["denominacion"]."</option>";
                            }
                        ?>
                        </select>
                    </p>
                    <p>
                        <label for="nota">Introduzca una nota ( valor entre 0 y 10 ambos inclusive): </label>
                        <input type="text" name="nota" id="nota" value="<?php if(isset($_POST["nota"])) echo $_POST["nota"];?>">
                        <?php
                        if(isset($_POST["btnCalificar"]) && $error_form)
                        {
                            echo "<span class='error'> * Valor no válido para una nota</span>";
                        }
                        ?>
                    </p>
                    <p>
                        <button type="submit" name="btnCalificar">Calificar</button>
                    </p>
                    <input type="hidden" name="alumno" value="<?php echo $_POST["alumno"];?>">
                </form>

            <?php
            }
            else
                echo "<h3>Al alumno ".$nombre_alumno_selec." no le quedan asignaturas de la BD por calificar.</h3>";

            mysqli_free_result($resultado_asig_noeval);
        }

    }
    else
    {
        echo "<p>En estos momentos no tenemos registrados ningún alumno en la BD</p>";
    }
    mysqli_free_result($resultado_alumnos);
    ?>
</body>
</html>