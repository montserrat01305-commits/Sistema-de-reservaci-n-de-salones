<?php
require_once("conexion.php");
use MongoDB\BSON\ObjectId;

// COLECCION
$coleccion = $bd->salones;

// ELIMINAR
if(isset($_GET['eliminar'])){
    $eliminar = $_GET['eliminar'];
    $coleccion->deleteOne([
        "_id" => new ObjectId($eliminar)
    ]);

    header("Location: index.php");
    exit();
}

// OBTENER ID
$id = $_GET['id'];

// BUSCAR SALON
$salon = $coleccion->findOne([

    "_id" => new ObjectId($id)

]);

// SI SE ENVIO EL FORMULARIO
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nombre = $_POST['nombre'];
    $capacidad = (int) $_POST['capacidad'];
    $ubicacion = $_POST['ubicacion'];
    $precio_dia = (float) $_POST['precio_dia'];
    $equipos = explode(",", $_POST['equipos']);

    // ACTUALIZAR
    $coleccion->updateOne(

        [  "_id" => new ObjectId($id)],

        [
            '$set' => [
                "nombre" => $nombre,
                "capacidad" => $capacidad,
                "ubicacion" => $ubicacion,
                "precio_dia" => $precio_dia,
                "equipos" => $equipos
            ]
        ]
    );

    // REDIRECCION
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Salón</title>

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
     margin-bottom: 15px;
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

<a href="index.php">
            <button class="btn-regresar">
                ← Regresar
            </button>
        </a>
<form method="POST">

    <h2>Editar Salón</h2>

    <input type="text" name="nombre"
    value="<?php echo $salon['nombre']; ?>" required>

    <input type="number" name="capacidad"
    value="<?php echo $salon['capacidad']; ?>" required>

    <input type="text" name="ubicacion"
    value="<?php echo $salon['ubicacion']; ?>" required>

    <input type="number" name="precio_dia"
    value="<?php echo isset($salon['precio_dia']) ? $salon['precio_dia'] : 0; ?>" required>

    <input type="text" name="equipos"
    value="<?php
    echo implode(", ",
    $salon['equipos']->getArrayCopy());
    ?>">

    <button type="submit">
        Actualizar
    </button>
</form>
</body>
</html>