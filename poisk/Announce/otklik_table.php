<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

$id = $_GET["id"];
$Order = $_GET["order"];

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

// чтение самого объявления:
$sql ='SELECT * FROM '.$userstable.' WHERE id_note='.$id;
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     $return_add = "./announcement.php&error=37"; // Запрашиваемая запись не найдена !
     header( "Location: $return_add" );
     exit;
}else{
     $NoteArr = mysql_fetch_array($res); // всю инфу по объявлению загоняем в массив
}

//--------------------- вывод таблицы объявления -------------------------------
?><table width="567" height="242" border="1" style="border-collapse: collapse; border: 1px solid #FFCB71">
                                        <tr>
                                                <td width="125" height="49" style="border-collapse: collapse; border: 1px solid #FFCB71">
                                                <p style="margin:10px 3px; " align="center">
                                                <font face="Arial" size="2" color="#800000">
<?php  // заполняем ячейку "Поиск"
if ($NoteArr['name'] <> ""){ // если есть фамиия => "person"
        echo $NoteArr['name']; echo " ";
        if ($NoteArr['father'] <> "") {echo $NoteArr['father']; echo " ";}
        if ($NoteArr['family'] <> "") {echo $NoteArr['family'];}
        if ($NoteArr['year'] <> "0") { // вычисляем возраст, если есть
                 $datD = "20".date("y");
                 $vozrast = $datD - $NoteArr['year'];
                 echo(", "); echo('<br>');
                 echo("возраст: "); echo $vozrast;
        } // if ($array_str[6] <> "")

} else {// если нет фамиии => "relatives"
        if ($NoteArr['looking'] <> "") { echo("Ищу ".$NoteArr['looking']); }
        if ($NoteArr['fam_relatives'] <> "") { echo(": ".$NoteArr['fam_relatives']); }
}
?>
                                                </font></p>
                                                </td>
                                                <td width="250" height="49" style="border-collapse: collapse; border: 1px solid #FFCB71">
                                                <p style="margin: 10px 3px; " align="center">
                                                <font face="Arial" size="2" color="#800000">
<?php // заполняем ячейку "Доп сведения"
echo $NoteArr['more_info'];
?>
                                                </font></p>
                                                </td>
                                                <td width="114" height="49" style="border-collapse: collapse; border: 1px solid #FFCB71" align="right">
                                                <p style="margin-left: 3px; margin-right: 3px" align="center">
                                                <font color="#800000" face="Arial" size="2">
                                                <span lang="ru">
<?php // заполняем ячейку "Автор"

$userstable = "general";        // имя таблицы
$sql ='SELECT name, father_name, family FROM '.$userstable.' WHERE num='.$NoteArr['num'];
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     echo "Человек не нейден";
     $Order="";
}else{
     $AutorArr = mysql_fetch_array($res); // инфу об авторе объявления загоняем в массив
     echo $AutorArr['name']." ".$AutorArr['father_name']." ".$AutorArr['family'];
}

?>
                                                </span></font></p></td>
                                                <td width="64" height="49" style="border-collapse: collapse; border: 1px solid #FFCB71" align="center">
                                                <font color="#800000" face="Arial" size="1">
<?php // заполняем ячейку "Дата"
echo (substr($NoteArr['date'],0,10));
?>
                                                </font></td>
                                        </tr>
                                        <tr>
                                                <td width="553" height="26" style="border-collapse: collapse; border: 1px solid #FFCB71" colspan="4">
                                                <font face="Arial" color="#663300"><span lang="ru">&#1054;&#1090;&#1079;&#1099;&#1074;&#1099;:</span></font></td>
                                        </tr>
                                        <tr>
                                                <td width="553" height="149" style="border-collapse: collapse; border: 1px solid #FFCB71" colspan="4" valign="top">
                                                <div align="right">

<?php // вывод всех комментариев по этому объявлению
$userstable = "notes_comment";        // имя таблицы
$sql ='SELECT date, num_autor, text FROM '.$userstable.' WHERE id_note='.$id;
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     echo '<font color="#9E7544" face="Arial" size="2"><i>Пока нет отзывов</i></font>';
}else{  // если отзывы есть:
        $schet = 1;  // счетчик комментариев
        WHILE($KommentArr = mysql_fetch_array($res)){  // читаем файл

//---------------------- вывод таблицы комментария -----------------------------
?>                                                        <table width="466" height="85" style="border-left-width: 0px; border-right-width: 0px">
                                                                <tr>
                                                                        <td valign="top" width="56" height="35"><b>
                                                                        <font color="#CC3300" face="Arial">
<?php // вывод #
echo ("#".$schet);
$schet++;
?>
                                                                        </font></b><p style="margin-top: 0; margin-bottom: 0">
                                                                        <font color="#CC3300" size="1">
<?php
echo (substr($KommentArr['date'],0,10));
?>
                                                                        </font></td>
                                                                        <td valign="top" width="371" height="35">
                                                                        <a href="../visitor.php?order=<?php echo $KommentArr['num_autor']; ?>&vis_menu=vis_search" >
                                                                        <font color="#CC3300" face="Arial" size="2">
                                                                        <span lang="ru" style="margin-top: 0; margin-bottom: 0; font-weight:700">
<?php // вывод ФИО автора комментария
$userstable = "general";        // имя таблицы
$sql ='SELECT name, father_name, family, cantry, sity FROM '.$userstable.' WHERE num='.$KommentArr['num_autor'];
if(!($res2=mysql_query($sql)) || (mysql_num_rows($res2) == 0)) { // если количество найденых записей ноль
     echo "Автор отзыва не найден";
}else{
     $AutorArr = mysql_fetch_array($res2); // инфу об авторе объявления загоняем в массив
     echo $AutorArr['name']." ".$AutorArr['father_name']." ".$AutorArr['family'];
}
?>
                                                                        </span></font></a><p style="margin-top: 0; margin-bottom: 0">
                                                                        <font color="#CC3300" face="Arial" size="2">
                                                                        <span lang="ru" style="margin-top: 0; margin-bottom: 0; font-weight:700">
<?php // вывод адреса проживания
if(mysql_num_rows($res2) > 0){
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
                                                                        <td valign="top" width="21" height="35">&nbsp;</td>
                                                                </tr>
                                                                <tr>
                                                                        <td valign="top" width="435" colspan="2" >
                                                                        <p align="justify" style="margin-top: 0; margin-bottom: 10px; ">
                                                                        <font color="#9E7544" face="Arial" size="2">
                                                                        <i><span lang="ru">
<?php // вывод текста отзыва
echo $KommentArr['text'];
?>
                                                                        </span></i></font></td>
                                                                        <td valign="top" width="21" >&nbsp;</td>
                                                                </tr>
                                                        </table>
<?php
//------------------- конец вывода таблицы комментария -------------------------
         }   // конец цикла вывода комментариев (отзывов)
} // если есть отзывы
?>
                                                        <p>&nbsp;</div></td>
                                        </tr>
                                </table>
<?php
//-----------------конец вывода таблицы объявления -----------------------------





?>