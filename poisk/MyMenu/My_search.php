     <div align="center"><i><b><font face="Arial" size="2" color="#FF0000">
     <?php     // обработчик ошибок:
     $Err=$_GET["error"];
     if ($Err == "del") {
             echo ("Объявление удалено !");
     }elseif ($Err == "del_ot") {
             echo ("Отзыв удален !");
     }elseif ($Err == "rev"){
             echo ("Изменения успешно внесены !");
     }elseif ( ($Err) && ($Err <> "del") && ($Err <> "del_ot") && ($Err <> "rev") ) {
             $file_arr = file("errors.txt");
             echo $file_arr[$Err-1];
     }
     ?>
     </font></b></i></div>
     <p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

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
$sql ="SELECT id_note, date, type, num, name, father, family, year, looking, fam_relatives, more_info FROM ".$userstable." WHERE num='".$_SESSION["Num"]."' ORDER BY date";
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     $result = 0;
} else {
     $result = mysql_num_rows($res);
}

if($result > 0){ // если объявления нашшлись:

WHILE($RezArr = mysql_fetch_array($res)){  // чтение объявлений

// -------------------- вывод таблицы объявления -------------------------------
?>
     <table align="center" border="1" style="border-collapse: collapse; border: 1px solid #FFFFFF" width="569" height="32" bgcolor="#FFCB71">
            <tr>
                <td width="163" align="center" style="border-collapse: collapse; border: 1px solid #FFFFFF">
                    <font color="#663300" face="Arial"><span lang="ru">Поиск</span></font>
                </td>
                <td width="289" align="center" style="border-collapse: collapse; border: 1px solid #FFFFFF">
                    <font color="#663300" face="Arial"><span lang="ru">Дополнительная информация</span></font>
                </td>
                <td width="73" align="center" style="border-collapse: collapse; border: 1px solid #FFFFFF">
                    <font face="Arial" color="#663300">Дата</font>
                </td>
                <td width="30" align="center" style="border-collapse: collapse; border: 1px solid #FFFFFF">&nbsp;</td>
            </tr>
     </table>
<!----------------------------------------------------------------------------->
<table align="center" width="567" border="1" style="border-collapse: collapse; border: 1px solid #FFCB71">
        <tr>
                <td width="162" height="49" style="border-collapse: collapse; border: 1px solid #FFCB71">
                <p style="margin:10px 3px; "><font face="Arial" size="2" color="#800000">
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
                </font></p></td>
                <td width="289" height="49" style="border-collapse: collapse; border: 1px solid #FFCB71">
                <p style="margin: 10px 3px; "><font face="Arial" size="2" color="#800000">
<?php // заполняем ячейку "Доп сведения"
echo $RezArr['more_info'];
?>
                </font></p></td>
                <td width="74" height="49" style="border-collapse: collapse; border: 1px solid #FFCB71" align="center">
                                        <font color="#800000" face="Arial" size="1">
<?php // заполняем ячейку "Дата"
echo  (substr($RezArr['date'],0,10));
?>
                                        </font></td>
                <td width="28" align="center" height="49" style="border-collapse: collapse; border: 1px solid #FFCB71" valign="top">
                                        <a title="Редактировать объявление" href='<?php echo ("./MyMenu/rev_search_form.php?id=".$RezArr['id_note']); ?>'>
                                        <img border="0" src="./images_menu/3.gif" width="28" height="28" hspace="0" vspace="5"></a><a title="Удалить объявление" href='<?php echo ("./MyMenu/del_search1.php?id=".$RezArr['id_note']); ?>'><img border="0" src="./images_menu/corr2.gif" width="28" height="28" hspace="0" vspace="5"></a></td>
        </tr>
        <tr>
                <td width="553" height="26" style="border-collapse: collapse; border: 1px solid #FFCB71" colspan="4">
                <font face="Arial" color="#663300">
                <span lang="ru">Отзывы:</span></font></td>
                </tr>
        <tr>
                <td width="553" height="60" style="border-collapse: collapse; border: 1px solid #FFCB71" colspan="4" valign="top">
                <div align="right">
<?php // вывод всех комментариев по этому объявлению

$userstable = "notes_comment";        // имя таблицы
$sql ='SELECT id_comment, date, num_autor, text FROM '.$userstable.' WHERE id_note='.$RezArr['id_note'];
if(!($resC=mysql_query($sql)) || (mysql_num_rows($resC) == 0)) { // если количество найденых записей ноль
     echo '<font color="#9E7544" face="Arial" size="2"><i>Пока нет отзывов</i></font>';
}else{  // если отзывы есть:
        $schet = 1;  // счетчик комментариев
        WHILE($KommentArr = mysql_fetch_array($resC)){  // читаем файл

//---------------------- вывод таблицы комментария -----------------------------
?>                        <table width="466" height="85" style="border-left-width: 0px; border-right-width: 0px">
                                <tr>
                                        <td valign="top" width="56" height="35"><b>
                                        <font color="#CC3300" face="Arial">
<?php // вывод #
echo ("#".$schet);
$schet++;
?>
                                        </font></b><p style="margin-top: 0; margin-bottom: 0">
                                        <font face="Arial" color="#CC3300" size="1">
<?php // вывод даты получения отзыва
echo (substr($KommentArr['date'],0,10));
?>
                                        </font></td>
                                        <td valign="top" width="275" height="35">
                                        <font color="#CC3300" face="Arial" size="2">
                                        <span lang="ru" style="margin-top: 0; margin-bottom: 0; font-weight:700">
<?php // вывод ФИО автора комментария
$userstable = "general";        // имя таблицы
$sql ='SELECT name, father_name, family, cantry, sity FROM '.$userstable.' WHERE num='.$KommentArr['num_autor'];
if(!($resA=mysql_query($sql)) || (mysql_num_rows($resA) == 0)) { // если количество найденых записей ноль
     echo "Автор отзыва не найден";
}else{
     $AutorArr = mysql_fetch_array($resA); // инфу об авторе объявления загоняем в массив
     echo $AutorArr['name']." ".$AutorArr['father_name']." ".$AutorArr['family'];
}
?>
                                        </span></font><p style="margin-top: 0; margin-bottom: 0">
                                        <font color="#CC3300" face="Arial" size="2">
                                        <span lang="ru" style="margin-top: 0; margin-bottom: 0; font-weight:700">
<?php // вывод адреса проживания
if(mysql_num_rows($resA) > 0){
echo "(".$AutorArr['cantry'];
if ( (substr_count($AutorArr['sity']," ")) || (substr_count($AutorArr['sity'],".")) ){
        echo ", ";
} else {
        echo ", г. ";
}
echo $AutorArr['sity'].")";
}
?>
                                        </span></font></td>
                                        <td valign="top" width="96" height="35">
                                        <font color="#CC3300" face="Arial">
                                        <a title="Удалить отзыв" href='<?php echo ("./MyMenu/del_otklik.php?id_comment=".$KommentArr["id_comment"]); ?>'>
                                        <img border="0" src="./images_menu/corr2.gif" width="28" height="28" align="right" hspace="0"></a>
                                    <?php if(mysql_num_rows($resA) <> 0){ ?>
                                        <a title="Перейти на страницу автора отзыва" href='
                                        <?php echo ("visitor.php?order=".$KommentArr["num_autor"]); ?>
                                        '><img border="0" src="./images_menu/corr1.gif" width="28" height="28" align="right" hspace="5">
                                        </a>
                                    <?php } ?>
                                        </font></td>
                                        <td valign="top" width="21" height="35">&nbsp;</td>
                                </tr>
                                <tr>
                                        <td valign="top" width="435" colspan="3" >
                                        <p align="justify" style="margin-top: 0; margin-bottom: 10px; ">
                                        <font color="#9E7544" face="Arial" size="2"><i><span lang="ru">
<?php // вывод текста отзыва
echo $KommentArr['text'];
?>
                                        </span></i></font></td>
                                        <td valign="top" width="21" >&nbsp;</td>
                                </tr>
                        </table>
<?php //------------------- конец вывода таблицы комментария -------------------
} // WHILE комментартев
}  // если отзывы есть:
?>
                &nbsp;</div>
                </td>
                </tr>
</table>
<?php
//-----------------конец вывода таблицы объявления -----------------------------

                } // WHILE (! feof($file))

}else{ // если сообщения не найдены
        ?><div align="center">
        <i><b><font face="Arial" size="2" color="#FF0000">Пока вы никого не разыскиваете</font></b></i>
        </div><?php
}

?>