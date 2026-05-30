<?php

require_once("conexion.php");

// COLECCION
$coleccion = $bd->reservaciones;

// ELIMINAR TODAS
$coleccion->deleteMany([]);

// MENSAJE
echo "Reservaciones eliminadas";

?>