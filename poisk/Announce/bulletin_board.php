<?php
global $num_page;
global $Ret;

$num_page = $_GET["page"];    // номер страницы, кот. сейчас открывается
$X = 12; // кол-во объявлений, выводимых на странице

// определяем кол-во объявлений в базе:
// подключение к базе данных:
$hostname = "localhost";
$username = "yryyr151_star";
$password = "125898521";

$dbName = "yryyr151_starover";  // имя БД
$userstable = "notes";        // имя таблицы

if (MYSQL_CONNECT($hostname,$username,$password) == 0){  // если ошибка соединения
    $err="41" ; // "Ошибка соединения с БД, авторизуйтесь еще раз !"
    header( "Location: ./entrada.php?error=$err" );
    exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
    $err="41" ; // "Ошибка соединения с БД, авторизуйтесь еще раз !"
    header( "Location: ./entrada.php?error=$err" );
    exit();
}

// определение количества объявлений:
$sql ="SELECT id_note, date, type, num, name, father, family, year, looking, fam_relatives, more_info FROM ".$userstable." ORDER BY date DESC";
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     $result = 0;
} else {
     $result = mysql_num_rows($res);
}

// определяем число страниц:
$fl = floor($result/$X);  // определение числа страниц
if ($X*$fl == $result) {
        $pages = $fl;
} else {
        $pages = $fl+1;
}
if (! $num_page) {// если первый раз открывается
        $num_page = 1;
}

