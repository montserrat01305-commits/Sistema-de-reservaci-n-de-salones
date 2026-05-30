<?php

require_once("conexion.php");

use MongoDB\BSON\ObjectId;

// COLECCION
$coleccion = $bd->reservaciones;

// CANCELAR RESERVACION
if(isset($_GET['cancelar'])){

    $id = $_GET['cancelar'];

    // ACTUALIZAR
    $coleccion->updateOne(

        [
            "_id" => new ObjectId($id)
        ],

        [
            '$set' => [

                "estatus" => "Cancelada"

            ]
        ]

    );
    // REDIRECCION
    header("Location: ver_reservaciones.php");
    exit();
}

// CONSULTAR
$reservaciones = $coleccion->find();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservaciones</title>

    <style>

       body{
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg, #74ebd5, #ACB6E5);
    margin: 0;
    padding: 30px;
}

.container{
    background: #f8f9fa;
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0px 6px 20px rgba(0,0,0,0.15);
}

h1{
    text-align: center;
    color: #222;
    margin-bottom: 25px;
}

table{
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 12px;
    background: white;
}

th{
    /*background: linear-gradient(135deg, #17a2b8, #138496);*/
    background: #007bff;
    color: white;
    padding: 15px;
    font-size: 16px;
}

td{
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

tr:hover{
    background: #f1f7ff;
    transition: 0.2s;
}

.btn-regresar{
    background: #007bff;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    margin-bottom: 20px;
    transition: 0.3s;
}

.btn-regresar:hover{
    background: #0056b3;
}

.btn-cancelar{
    background: #d1dc35;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.btn-cancelar:hover{
    background: #b02a37;
    transform: scale(1.05);
}

.estado-activa{
    color: #28a745;
    font-weight: bold;
}

.estado-cancelada{
    color: #dc3545;
    font-weight: bold;
}

    </style>

</head>
<body>

    <div class="container">

        <h1>Reservaciones</h1>

        <a href="index.php">

            <button class="btn-regresar">
                ← Regresar
            </button>

        </a>

        <table>

            <tr>

                <th>Salón</th>
                <th>Clientes</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Días</th>
                <th>Motivo</th>
                <th>Estatus</th>
                <th>Total</th>
                <th>Acciones</th>

            </tr>

            <?php foreach($reservaciones as $reserva){ ?> 

                <tr>

                    <td>
                        <?php echo $reserva['salon']; ?>
                    </td>

                    <td>
                        <?php echo $reserva['cliente']; ?>
                    </td>

                    <td>
                        <?php echo $reserva['fecha_inicio']; ?>
                    </td>

                    <td>
                        <?php echo $reserva['fecha_fin']; ?>
                    </td>

                    <td>
                        <?php echo $reserva['dias']; ?>
                    </td>

                    <td>
                        <?php echo $reserva['motivo']; ?>
                    </td>

                    <td>

                        <?php if($reserva['estatus'] == 'Activa'){ ?>

                            <span class="estado-activa">
                                <?php echo $reserva['estatus']; ?>
                            </span>

                        <?php }else{ ?>

                            <span class="estado-cancelada">
                                <?php echo $reserva['estatus']; ?>
                            </span>

                        <?php } ?>

                    </td>

                    <td>
                        $<?php echo number_format($reserva['total_pagar'], 2); ?>
                    </td>

                    <td>

                        <?php if($reserva['estatus'] == 'Activa'){ ?>

                            <a href="ver_reservaciones.php?cancelar=<?php echo $reserva['_id']; ?>"

                            onclick="return confirm('¿Cancelar reservación?')">

                                <button class="btn-cancelar">
                                    Cancelar
                                </button>

                            </a>

                        <?php }else{ ?>

                            Reservación cancelada

                        <?php } ?>

                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>

</body>
</html>