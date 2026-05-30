<?php

require_once("conexion.php");

// OBTENER COLECCION
$coleccion = $bd->salones;

// CONSULTAR DOCUMENTOS
$salones = $coleccion->find();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservación de Salones</title>

    <style>

        body{
    font-family: Arial, Helvetica, sans-serif;
   background: linear-gradient(135deg, #74ebd5, #ACB6E5); /*Fondo con degradado*/
    /*background: #007bff;*/
    margin: 0;
    padding: 30px;
}

.container{
    background: #f8f9fa; /*caja*/
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0px 6px 20px rgba(0,0,0,0.15);
}

h1{
    text-align: center;
    color: #222;
    margin-bottom: 25px;
    font-size: 42px;
}

table{
    width: 100%; /*que toda la tabala ocupe todo el ancho*/
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 12px;
    background: white;
}

th{
   /* background: linear-gradient(135deg, #007bff, #0056b3);*/
    background: #007bff;
    color: white;
    padding: 15px;
    font-size: 16px;
}

td{
    padding: 14px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

tr:hover{
    background: #f1f7ff; /*cambia de color sobre el lugar*/
    transition: 0.2s;
}

button{
    padding: 10px 15px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

button:hover{
    transform: scale(1.05);
}

.btn-agregar{
    background: #28a745;
    color: white;
    margin-bottom: 20px;
}

.btn-agregar:hover{
    background: #218838;
}

.btn-editar{
    background: #ffc107;
    color: black;
}

.btn-editar:hover{
    background: #e0a800;
}

.btn-eliminar{
    background: #dc3545;
    color: white;
}

.btn-eliminar:hover{
    background: #c82333;
}

.btn-reservar{
    background: #17a2b8;
    color: white;
}

.btn-reservar:hover{
    background: #138496;
}

.estado-disponible{
    color: #28a745;
    font-weight: bold;
}

    </style>

</head>
<body>

  <div class="container">
    <h1>Salones Disponibles</h1>
            <a href="agregar_salon.php">

                     <button class="btn-agregar">
                       + Agregar Salón
                    </button>

           </a>
           <a href="ver_reservaciones.php">

                <button class="btn-reservar">
                Ver Reservaciones
                </button>

            </a>          
    <table>
        <tr>
            <th>Nombre</th>
            <th>Capacidad</th>
            <th>Ubicación</th>
            <th>Precio / Dia</th>
            <th>Equipos</th>
            <th>Estatus</th>
            <th>Acciones</th>
        </tr>

        <?php foreach($salones as $salon){ ?>  <!-- Recorre TODOS los documentos obtenidos de MongoDB -->

            <tr>
                <td>
                    <?php echo $salon['nombre']; ?>
                </td>

                <td>
                    <?php echo $salon['capacidad']; ?>
                </td>

                <td>
                    <?php echo $salon['ubicacion']; ?>
                </td>
            <td>
             $
             <?php 
            echo isset($salon['precio_dia']) /*isset, verifica si existe */
             ? number_format($salon['precio_dia'], 2) /*Formatea el número con 2 decimales. */
            : "0.00";
             ?>
            </td>
              <td>
                <?php
                echo implode(", ", $salon['equipos']->getArrayCopy()); /*Convierte el arreglo BSON de MongoDB a arreglo PHP, implude une los elementos de un areglo */
                ?>
                </td>

                <td class="estado-disponible">
                 <?php echo $salon['estatus']; ?>
                </td>

                <td>
                    <a href="editar_salon.php?id=<?php echo $salon['_id']; ?>">
                    <button class="btn-editar">
                    Editar
                    </button>
                    </a>
<a href="editar_salon.php?eliminar=<?php echo $salon['_id']; ?>"
   onclick="return confirm('¿Deseas eliminar este salón?') 
            && confirm('¿Estás completamente seguro de eliminarlo?')">

    <button class="btn-eliminar">
        - Eliminar
    </button>
</a>

                    <a href="reservar_salon.php?id=<?php echo $salon['_id']; ?>">

                    <button class="btn-reservar">
                    Reservar
                    </button>
                    </a>
                    
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>