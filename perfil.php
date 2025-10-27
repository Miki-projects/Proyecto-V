<?php
if (isset($_COOKIE["usuario"])) {

    echo "Hola " . htmlspecialchars($_COOKIE["usuario"]) . " ^^ ";
}
/* */


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil</title>
    <link rel="stylesheet" href="estilos-perfil.css">
</head>

<!-- Recargar la página cada 1 segundo -->

<script>
    setTimeout(() => { location.reload(); }, 1000);
</script>


<body>
    <header>
        <nav>
            Vitacora
        </nav>
    </header>

    <main>

        <section>

            <div id="caja_foto">

                <img id="foto_perfil" src="foto_perfil.jpg">

            </div>

            <nav id="menu_nav">

                <ul>
                    <li>PERFIL</li>
                    <li>LISTAS</li>
                    <li>AMIGOS</li>
                    <li>RESEÑAS</li>
                    <li>NOTICIAS</li>
                </ul>


            </nav>

            <div id="menu_bus">
                <input type="text" id="busqueda" placeholder="Buscar juego">
            </div>



            <div id="menu_lista">
                <input type="submit" id="lista" name="Crear nueva lista" value="Crear lista">
            </div>


        </section>

        <div id="principal">


            <aside>
                <ul>
                    <li>
                        <input type="submit" id="edi_per" name="Editar perfil" value="Editar perfil">
                    </li>
                    <li>
                        JUGANDO
                        <br> <!-- Acceder al dato de JUGANDO--> DATO
                    </li>


                    <li>
                        COMPLETADOS

                        <br> <!-- Acceder al dato de COMPLETADOS--> DATO
                    </li>
                    <li>
                        DESEADOS

                        <br> <!-- Acceder al dato de DESEADOS--> DATO
                    </li>
                </ul>
            </aside>

            <article>

                <div class="elemento">
                    FAVORITOS <!-- Acceder a los favoritos del usuario --->

                </div>

                <div class="elemento">
                    LISTAS DEL USUARIO <!-- Acceder a las listas del usuario --->

                </div>

                <div class="elemento">
                    JUGADOS <!-- Acceder a los "jugados" del usuario --->

                </div>

                <div class="elemento">
                    RESEÑAS <!-- Acceder a los reseñas del usuario --->

                </div>

            </article>


        </div>

    </main>
</body>

</html>