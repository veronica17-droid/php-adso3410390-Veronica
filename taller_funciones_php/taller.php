<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    //-----------------Ejercicio 1--------------------------
    echo "<h2> Ejercicio 1 </h2><br>";
    //Configura la zona horaria del sistema (ejemplo: Colombia)
    date_default_timezone_set("America/Bogota");
    
    echo "Fecha completa (día/mes/año): " . date("d/m/Y") . "<br>";
    echo "Fecha con mes en texto: " . date("d \d\\e F \d\\e Y") . "<br>";
    echo "Hora en formato 24 horas: " . date("H:i:s") . "<br>";
    echo "Hora en formato 12 horas (AM/PM): " . date("h:i:s A") . "<br>";
    echo "Fecha y hora completa (ISO / formato estándar): " . date("Y-m-d H:i:s") . "<br>";
    echo "Día de la semana y fecha corta: " . date("l, d-m-Y");
    //---------------Ejercicio 2---------------------
    echo "<h2> Ejercicio 2 </h2><br>";
    //Variables
    $a = 5;
    $b = "Hola";
    $c = 5.7;
    $d = true;
    //Inicializar con la función gettype()
    echo "El tipo de dato de la variable ".$a. " es ". gettype($a). "<br>";
    echo "El tipo de dato de la variable ".$b. " es ". gettype($b). "<br>";
    echo "El tipo de dato de la variable ".$c. " es ". gettype($c). "<br>";
    echo "El tipo de dato de la variable ".$d. " es ". gettype($d);

    //-------------Ejercicio 3---------------------
    echo "<h2> Ejercicio 3</h2> <br>";
    echo "\$b = ". $b. "<br>";
    if (isset($b)) {
        echo "La variable se encuentra definida y tiene un valor distinto de null";
    }else{
        echo "La varible tiene un valor igual a null";
    }
    //--------------Ejercicio 4--------------------
    echo "<h2> Ejercicio 4 </h2><br>";
    //Se aplica la función unset() a la variable $b
    echo "\$b = ". $b. "<br>";
    unset($b);
    echo "Despues de usar unset() con la variable \$b  <br>";
    if (isset($b)) {
        echo "La variable se encuentra definida y tiene un valor distinto de null";
    }else{
        echo "La varible tiene un valor igual a null";
    }
    //------------Ejercicio 5-----------------------
    echo "<h2> Ejercicio 5 </h2><br>";
    echo "\$c = ". $c. "<br>";
    if (empty($c)) {
        echo "La variable NO existe o su valor es vacio";
    }else{
        echo "La varibale tiene algún contenido";
    }
    //--------------Ejercicio 6--------------------
    echo "<h2> Ejercicio 6 </h2><br>";
    $arregloEscalar = ["Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro"];
    print_r($arregloEscalar); 
    echo "<br>Se le aplica al arreglo la función sort() <br>";
    //sort() Lo arregla de forma alfanumerica
    sort($arregloEscalar);
    print_r($arregloEscalar);
    //rsort() lo mismo que sort(), pero al inverso
    echo "<br>Se le aplica al arreglo la función rsort() <br>";
    rsort($arregloEscalar);
    print_r($arregloEscalar);
    //----------------Ejercicio 7---------------------
    echo "<h2> Ejercicio 7 </h2><br>";
    $arregloAsociativo = ["Camisa"=>48, "Pantalón"=>75,"Chaqueta"=>26,"Gorra"=>35, "Camiseta"=>45, "Medias"=>22, "Correa"=>17, "Zapatos"=>15];
    print_r($arregloAsociativo);
    echo "<br>Se le aplica al arreglo la función ksort() <br>";
    //ksort() ordena de menor a mayor basandose en sus keys
    ksort($arregloAsociativo);
    print_r($arregloAsociativo);
    echo "<br>Se le aplica al arreglo la función krsort() <br>";
    //krsort() ordena de mayor a menor basandose en sus keys
    krsort($arregloAsociativo);
    print_r($arregloAsociativo);
    //-------------------Ejercicio 8--------------------
    echo "<h2> Ejercicio 8 </h2><br>";
    $cadena = "Devuelve una parte del string definida por los parametros start y length.";
    echo $cadena ."<br>";
    //substr() devuelve una subcadena ($vaiable, indice desde donde inicia la subcadena, indice donde termina contando desde la subcadena)
    $subcadena = substr($cadena, 30, 27);
    echo "Subcadena: ".$subcadena;
    //-----------------Ejercicio 9------------------------
    echo "<h2> Ejercicio 9 </h2><br>";
    $frase = "El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.";           
    echo $frase. "<br>";
    //mb_strlen() Cuenta los caracteres de una cadena 
    echo "Tiene ". mb_strlen($frase). " caracteres"; 
    //-----------------Ejercicio 10--------------------------
    echo "<h2> Ejercicio 10 </h2><br>";

    $string = "Rosa*Juan*Pedro*Jose";
    echo $string;
    //explode() convierte la cadena a arreglo
    echo "<br> Se convierte a arreglo usando implode() <br>";
    print_r(explode("*", $string));
    //-----------------Ejercicio 11--------------------------
    echo "<h2> Ejercicio 11 </h2><br>";
    $fraseRemplazar = "PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.<br>";
    echo $fraseRemplazar;
    //strtr() 
    echo "Se reemplazan las vocales minusculas por las mayusculas: <br> ".strtr($fraseRemplazar,"aeiou","AEIOU");
    //-----------------Ejercicio 12--------------------------
    echo "<h2> Ejercicio 12 </h2><br>";
    $nombre = "angie verónica carvajal";
    echo $nombre."<br>";
    //ucwords() para poner mayuscula a cada palabra
    //ucfirst() para poner mayuscula sola la primera letra de toda la cadena
    echo "usando ucwords(): ".ucwords($nombre) ."<br>";
    echo "usando ucfirst():  ".ucfirst($nombre);
    //-----------------Ejercicio 13--------------------------
    echo "<h2> Ejercicio 13 </h2><br>";
    $email = "VERONICACARVAJAL@GMAIL.COM";
    echo $email."<br>";
    //strtolower() mostrar en minuscula
    echo "usamos strtolower(): ".strtolower($email);
    //-----------------Ejercicio 14--------------------------
    echo "<h2> Ejercicio 14 </h2><br>";
    echo "el nombre ".$nombre." tiene ".mb_strlen($nombre)." letras contando caracteres de espacio <br>";
    $nombreSinEspacios = str_replace(" ", "",$nombre);
    echo "el nombre ".$nombre." tiene ".mb_strlen($nombreSinEspacios)." letras sin contar caracteres de espacio";
    //-----------------Ejercicio 15--------------------------
    echo "<h2> Ejercicio 15 </h2><br>";
    echo $email."<br>";
    echo "Correo sin dominio: ".strstr($email, '@', true);
    //-----------------Ejercicio 16--------------------------
    echo "<h2> Ejercicio 16 </h2><br>";
    echo $nombre . "<br>";
    //strtr() reemplaza caracteres específicos de forma directa
    echo "Cadena con reemplazos (a=@, e=3, i=1): " . strtr($nombre, ["a" => "@", "e" => "3", "i" => "1"]);

    //-----------------Ejercicio 17--------------------------
    echo "<h2> Ejercicio 17 </h2><br>";
    echo $email . "<br>";
    //strpos() busca la posición numérica de la primera aparición de '@' (empieza en 0)
    $posicionArroba = strpos($email, "@");
    if ($posicionArroba !== false) {
        echo "El carácter '@' se encuentra en la posición: " . $posicionArroba;
    } else {
        echo "El correo no contiene el carácter '@'";
    }

    //-----------------Ejercicio 18--------------------------
    echo "<h2> Ejercicio 18 </h2><br>";
    $peso = 81;
    echo "Peso: " . $peso . "<br>";
    //sqrt() calcula la raíz cuadrada de un número
    echo "La raíz cuadrada del peso es: " . sqrt($peso);

    //-----------------Ejercicio 19--------------------------
    echo "<h2> Ejercicio 19 </h2><br>";
    echo $nombre . "<br>";
    //mb_substr() con índice negativo obtiene los últimos N caracteres de forma segura con tildes
    echo "Últimos 4 caracteres del nombre: " . mb_substr($nombre, -4);

    //-----------------Ejercicio 20--------------------------
    echo "<h2> Ejercicio 20 </h2><br>";
    $nombresRegistrados = ["Angie Verónica Carvajal", "Carlos Pérez", "Laura Gómez", "Mateo Ruiz"];
    $nombreIngresado = "angie verónica carvajal";
    print_r($nombresRegistrados);
    echo "<br>Nombre ingresado: " . $nombreIngresado . "<br>";

    //Comparamos en minúsculas para que no falle por mayúsculas o minúsculas
    $minusculasRegistrados = array_map("mb_strtolower", $nombresRegistrados);
    if (in_array(mb_strtolower($nombreIngresado), $minusculasRegistrados)) {
        echo "El nombre '" . $nombreIngresado . "' ya existe en el arreglo.";
    } else {
        echo "El nombre '" . $nombreIngresado . "' no existe en el arreglo.";
    }
    ?>
</body>
</html>