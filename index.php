<?php
include 'conexion.php';

//Leer contenido del archivo SQL

$sql = file_get_contents('create_db.sql');

if ($conn->multi_query($sql)) {

    do {

    } while ($conn->more_results() && $conn->next_result());
    //echo "Tablas creadas correctamente.<br>";

} else {
    echo "Error al crear tablas: ", $conn->error;
}
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitacora</title>
    <link rel="stylesheet" href="estilos-intro.css">
</head>

<body>
    <header>
        <nav>
            Vitácora
        </nav>
    </header>

    <main>
        <section>
            <div id="box_sec">
                <form id="form_box" action="" method="post">
                    <h1>Iniciar sesión</h1>
                    <label for="name_user">Usuario</label>
                    <input type="text" id="name_user" name="name_user">
                    <br>
                    <label for="pass_user">Contraseña</label>
                    <input type="password" id="pass_user" name="pass_user">
                    <br>
                    <input type="submit" name="enviar_inicio" value="Enviar">

                </form>
            </div>
            </br>
            <div id="box_sec">
                <form  id="form_box" action="" method="post">
                    <h1>Registro</h1>
                    <label for="email_user">Correo</label>
                    <input type="email" id="email_user" name="email_user">
                    <br>
                    <label for="name_user">Usuario</label>
                    <input type="text" id="name_user" name="name_user">
                    <br>
                    <label for="pass_user">Contraseña</label>
                    <input type="password" id="pass_user" name="pass_user">
                    <br>
                    <input type="submit" name="enviar_registro" value="Enviar">

                </form>
            </div>

        </section>
    </main>


    <footer>ENLACES</footer>


</body>

</html>