<?php
$servername = "localhost";
$database = "vitacora0";
$username = "root";
$password = "";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
/*echo "Connected successfully";*/

//mysqli_close($conn);




if (isset($_POST["enviar_inicio"])) {

    if (!empty($_POST["name_user"]) && (!empty($_POST["pass_user"]))) {

        $nombre = $_POST["name_user"];
        $contra = $_POST["pass_user"];

        $sql = "SELECT nombre FROM usuarios WHERE nombre = '$nombre' and pass = '$contra'";

        $result = mysqli_query($conn, $sql);

        setcookie("usuario", $nombre, time() +3600,"/");   

        if (mysqli_num_rows($result) > 0) {
            header('Location: perfil.php');

        } else {
            
            echo "<script>alert ('Error al iniciar sesión')</script>";

        }

    }
}
if (isset($_POST["enviar_registro"])) {

    if (!empty($_POST["email_user"]) && (!empty($_POST["name_user"])) && (!empty($_POST["pass_user"])) ) {

        $email = $_POST["email_user"];
        $nombre = $_POST["name_user"];
        $contra = $_POST["pass_user"];

        $sql = "SELECT nombre FROM usuarios WHERE nombre = '$nombre' and  email = '$email'";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            /*header('Location: index.php');*/
            echo "<script>alert ('Ya existe ese usuario')</script>";

        } else {
            $sql = "INSERT INTO usuarios (nombre, email, pass) VALUES ('$nombre', '$email', '$contra')";
            $result = mysqli_query($conn, $sql);
            
            echo "<script>alert ('Usuario registrado con éxito')</script>";
           
        }


    }
}

