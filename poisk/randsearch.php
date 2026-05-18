<?php

session_start();

$X = 5; // ко-во выводимых случайных пользователей

// подключение к базе данных:
$hostname = "localhost";
$username = "yryyr151_star";
$password = "125898521";

$dbName = "yryyr151_starover";  // имя БД
$userstable = "general";        // имя таблицы

if (MYSQL_CONNECT($hostname,$username,$password) == 0){  // если ошибка соединения
    $err="41" ; // "Ошибка соединения с БД, авторизуйтесь еще раз !"
    header( "Location: ./entrada.php?error=$err" );
    exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
    $err="41" ; // "Ошибка соединения с БД, авторизуйтесь еще раз !"
    header( "Location: ./entrada.php?error=$err" );
    exit();
}

// читаем сообщения из БД
$result = mysql_query("SELECT num FROM ".$userstable);
$k_vo = mysql_num_rows($result);  // определяем кол-во пользователей

// Перегоняем всех в массив $VseMan[]
while($RezArr = mysql_fetch_array($result)){  // всё загоняем в массив
   $VseMan[] = $RezArr["num"];  //
}

// набираем массив $ArrMan[] с Num-ами случайных людей из $VseMan[]:
if ($k_vo-1 <= $X){ // если людей меньше (или равно), чем нужно выдать
        foreach($VseMan as $value){
                if($value <> 1){ $ArrMan[] = $value; }// забиваем массив теми, кто есть, кроме Num=1
        }
}else{
        $sch = 0; // счетчик кол-ва элементов в массиве
        while ( ($sch < $X) || ($shtraf > 10) ) {
                $r = rand(0,$k_vo-1);
                if ($sch == 0){
                        if ($VseMan[$r] <> 1){ // проверяем, есть это число в массиве или еще нет
                               $ArrMan[$sch] = $r;
                               $sch = $sch + 1;
                               $shtraf = 0; // обнуление штрафов
                        }else{ // штрафные баллы (их не должно быть > 10)
                               $shtraf = $shtraf + 1;
                        }
                }else{
                        if ((! in_array($r, $ArrMan))and($VseMan[$r] <> 1)){ // проверяем, есть это число в массиве или еще нет
                               $ArrMan[$sch] = $r;
                               $sch = $sch + 1;
                               $shtraf = 0; // обнуление штрафов
                        }else{ // штрафные баллы (их не должно быть > 10)
                               $shtraf = $shtraf + 1;
                        }
                } //if ($sch == 0)
        } // while ( ($sch < $X) || ($shtraf > 10) )

        foreach($ArrMan as $key => $value){
                $ArrMan[$key] = $VseMan[$value]; // замещаем в $ArrMan (выборка Х случайных пользователей из $VseMan)
        }                                                 // номера индексов для $VseMan соответствующими им значениями Num


} // if ($k_vo <= $X)

foreach($ArrMan as $index => $value){  // прочесываем массив с номерами случайных людей из базы
        $sql ='SELECT name, family, father_name, cantry, sity FROM '.$userstable.' WHERE num='.$value;
        $result = mysql_query($sql);
        $arr_str[$index] = mysql_fetch_array($result);

}

MYSQL_CLOSE(); // закрываем соединение с БД

reset($ArrMan); // перенесение курсора массива в начало массива
reset($arr_str);

?>
<table border="0" style="border-collapse: collapse"><tr>
<td align="center"><?php
foreach($ArrMan as $index => $num_search){
// загрузка временного изображения в браузер ч/з html и гиперссылки на страницу адресата:
?><p align="center" style="margin-bottom: 0; margin-top:0">
<img border="0" src='
<?php
                        $arr_p_types = array(".gif",".jpg",".png",".jpeg","n.gif","n.jpg","n.png","n.jpeg");
                        $dirI = opendir ("./foto"); // открытие каталога
                        foreach($arr_p_types as $types) { // поиск изображения
                                 $I_A="./foto/".$num_search.$types;  // подстановка Num
                                  if (file_exists($I_A)) {
                                          break;
                                  } else {
                                          $I_A="./images_menu/noimage4.gif";
                                  }// if (file_exists($I_A))
                        } //foreach($arr_p_types as $types)
                        echo ($I_A);
                        ?>' alt='<?php echo("случайное фото"); ?>' height="70" hspace="3" vspace="3"></p>
<p align="center" style="margin:0 7px; ">
<a href='<?php echo ("visitor.php?order=".$num_search); ?>'>
<font face="Arial" size="2" color="#993333"><span lang="ru">
<?php

// чтение по номеру ФИО найденного:
// вывод ФИО, адреса:
echo ($arr_str[$index]["name"]." ".$arr_str[$index]["father_name"]." ".$arr_str[$index]["family"]); ?><br></span></font></a>
<font face="Arial" size="1" color="#669900"><i><?php
echo ("(".$arr_str[$index]["cantry"]);  // адрес в скобках
if ( (substr_count($arr_str[$index]["sity"]," ")) || (substr_count($arr_str[$index]["sity"],".")) ){
        echo ", ";
} else {
        echo ", г.";
}
echo ($arr_str[$index]["sity"].")");
?></i></font></p>
<p style="margin-top: 0; margin-bottom: 0">&nbsp;</p></td></tr><tr><td align="center">
<?php
//-----------------------------------------------------------------------------------

}  // foreach($ArrMan as $index => $num_search)

?>
</td></tr></table>