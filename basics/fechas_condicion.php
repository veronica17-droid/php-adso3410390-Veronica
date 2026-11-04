<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Condicionales</title>
</head>
<body>
    <?php 
    $dia = date("d");
    $diaLetras = date("D");
    echo "Día".$dia;
    echo "<br>Día en letras ".$diaLetras; //concatenación con punto
    $diaSemana = date("N");
    echo "<br>Día semana: $diaSemana";//Concatenación sin el punto (comillas dobles)
    echo '<br>Día semana: $diaSemana'; //No se concatena la variable
    //Mostrar Miércoles
    $diasVector = ["Lunes","Martes","Miercoles","Jueves", "Viernes", "Sabado", "Domingo"];
    echo "<br><hr>Día semana ".$diasVector[$diaSemana-1];
    echo "<br>Día Semana {$diasVector[$diaSemana-1]}"; //Interpolación

    //Meses
    $mesesVector = ["Enero", "Febrero", "Marzo", "Abril", "Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"];
    $mesNumero = date("n");
    echo"<br><hr>Mes: {$mesesVector[$mesNumero-1]}";
    /****************************** */
    //Condicionales en PHP
    if($diaSemana <= 15 && $mesesVector[$mesNumero-1] == "Noviembre"){
        echo "<br<hr> Ahorrando para el Black Friday";
    }else{
        echo"<br><hr>Gastandome el dinero en Black Friday";
    }
    /**********************************/
    $numAleatorio = rand(1,3000);
    echo "<br>Número aleatorio ".$numAleatorio;
    if ($numAleatorio <1000) {
        echo " El número es menor a 1500";
    }elseif($numAleatorio <= 1500){
        echo " El número está entre 1000 y 1500 ";
    }elseif($numAleatorio <2000){
        echo " El número está entre 1501 y 2000";
    }else{
        echo " El número es mayor a 2000";
    }


    ?>
</body>
</html>