if (($num_page < 1) || ($num_page > $pages)) {// если номер открываемой страницы не соответствует реальному диапазону
        ?><p align="center">&nbsp;<i><b>
        <font face="Arial" size="2" color="#FF0000"><?php
        echo "Страница не найдена !";
        ?></font></b></i></p><?php
} else {  // если всё окей и страница соответствует диапазону, то - всё остальное тело программы
//==============================================================================

        // определение номеров нач и кон, выводимых на странице:
$N_1=($num_page-1)*$X + 1;
if (($pages == 1) || ($pages == $num_page)) {
        $N_2=$result;
} else {
        $N_2=$N_1-1+$X;
}


// -------------------- вывод таблицы объявлений -------------------------------
?>
<table align="center" width="570" height="42" style="font-family: Arial; font-size: 10pt; color: #663300">
        <tr>
                <td bgcolor="#C5C5C5" width="136" align="center" height="38">
                <font color="#FFFFFF"><b>Поиск</b></td>
                <td bgcolor="#C5C5C5" align="center" height="38" width="290">
                <b>
                <font color="#FFFFFF">Дополнительные сведения</font></b></td>
                <td bgcolor="#C5C5C5" width="99" align="center" height="38">
                <b><font color="#FFFFFF">Автор</font></b></td>
                <td bgcolor="#C5C5C5" width="28" align="center" height="38">
                                        <font color="#FFFFFF">
                                        </font></font></td>
        </tr>
</table>
<!----------------------------------------------------------------------------->
<table align="center" width="567" height="82" border="1" style="border-collapse: collapse; border: 1px solid #DBDBDB">
<?php
$k = 0; // счетчик количества сообщений
        // чтение нужных строк диапазона [N_1;N_2]:
        // пролистывание и вывод прочитанных строк:
WHILE($RezArr = mysql_fetch_array($res)){  // читаем файл
$k = $k+1;
if ($k < $N_1) {  // если читаемое сообщение меньше нужного диапазона
        continue; // переходим к следующей строке
}

                ?>
                <tr>
                        <td width="136" height="82" style="border-collapse: collapse; border: 1px solid #DBDBDB" align="center">


<?php  // заполняем ячейку "Поиск"
if ($RezArr['name'] <> ""){ // если есть имя => "person"
?><p style="margin:10px 3px; "><b><font face="Arial" size="2" color="#993366"><?php
        echo $RezArr['name']; echo " ";
        if ($RezArr['father'] <> "") {echo $RezArr['father']; echo " ";}
        if ($RezArr['family'] <> "") {echo $RezArr['family'];}
        if ($RezArr['year'] <> "0") { // вычисляем возраст, если есть
                 $datD = "20".date("y");
                 $vozrast = $datD - $RezArr['year'];
                 echo(", "); echo('<br>');
                 echo("</b>возраст: <b>"); echo $vozrast;
        } // if ($RezArr['year'] <> "")
?></font></b></p><?php
} else {// если нет фамиии => "relatives"
        if ($RezArr['looking'] <> "") {
           ?><p style="margin:10px 3px; "><font face="Arial" size="2" color="#993366"><?php
           echo("Ищу: ".$RezArr['looking']);
           ?></font></p><?php
        }
        if ($RezArr['fam_relatives'] <> "") {
            ?><p style="margin:10px 3px; "><b><font face="Arial" size="2" color="#993366"><?php
            echo($RezArr['fam_relatives']);
            ?></font></b></p><?php
        }
}
?>
                        </td>
                        <td width="290" height="82" style="border-collapse: collapse; border: 1px solid #DBDBDB" align="center">
                        <p style="margin: 10px 3px; ">
                        <font face="Arial" size="2" color="#800000">
<?php // заполняем ячейку "Доп сведения"
echo $RezArr['more_info'];
?>
                        </font></p>
                        </td>
                        <td width="99" height="82" style="border-collapse: collapse; border: 1px solid #DBDBDB" align="center">
                        <p style="margin: 10px 3px">
                        <font size="1" color="#800000" face="Arial">
<?php // заполняем "Автор"
$userstable = "general";        // имя таблицы
$sql_2 ='SELECT * FROM '.$userstable.' WHERE num='.$RezArr['num'];
if(!($res_2=mysql_query($sql_2)) || (mysql_num_rows($res_2) == 0)) { // если количество найденых записей ноль
     echo "Человек не нейден";
}else{
     $Arr[0] = mysql_result(mysql_query("SELECT name FROM ".$userstable." WHERE num=".$RezArr['num']), 0);
     $Arr[1] = mysql_result(mysql_query("SELECT father_name FROM ".$userstable." WHERE num=".$RezArr['num']), 0);
     $Arr[2] = mysql_result(mysql_query("SELECT family FROM ".$userstable." WHERE num=".$RezArr['num']), 0);
     echo $Arr[0]." ".$Arr[1]." ".$Arr[2];
}
?>
                        </font></p>
                        <u><font color="#993366" face="Arial" size="1">
<?php // заполняем "Дата"
echo (substr($RezArr['date'],0,10));
?>
                        </font></u></td>
                        <td width="28" align="center" height="82" style="border-collapse: collapse; border: 1px solid #DBDBDB" valign="top">
                     <?php if($RezArr['num'] <> $_SESSION['Num']){ // если автор объяыления, то - комментировать его не может
                     ?>
                        <a title="Оставить отзыв" href='<?php echo ("./otklik_form.php?order=".$RezArr['num']."&id=".$RezArr['id_note']."&p=".$num_page); ?>'>
                        <img border="0" src="../images_menu/6.gif" width="28" height="28" hspace="0" vspace="5"></a>
                     <?php  }
                     if(mysql_num_rows($res_2) <> 0){ ?>
                        <a title="Перейти на страницу автора объявления" href='<?php echo ("../visitor.php?order=".$RezArr['num']); ?>'>
                        <img border="0" src="../images_menu/7.gif" width="28" height="28" hspace="0" vspace="5">
                        </a>
                     <?php } ?>
                        </td>
                </tr>
                <?php

if ($k == $N_2) {  // если читаемое сообщение равно границе нужного диапазона
        break; // прекращаем вывод таблиц
}


        }// WHILE($RezArr = mysql_fetch_array($res)){  // читаем файл
MYSQL_CLOSE(); // закрываем соединение с БД
?>
</table>
<p>&nbsp;</p><?php // абзац






$Ret = "./announcement.php?";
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
        global $Ret;
        if ($hyper_text == $num_page) { // если страница -- текущая
                ?><table border="1" style="border-collapse: collapse; border: 1px solid #FFCB71; float: left; margin-left:2; margin-right:2" width="20" height="20">
                <tr><td align="center"><span lang="en-us">
                <font face="Arial" size="2" color="#6E4B2F">
                <?php echo $hyper_text; ?>
                </font></span></td></tr>
                </table><?php
        } else {
                $hyper_add=$Ret."page=".$hyper_text;
                ?><table border="1" style="border-collapse: collapse; border: 1px solid #FFCB71; float: left; margin-left:2; margin-right:2" width="20" height="20" bordercolor="#F7F7E8" bgcolor="#FFCB71">
                <tr><td align="center"><a href='
                <?php echo $hyper_add; ?>
                '><u><font face="Arial" size="2" color="#6E4B2F">
                <?php echo $hyper_text; ?>
                </font></u></a></td></tr>
                </table><?php
        }
}
Function OneTable_3 ($text){ // функция вывода квадрата с текстом
        ?><table border="0" style="border-collapse: collapse; float: left" width="20" height="20">
        <tr><td> <p align="center">
        <?php echo $text; ?>
        </p> </td></tr>
        </table><?php
}
// расшифровщик отображения:
?>
<table border="0" style="float: left" width="112" height="20" bordercolor="#F7F7E8"><tr><?php
if ($p1) { // если нужно отображать "<предыдущая" - отображаем
        $add=$Ret."page=".($num_page-1);
        ?><td align="center"><font face="Arial" size="2" color="#FFBE53">&lt;</font>
                <a href='
                <?php echo $add; ?>
                '><font face="Arial" size="2" color="#FFBE53">
                <u>предыдущая</u></font></a>
        <?php
}
?></td></tr></table><?php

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
        $add=$Ret."page=".($num_page+1);
        ?><table border="0" style="float: left" width="112" height="20" bordercolor="#F7F7E8">
        <tr><td align="center"><a href='
                <?php echo $add; ?>
                '><font face="Arial" size="2" color="#FFBE53">
                <u>следующая</u></font></a><font face="Arial" size="2" color="#FFBE53">&gt;</font></td></tr>
        </table><?php
}











//==============================================================================
} // if (($num_page < 1) || ($num_page > $pages))




?>
