<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}
if(! $_GET['order']){header( "Location: ../estado.php" ); exit;}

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
$sql ="SELECT id_note, date, type, num, name, father, family, year, looking, fam_relatives, more_info FROM ".$userstable." WHERE num='".$_GET["order"]."' ORDER BY date";
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     $result = 0;
} else {
     $result = mysql_num_rows($res);
}

if($result > 0){ // если объявления нашшлись:
// -------------------- вывод таблицы объявления -------------------------------
?>
<p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
<table align="center" border="1" style="border-collapse: collapse; border: 1px solid #FFFFFF" width="569" height="32" bgcolor="#C1C184">
        <tr>
                <td width="163" align="center" style="border-collapse: collapse; border: 1px solid #FFFFFF">
                <font color="#FFFFFF" face="Arial"><span lang="ru">Разыскиваю</span></font></td>
                <td width="289" align="center" style="border-collapse: collapse; border: 1px solid #FFFFFF">
                <font color="#FFFFFF" face="Arial"><span lang="ru">Дополнительная информация</span></font></td>
                <td width="73" align="center" style="border-collapse: collapse; border: 1px solid #FFFFFF">
                <span lang="ru"><font face="Arial" color="#FFFFFF">Дата</font><font color="#336600">
                </font></span></td>
                <td width="30" align="center" style="border-collapse: collapse; border: 1px solid #FFFFFF">&nbsp;</td>
        </tr>
</table>
<?php

     WHILE($RezArr = mysql_fetch_array($res)){  // чтение объявлений
?>
<!----------------------------------------------------------------------------->
<table align="center" width="567" border="1" style="border-collapse: collapse; border: 1px solid #E8E18E">
        <tr>
                <td width="162" height="49" style="border-collapse: collapse; border: 1px solid #E8E18E">
                <p style="margin:10px 3px; " align="center">
                <font face="Arial" size="2" color="#663300">
<?php  // заполняем ячейку "Поиск"
if ($RezArr['name'] <> ""){ // если есть имя => "person"
        echo $RezArr['name']; echo " ";
        if ($RezArr['father'] <> "") {echo $RezArr['father']; echo " ";}
        if ($RezArr['family'] <> "") {echo $RezArr['family'];}
        if ($RezArr['year'] <> "0") { // вычисляем возраст, если есть
                 $datD = "20".date("y");
                 $vozrast = $datD - $RezArr['year'];
                 echo(", "); echo('<br>');
                 echo "<i>возраст: ".$vozrast."</i>";
        } // if ($RezArr['year'] <> "")

} else {// если нет фамиии => "relatives"
        if ($RezArr['looking'] <> "") { echo("Ищу ".$RezArr['looking']); }
        if ($RezArr['fam_relatives'] <> "") { echo(": ".$RezArr['fam_relatives']); }
}
?>
                </font></p>
                </td>
                <td width="289" height="49" style="border-collapse: collapse; border: 1px solid #E8E18E">
                <p style="margin: 10px 3px; " align="center">
                <font face="Arial" size="2" color="#7C5C45">
<?php // заполняем ячейку "Доп сведения"
echo $RezArr['more_info'];
?>
                </font></p></td>
                <td width="74" height="49" style="border-collapse: collapse; border: 1px solid #E8E18E" align="center">
                <font color="#808080" face="Arial" size="1">
<?php // заполняем ячейку "Дата"
echo  (substr($RezArr['date'],0,10));
?>
        </font></td>
            <td width="28" align="center" height="49" style="border-collapse: collapse; border: 1px solid #E8E18E" valign="top">
                <a title="Оставить отзыв" href='<?php echo ("./Announce/otklik_form.php?order=".$_GET["order"]."&id=".$RezArr['id_note']."&p=1"); ?>'>
                <img border="0" src="./images_menu/4.gif" width="28" height="28" hspace="0" vspace="10"></a>
            </td>
        </tr>
        <tr>
                <td width="553" height="26" style="border-collapse: collapse; border: 1px solid #E8E18E" colspan="4">
                <font face="Arial" color="#808080" size="1"><span lang="ru">Отзывы:
<?php
$userstable = "notes_comment";        // имя таблицы
$sql ='SELECT id_comment FROM '.$userstable.' WHERE id_note='.$RezArr['id_note'];
if(!($res2=mysql_query($sql)) || (mysql_num_rows($res2) == 0)) { // если количество найденных записей ноль
     echo "0";
}else{
     echo mysql_num_rows($res2);
}
?>
                </span></font></td>
        </tr>
</table>
<?php
//-----------------конец вывода таблицы объявления -----------------------------

               } // WHILE

}else{
        ?><div align="center">
        <i><b><font face="Arial" size="2" color="#FF0000"><?php echo $INFO[3].' '.$INFO[5]; ?> пока никого не разыскивает</font></b></i>
        </div><?php
}

?>