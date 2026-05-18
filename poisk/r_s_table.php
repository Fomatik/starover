<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ./entrada.php" ); exit;}

global $num_page;
$result=$_SESSION['search_result']; // кол-во найденных людей
$NumArr=$_SESSION['NumArr'];

$num_page=$_GET["page"];    // номер страницы, кот. сейчас открывается

if ($num_page == 0) {
        ?>
        <p><i><font face="Arial" size="2" color="#800000">... Поиск не дал результатов ...</font></i></p>
        <p><u><a href="formsearch.php">
        <font face="Arial" size="2" color="#800000"><i><b>&lt;&lt;&lt;&nbsp;новый поиск</b></i></font>
        </a></u></p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
        <?php
} else { //==============================ВЫПОЛНЕНИЕ ТЕКСТА ПРОГРАММЫ===============================

$Y=5; // кол-во строк
$X=4; // кол-во столбцов в таблице вывода

$fl=floor($result/($X*$Y));  // определение числа страниц
if ($X*$Y*$fl == $result) {
        $pages=$fl;
} else {
        $pages=$fl+1;
}

if (($num_page < 1) || ($num_page > $pages)) { // если номер открываемой страницы не соответствует реальному диапазону
    header( "Location: ./formsearch.php" );
    exit();
}

// определение номеров нач и кон, выводимых на странице
$N_1=($num_page-1)*$X*$Y + 1;
if (($pages == 1) || ($pages == $num_page)) {
        $N_2=$result;
} else {
        $N_2=$N_1-1+$X*$Y;
}

Function Table_drawing($N_1,$N_2,$X,$NumArr) {// функция выдачи таблицы $X x $Y
    ?><table border="0" style="border-collapse: collapse" width="560"><tr><?php
    $k=0;
    for ($i=1; $i<=$N_2; $i++) { // чтение массива с найденными Num
          $num_search = $NumArr[$i-1];
          if ($i >= $N_1) {
             ?><td align="center" height="170" width="140" valign="bottom"><?php
//------------------вывод содержимого ячейки таблицы-----------------------

$max_H=95;  $max_W=95;  // максимальные размеры миниатюры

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
                        ?>' alt='<?php echo("фото ..."); ?>' height="70" hspace="3" vspace="3"></p>
<p align="center" style="margin-top: 0; margin-bottom: 0">
<a href='<?php echo ("visitor.php?order=".$num_search); ?>'>
<font face="Arial" size="2" color="#993333"><span lang="ru">
<?php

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
// чтение по номеру ФИО найденного:
$str[0] = mysql_result(mysql_query("SELECT name FROM ".$userstable." WHERE num=".$num_search), 0);
$str[1] = mysql_result(mysql_query("SELECT family FROM ".$userstable." WHERE num=".$num_search), 0);
$str[2] = mysql_result(mysql_query("SELECT father_name FROM ".$userstable." WHERE num=".$num_search), 0);
$str[3] = mysql_result(mysql_query("SELECT cantry FROM ".$userstable." WHERE num=".$num_search), 0);
$str[4] = mysql_result(mysql_query("SELECT sity FROM ".$userstable." WHERE num=".$num_search), 0);

MYSQL_CLOSE(); // закрываем соединение с БД
// вывод ФИО, адреса:
echo ($str[0]." ".$str[2]." ".$str[1]); ?><br></span></font></a>
<font face="Arial" size="1" color="#669900"><i><?php
echo ("(".$str[3]);  // адрес в скобках
if ( (substr_count($str[4]," ")) || (substr_count($str[4],".")) ){
        echo ", ";
} else {
        echo ", г.";
}
echo ($str[4].")");
?></i></font></p>
<?php
//-----------------------------------------------------------------------------------
             ?></td><?php
             ++$k;
             if (($k == $X) && ($i <> $N_2)) { // переход на новую строку в таблице
                 $k=0;
                 ?></tr><tr><?php
             }
          }
    }
    ?></tr></table><?php
}
Table_drawing($N_1,$N_2,$X,$NumArr);  // вывод таблицы
?> <p>&nbsp;</p> <?php // абзац

//_|<_предыдущая||__||_1_||_..._||_Nd_0_|____|_Nd__||_..._||pages||__||следующая_>|
//______$p1_________________$p3____$p4________________$p5_________________$p7

// значения по умолчанию:
$Nd=7; // длина строки с номерами страниц (нечетное)
$p1=1; $p3=0; $p4=0;
$p5=0; $p7=1;
// кодировщик отображения:
if ($num_page == 1) $p1=0;
if ($num_page == $pages) $p7=0;
if ($pages > $Nd+1) {
        if ($num_page < (floor($Nd/2) + 3)) {
                $p4=2;
        } elseif (($num_page + 1 + floor($Nd/2)) >= $pages) {
                $p4=$pages - $Nd;
        } else {
                $p4=$num_page - floor($Nd/2);
        }
        if ($p4 > 2) $p3=1;
        if (($p4 + $Nd) <> $pages) $p5=1;
}
function OneTable_1 ($hyper_text) { // функция вывода квадрата с гипперссылкой на номер страницы либо текущей страницы
        global $num_page;
        if ($hyper_text == $num_page) { // если страница -- текущая
                ?><table border="1" style="border-collapse: collapse; border: 1px solid #FFCB71; float: left; margin-left:2; margin-right:2" width="20" height="20">
                <tr><td align="center"><span lang="en-us">
                <font face="Arial" size="2" color="#3C1109">
                <?php echo $hyper_text; ?>
                </font></span></td></tr>
                </table><?php
        } else {
                $hyper_add="reading_search.php?page=".$hyper_text;
                ?><table border="1" style="border-collapse: collapse; border: 1px solid #FFCB71; float: left; margin-left:2; margin-right:2" width="20" height="20" bordercolor="#F7F7E8" bgcolor="#FFCB71">
                <tr><td align="center"><a href='
                <?php echo $hyper_add; ?>'>
                <u><font face="Arial" size="2" color="#3C1109">
                <?php echo $hyper_text; ?>
                </font></u></a></td></tr>
                </table><?php
        }
}
Function OneTable_3 ($text){ // функция вывода квадрата с текстом
        ?><table border="0" style="border-collapse: collapse; float: left" width="20" height="20">
        <tr><td><p align="center">
        <?php echo $text; ?>
        </p></td></tr>
        </table><?php
}
?>
<table border="0" width="485" bordercolorlight="#FFCB71" style="border-collapse: collapse; margin-left:30"><tr><td>&nbsp;
<!-- ------------------- -->
<table border="0" style="float: left" width="112" height="20" bordercolor="#F7F7E8"><tr><?php
if ($p1) { // если нужно отображать "<предыдущая" - отображаем
        $add="reading_search.php?page=".($num_page-1);
        ?><td align="center">
                <font face="Arial" size="2" color="#FFBE53">&lt;</font>
                <a href='<?php echo $add; ?>'><font face="Arial" size="2" color="#FFBE53"><u>предыдущая</u></font></a>
         </td>
        <?php
}
?></tr></table><?php

if ($pages > $Nd+1) { // если страниц больше, чем Nd+1  (8)
    OneTable_1("1"); // ссылка на 1-ю страницу
    if ($p3) OneTable_3("..."); // первое многоточие
    OneTable_1($p4); // первая цифра из ряда Nd
    for ($i=$p4+1; $i<$p4+$Nd; $i++) {  // отображение остального ряда Nd
        OneTable_1($i);
    }
    if ($p5) OneTable_3("..."); // второе многоточие
    OneTable_1($pages); // ссылка на последнюю страницу
} elseif (($pages > 1) && ($pages <= $Nd+2)) {
    for ($i=1; $i<=$pages; $i++) {  // отображение ссылок на страницы
        OneTable_1($i);
    }
}
if ($p7) { // "следующая>"
        $add="reading_search.php?page=".($num_page+1);
        ?><table border="0" style="float: left" width="112" height="20" bordercolor="#F7F7E8">
        <tr><td align="center">
        <a href='<?php echo $add; ?>'><font face="Arial" size="2" color="#FFBE53"><u>следующая</u></font></a>
        <font face="Arial" size="2" color="#FFBE53">&gt;</font>
        </td></tr></table><?php
}
?></td></tr></table><?php
} //========================================ELSE============================================
?>