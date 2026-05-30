<?php

require 'vendor/autoload.php';

$cliente = new MongoDB\Client("mongodb://localhost:27017");

$bd = $cliente->reservacion_salones;

?>