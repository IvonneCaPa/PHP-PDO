<?php

    // namescape
    namespace servicios\controladores;


    // Activar variables de sesión
    $ruta = $_SESSION['ruta'];
    $servidor = $_SESSION['servidor'];


    //incorporar la clase del controlador
    require_once("$ruta/servicios/controladores/class/bancocontroller.php");

    // importamos la clase de BancoController usando namescape

use BancoController as GlobalBancoController;
use servicios\controladores\class\BancoController;

    
    //Evaluamos la peticion
    try {
        //recuperar petición del formulario
        $peticion = $_POST['peticion'] ?? null;
        
        //recuperar datos de la petición
        $idpersona = trim($_POST['idpersona'] ?? null);
        $nif = trim($_POST['nif' ?? null]);
        
        //instanciar el controlador
        $banco = new GlobalBancoController();
        
        //validar petición correcta
        switch ($peticion) {
            # Alta
            case 'POST':
                //validarDatos($datos);
                

                break;
            case 'consulta':
                # code...
                break;
            case 'modificacion':
                # code...
                break;
            case 'baja':
                # code...
                break;
            case 'OPTIONS':
                # code...
                break;
            default:
                # code...
                break;
        }
    } catch (\Throwable $th) {
       
    }

    try {
        //enviar siempre el array de personas 
                
        //llamada al método del controlador
       
    } catch (\Throwable $th) {
       
    }

    //carga de la vista con los datos de la respuesta

    
    
    

?>
