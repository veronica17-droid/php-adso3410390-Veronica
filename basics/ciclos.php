<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $limite = 50;
    for ($i=0; $i <=$limite; $i++){ 
        # Impresión de los números del 0 al 50
        echo "Núemro: $i";
        echo "<br>";
        }
        
        #CICLO WHILE
        $limite = rand(50, 100);
        $inicio =  1;
        echo "<hr>";
        #Impresion de números del 1 al limite aleatorio
        while ($inicio <= $limite) {
            echo "[WHILE] Número: ".$inicio."<br>";
            $inicio ++;
            }
            
            # DO WHILE
            echo "<hr>";
    $dia = date("d");
    $inicio = rand(10,20);
    #mostrar los números de un número random a la fecha actual
    do {
        echo "[DO.. WHILE] Número: $inicio ";
        $inicio++;
        } while ($inicio <= $dia);
        
        echo "<hr>";
        #Mostrar la tabla de multiplicar del 2
        #Usar FOR, WHILE Y DO..WHILE
        echo "TABLA DE MULTIPLICAR DEL 2 / CICLO FOR";
        for ($i=1; $i<=10; $i++) { 
            $tabla = 2 * $i;
            echo "<br>";
            echo "2 x ".$i." = ".$tabla;  
        }
            
            echo "<hr>";
            echo "TABLA DE MULTIPLICAR DEL 2 / CICLO WHILE";
            #WHILE
        $inicio = 1;
        while ($inicio <= 10) {
            $tabla = $inicio * 2;
            $inicio++;
            echo "<br>";
            echo "2 x " . ($inicio - 1) . " = " . $tabla;
        }
        #DO..WHILE
        echo "<hr>";
        echo "TABLA DE MULTIPLICAR DEL 2 / CICLO DO WHILE";
        $inicio = 1;
        do {
            $tabla = $inicio * 2;
            $inicio++;
            echo "<br>";
            echo "2 x " . ($inicio-1 ) . " = " . $tabla;
        } while ($inicio <= 10);
    ?>
</body>
</html>