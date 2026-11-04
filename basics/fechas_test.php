<?php
    //fecha en php
    //Unix Timestamp: muestra los segundos transcurridos desde 1 de enero de 1970 hasta ahora
    $ahora = time();
    echo "Segundos transcurridos desde 1/01/1970 hasta ahora: ".$ahora;
    echo "<br>";
    // Muestra la fecha en formato Año-Mes-Día
    echo "día actual: ".date("Y-m-d"); 
    echo "<br>";
    // Muestra la fecha y hora completa
    echo date("d/m/Y H:i:s"); 
?>