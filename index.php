<?php

    // namescape
    namespace App\Index;

    // Iniciar la sesión
    session_start();


    // Se inicializan las variables de sesión
    $_SESSION['datosbanco'] = [];           // Es el array de las personas
    $_SESSION['personasbanco'] = [];        // Datos del formulario


    // Se crean variables de sesión para la ruta de los archivos y la ruta del servidor
    $_SESSION['ruta'] = __DIR__;
    $_SESSION['servidor'] = "http://localhost/CIFO/10_LibreriaPDO/";

   
    // Redirigir al frontcontroller
    $servidor = $_SESSION['servidor'];
    header("Location:$servidor/servicios/controladores/frontcontroller.php");

    
    

?>