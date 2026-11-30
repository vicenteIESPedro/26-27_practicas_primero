<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

mysqli_report(MYSQLI_REPORT_OFF);

//controlador

//datos basicos

$usuario=getenv("MYSQL_USER");
$contrasenia=getenv("MYSQL_PASSWORD");
$servidor="localhost:3307";
$basedatos="practicas_primero";//getenv("MYSQL_DATABASE");


$bd = mysqli_connect($servidor, $usuario, $contrasenia,$basedatos);
if (!$bd)
    {
        paginaerror("No se ha podido conectar a la base de datos");
        exit;
    }
$bd->set_charset("utf8");

$consulta = mysqli_query($bd, "SELECT * from personas");

$fila = mysqli_fetch_assoc($consulta);


//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("BASE datos");
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{
    ?>
    <!-- esto va en el head -->
     <?php   



}

//vista
function cuerpo()
{
?>
    <br><br>

<?php
}


