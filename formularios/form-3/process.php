<?php
    $nombre = isset($_POST["txtNombre"]) ? $_POST["txtNombre"] : "";
    $tipoEstudio = $_POST["txtTipoEstudio"] ?? "";
    $observaciones = $_POST["txtObservaciones"] ?? "";
    $deportes=[]; 

    if (isset($_POST["txtBaloncesto"])) 
        $deportes[] = "Baloncesto";
    if (isset($_POST["txtFutbol"])) 
        $deportes[] = "Futbol";
    if (isset($_POST["txtTenis"])) 
        $deportes[] = "Tenis";
    if (isset($_POST["txtVoleibol"])) 
        $deportes[] = "Voleibol";
    $msgDeportes = implode(",",$deportes);
    

    // if ($tipoDeporte = isset($_POST["txtBaloncesto"])) {
    //     $tipoDeporte = "Baloncesto";
    // }elseif($tipoDeporte = isset($_POST["txtFutbol"]) ){
    //     $tipoDeporte = "Futbol";
    // }elseif ($tipoDeporte = isset($_POST["txtVoleibol"])) {
    //     $tipoDeporte = "Voleibol";
    // }elseif($tipoDeporte = isset($_POST["txtTenis"])){
    //     $tipoDeporte = "Tenis";
    // }else{

    // }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="container">
        <div class="campo">
            <label>Nombre: <?php echo $nombre ?> </label>
        </div>
        <div class="campo2">
            <label>tipo de Estudios: <?php echo $tipoEstudio ?> </label>
        </div>
        <div class="campo">
            <label>Tipo de Deporte: <?php echo $msgDeportes ?> </label>
        </div>
        <div class="campo">
            <label>Observaciones de Salud: <?php echo $observaciones?> </label>
        </div>
    </main>
</body>
</html>