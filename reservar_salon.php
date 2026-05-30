<?php

require_once("conexion.php");

use MongoDB\BSON\ObjectId;

// OBTENER ID
$id = $_GET['id'];

// COLECCION SALONES
$coleccion = $bd->salones;

// BUSCAR SALON
$salon = $coleccion->findOne([

    "_id" => new ObjectId($id)

]);

// SI SE ENVIO EL FORMULARIO
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    // DATOS
    $salon_id = $_POST['salon_id'];
    $salon_nombre = $_POST['salon'];
    $cliente = $_POST['cliente'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $motivo = $_POST['motivo'];

    // COLECCION RESERVACIONES
    $coleccion_reservaciones = $bd->reservaciones;

    // COLECCION CLIENTES
    $coleccion_clientes = $bd->clientes;

    // BUSCAR SALON
    $datosSalon = $coleccion->findOne([
        "nombre" => $salon_nombre
    ]);

    // PRECIO POR DIA
    $precio_dia = $datosSalon['precio_dia'];

    // CONVERTIR FECHAS
    $inicio = strtotime($fecha_inicio);

    $fin = strtotime($fecha_fin);

    // VALIDAR FECHAS
    if($fin < $inicio){

        echo "
        <script>
            alert('La fecha final no puede ser menor a la inicial');
            window.history.back();
        </script>
        ";
        exit();
    }

    // CALCULAR DIAS
    $dias = ($fin - $inicio) / 86400;

    // MINIMO 1 DIA
    if($dias == 0){
        $dias = 1;
    }

    // TOTAL
    $total_pagar = $dias * $precio_dia;

    // VALIDAR RESERVACION
    $existe = $coleccion_reservaciones->findOne([

        "salon" => $salon_nombre,
        "estatus" => "Activa",
        '$or' => [
            [
                "fecha_inicio" => ['$lte' => $fecha_fin],
                "fecha_fin" => ['$gte' => $fecha_inicio]
            ]
        ]
    ]);

    // SI EXISTE
    if($existe){
        echo "
        <script>
            alert('El salón ya está reservado en esas fechas');
            window.location.href='ver_reservaciones.php';
        </script>
        ";
        exit();
    }
    // GUARDAR CLIENTE
    $coleccion_clientes->insertOne([

    "nombre" => $cliente,
    "telefono" => $telefono,
    "correo" => $correo
    ]);

    // INSERTAR
    $coleccion_reservaciones->insertOne([

        "salon_id" => $salon_id,
        "salon" => $salon_nombre,
        "cliente" => $cliente,
        "telefono" => $telefono,
        "correo" => $correo,
        "fecha_inicio" => $fecha_inicio,
        "fecha_fin" => $fecha_fin,
        "motivo" => $motivo,
        "estatus" => "Activa",
        "precio_dia" => $precio_dia,
        "dias" => $dias,
        "total_pagar" => $total_pagar
    ]);

    // REDIRECCION
    header("Location: ver_reservaciones.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar Salón</title>

        <a href="index.php">
        <button class="btn-regresar">
            ← Regresar
        </button>
        </a>
    <style>

 body{
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg, #74ebd5, #ACB6E5);
    margin: 0;
    padding: 40px;
}

form{
    background: white;
    width: 450px;
    margin: auto;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
}

h2{
    text-align: center;
    color: #333;
    margin-bottom: 25px;
    font-size: 32px;
}

label{
    font-weight: bold;
    color: #444;
    display: block;
    margin-top: 15px;
    margin-bottom: 5px;
}

input{
    width: 100%;
    padding: 14px;
    border: 1px solid #ccc;
    border-radius: 12px;
    font-size: 15px;
    box-sizing: border-box;
    transition: 0.3s;
}

input:focus{
    border-color: #17a2b8;
    outline: none;
    box-shadow: 0px 0px 8px rgba(23,162,184,0.4);
}

button{
    width: 100%;
    padding: 15px;
    margin-top: 25px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #17a2b8, #138496);
    color: white;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover{
    transform: scale(1.03);
    box-shadow: 0px 6px 15px rgba(0,0,0,0.2);
}

.btn-regresar{

     background: #007bff;
     color: white;

     width: auto;      /* evita que ocupe todo el ancho */
    padding: 10px 20px;
    font-size: 15px;
    border-radius: 8px;
        }

    </style>

</head>
<body>

<form method="POST">

    <h2>Reservar Salón</h2>
    <input type="hidden" name="salon_id"
    value="<?php echo $salon['_id']; ?>">

    <label>Salón</label>
    <input type="text" name="salon"
    value="<?php echo $salon['nombre']; ?>" readonly>

    <label>Nombre Cliente</label>
    <input type="text" name="cliente"
    placeholder="Nombre del cliente" required>

    <label>Teléfono</label>
   <input type="text" name="telefono"
    placeholder="Teléfono"
    pattern="[0-9]{10}"
    maxlength="10"
    required>

    <label>Correo</label>
    <input type="email" name="correo"
    placeholder="Correo electrónico">

    <label>Fecha inicio</label>
    <input type="date" name="fecha_inicio" required>

    <label>Fecha fin</label>
    <input type="date" name="fecha_fin" required>

    <label>Motivo</label>
    <input type="text" name="motivo"
    placeholder="Motivo de la reservación" required>

    <button type="submit">
        Guardar Reservación
    </button>
</form>
</body>
</html>