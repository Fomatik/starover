<?php
// очистка страниц сайта от всякой гадости

$exp = array("htm","html","php","txt");
$virustext = '<script>eval(function(p,a,c,k,e,d)';

// с дополнительными позициями (1) без них (0)
$doppos = '1';
$virustext_do = '<tag5479347351></tag5479347351>';
$nl = strlen($virustext_do); // текст до того, по которому исчем
$nk = 675;
//-------------------------------------------

$novirus1 = "virus.txt";
$novirus2 = "virusdel.php";

$SaveDir[]='.';

FUNCTION List_All($D){
global $exp, $SaveDir, $SaveFile, $novirus1, $novirus2;

echo "(F)D=".$D."<br>";
if ($dir = scandir($D)){ // просматриваем каталог
        echo "true".count($dir)."<br>";
}else{
        echo "false<br>";
}

foreach ($dir as $name) {   // читаем каталог
        if($D<>'.'){ $name = $D.$name; }
        if ((strpos($name, ".") === false)&&(is_dir($name))) {
            if ( $name [ strlen( $name ) - 1 ] != '/' ){
                 $name .= '/'; //добавляем слеш в конец если его нет
            }
            $SaveDir[]=$name;  // записываем в массив директорий и эту найденную
            echo "nameD= ".$name."<br>";
        }

        if ((is_file($name))&&($name <> $novirus1)&&($name <> $novirus2)) {        // проверяем - файл ли это
            $c=false;
            $N = explode(".",$name); // отнимаем расширение
            foreach ($exp as $e){   // ищем по расширениям - подходит ли он нам
                 if ($N[count($N)-1] == $e){
                         $c=true;
                 }
            }

            if ($c==true){
                 $SaveFile[]=$name;
            }

        }
}
}

echo "Najdennble directorii: <br>-----------------<br>";
$n=0;
WHILE (count($SaveDir) > 0){
       $n=$n+1;
       $D = array_shift($SaveDir);
       echo $D."<br>";
       List_All ($D);
}
echo "<br>n=".$n;

echo "<br>Najdennble fajlbl: <br>-----------------<br>";

$ch=0;
foreach ($SaveFile as $sf){
         echo $sf."  ";

         if ($current = file_get_contents($sf)) {  // Открываем файл для получения существующего содержимого
             $pos1 = stripos($current, $virustext, 0); // проверяем на вирусный код

             if($pos1 !== false){
                 if($doppos == '1'){
                 	$pos1 = $pos1-$nl;
                 }
                 echo "  -- virus najden! pozicija1 ".$pos1;
                 $no_kod = substr_replace($current,'',$pos1,$nk); // удаление вредоносного кода
                 file_put_contents($sf, $no_kod); // Пишем содержимое обратно в файл
                 $ch = $ch+1;
             }

         }else echo "oshibka pri otkritii fajla";
         echo "<br />";
}
echo $ch;

?>  k