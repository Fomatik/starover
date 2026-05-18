<?php session_start();
if(! $_SESSION['Num']){header( "Location: ./entrada.php" ); exit;}
if($_GET["order"]){header( "Location: ./estado.php" ); exit;}
?>
<html>

<head>
<meta http-equiv="Content-Language" content="ru">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1251">
<title>ПОИСК СТАРОВЕРОВ-ПОМОРЦЕВ</title>
<meta name="description" content="Сайт при поддержке Борисовской Покровской Старообрядческой общины Древлеправославной Поморской Церкви">
<meta name="keywords" content="Поиск Старовер Старообрядчество Помор Древлеправославие Церковь Беларусь">
<style>
<!--
body {
        color: #400000;
}
body {
        background-color: #ECEBCA;
}
-->
</style>

<script language=javascript>
<!--
function mous(objekt1,urr1) {
document[objekt1].src = urr1
}
//-->
</script>

</head>
<body background="./images_menu/begerast281.jpg">
<div align="center">
        <table border="0" style="border-collapse: collapse" width="760">
                <tr>
                        <td width="760" colspan="2" height="140">
                        <img border="0" src="images_menu/gorro.jpg"></td>
                </tr>
                <tr>
                        <td width="758" colspan="2"><span lang="ru">
                        <?php
                        include("menu.php");
                        ?>
                        </span></td>
                </tr>
                <tr>
                        <td width="758" colspan="2" background="images_menu/ornament.jpg" height="18"></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" height="24" style="border-bottom-style: none; border-bottom-width: medium">
                        &nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8" height="24" style="text-indent: 13">
                        <b><font face="Arial" style="font-size: 9pt" color="#800000">МОЯ
                        СТРАНИЦА</font></b></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" align="center" valign="top" style="border-style: none; border-width: medium" height="333">
                        <p style="text-indent: 10px; margin: 0 5px"><i><b>
                        <font face="Arial" size="2" color="#FFFFFF"><?php include("cit_read.php"); ?></font></b></i>
                        </p>
                        <p style="text-indent: 10px; margin: 0 5px">&nbsp;</p>
                        <p style="text-indent: 10px; margin: 0 5px">&nbsp;</p>
                        <p>
                        <b><span style="background-color: #FFFFFF">
                        &nbsp;

                        <a title='<?php if (file_exists("./base/citations/".$_SESSION['Num']."_cit.spb")){ echo "Изменить цитату";}else{echo "Добавить цитату";} ?>' href="re_citation.php"><font face="Arial" size="2" color="#FFCB71">
                        <?php echo "Добавить ЦИТАТУ"; ?>
                        </font></a>
                        &nbsp;</span></b></p>
                        </td>
                        <td width="588" bgcolor="#F7F7E8" valign="top" style="border-left-style: none; border-left-width: medium" rowspan="3">
                        <div align="center">
<?php
//---------чтение информации из БД MySQL в $INFO--------------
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


// читаем личную информацию из БД


$datSQL = mysql_result(mysql_query("SELECT date_rozhd FROM ".$userstable." WHERE num=".$_SESSION['Num']), 0); // дата рождения
$datArrSQL = explode("-",$datSQL);
$INFO[0] = $datArrSQL[2]; // день рождения
$INFO[1] = $datArrSQL[1]; // месяц рождения
$INFO[2] = $datArrSQL[0]; // год рождения

$INFO[4] = mysql_result(mysql_query("SELECT cantry_korn FROM ".$userstable." WHERE num=".$_SESSION['Num']), 0); // страна корн
$INFO[5] = mysql_result(mysql_query("SELECT sity_korn FROM ".$userstable." WHERE num=".$_SESSION['Num']), 0); // город корн
$INFO[6] = mysql_result(mysql_query("SELECT zanjatija FROM ".$userstable." WHERE num=".$_SESSION['Num']), 0); // род занятий
$INFO[7] = mysql_result(mysql_query("SELECT interes FROM ".$userstable." WHERE num=".$_SESSION['Num']), 0); // интересы

MYSQL_CLOSE(); // закрываем соединение с БД
//-------------------------------------------------------------


if($INFO[2]<>0){
                $dat0D = $INFO[0];
                $dat0M = $INFO[1];
                $dat0Y = $INFO[2];

                $dat1D = date("d");
                $dat1M = date("m");
                $dat1Y = date("Y");

                $V = $dat1Y - $dat0Y;
                if ($dat0M > $dat1M){
                        $V = $V - 1;
                }
                if ( ($dat0M == $dat1M) && ($dat0D > $dat1D) ){
                        $V = $V - 1;
                }
                $INFO[8] = $V;
                }

?>
                                <table border="0" style="border-collapse: collapse; border: 1px solid #FFCB71" width="566">
                                        <tr>
                                                <td width="283">
                                                <p align="center">
                                                <img border="0" src='<?php include("user_foto.php"); ?>'></td>
                                                <td width="15">&nbsp;</td>
                                                <td width="260" align="left">
                                                <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                                                <font face="Arial" size="2" color="#663300">Имя:&nbsp;&nbsp;
                                                </font><font face="Arial" size="2" color="#800000">
                                                <b><?php echo $_SESSION['Name']; ?></b></font><p style="margin-top: 0; margin-bottom: 0">
                                                <font face="Arial" size="2" color="#663300">Отчество:&nbsp;&nbsp;
                                                </font><font face="Arial" size="2" color="#800000">
                                                <b><?php echo $_SESSION['Father']; ?></b></font></p>
                                                <p style="margin-top: 0; margin-bottom: 0">
                                                <font face="Arial" size="2" color="#663300">Фамилия:&nbsp;&nbsp;
                                                </font><font face="Arial" size="2" color="#800000">
                                                <b><?php echo $_SESSION['SurName']; ?></b></font></p>
<?php
if($INFO[2]<>0){
                ?><p style="margin-top: 0; margin-bottom: 0"><font face="Arial" size="2" color="#663300">Возраст:&nbsp;&nbsp;</font>
                <font face="Arial" size="2" color="#800000"><b>
                <?php echo $INFO[8]; ?>
                </b></font></p>
                <?php
}
?>
                                                <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                                                <p style="margin-top: 0; margin-bottom: 0">
                                                <font face="Arial" size="2" color="#663300">Место жительства:
                                                </font><font face="Arial" size="2" color="#800000">
                                                <b>
<?php
echo ($_SESSION['Cantry']);
if ( (substr_count($_SESSION['City']," ")) || (substr_count($_SESSION['City'],".")) ){
        echo ", ";
} else {
        echo ", г. ";
}
echo $_SESSION['City'];
?>
                                                </b></font></p>
                                                <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
<?php
if(! empty($INFO[4])){
        ?>

                                                <p style="margin-top: 0; margin-bottom: 0">
                                                <font face="Arial" size="2" color="#663300">Откуда корни:&nbsp;&nbsp;</font><font face="Arial" size="2" color="#800000">
                                                <b>
                                                <?php echo ($INFO[4]);
                                                if(! empty($INFO[5])) {
                                                echo (", г. ".$INFO[5]);
                                                }
                                                ?></b></font></p>
                                                <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
<?php
}
if(! empty($INFO[6])){
        ?>
                                                <p style="margin-top: 0; margin-bottom: 0">
                                                <font face="Arial" size="2" color="#663300">Род занятий:<span lang="en-us">
                                                </span>&nbsp;</font><font face="Arial" size="2" color="#800000">
                                                <b><?php echo $INFO[6]; ?></b></font></p>
                                                <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
        <?php
}
if(! empty($INFO[7])){
        ?>

                                                <p style="margin-top: 0; margin-bottom: 0">
                                                <font face="Arial" size="2" color="#663300">Интересы:&nbsp;&nbsp;
                                                </font><font face="Arial" size="2" color="#800000">
                                                <b><?php echo $INFO[7]; ?></b></font></p>
        <?php
}
?>
                                                <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p></td>
                                        </tr>
                                </table>
                        </div>

<p align="center">
<img border="0" src="images_menu/m01.jpg" width="55" height="71"><a target="_self" title="Адресная книга" href="estado.php?my_menu=directory"><img name="R2" border="0" src="images_menu/m2.jpg" width="88" height="65" onmouseover="mous('R2','images_menu/m2p.jpg')" onmouseout="mous('R2','images_menu/m2.jpg')"></a><a target="_self" title="Сообщения" href="estado.php?my_menu=correspondence"><img name="R3" border="0" src="images_menu/m3.jpg" width="88" height="65" onmouseover="mous('R3','images_menu/m3p.jpg')" onmouseout="mous('R3','images_menu/m3.jpg')"></a><a target="_self" title="Мой поиск" href="estado.php?my_menu=my_search"><img name="R4" border="0" src="images_menu/m4.jpg" width="88" height="65" onmouseover="mous('R4','images_menu/m4p.jpg')" onmouseout="mous('R4','images_menu/m4.jpg')"></a><img border="0" src="images_menu/m02.jpg" width="30" height="65"><a target="_self" title="Моя фотография" href="estado.php?my_menu=my_foto"><img name="R5" border="0" src="images_menu/m5.jpg" width="88" height="65" onmouseover="mous('R5','images_menu/m5p.jpg')" onmouseout="mous('R5','images_menu/m5.jpg')"></a><a target="_self" title="Изменить личные данные" href="estado.php?my_menu=personal_data"><img name="R1" border="0" src="images_menu/m1.jpg" width="88" height="65" onmouseover="mous('R1','images_menu/m1p.jpg')" onmouseout="mous('R1','images_menu/m1.jpg')"></a><img border="0" src="images_menu/m03.jpg" width="55" height="71">
</p>


<?php   // Управление My_Menu на личной странице
if ($_GET["my_menu"]=="personal_data") {
        $MyMenu="Personal_data.php";
} elseif ($_GET["my_menu"]=="directory") {
        $MyMenu="Directory.php";
} elseif ($_GET["my_menu"]=="correspondence") {
        $MyMenu="Correspondence.php";
} elseif ($_GET["my_menu"]=="my_search") {
        $MyMenu="My_search.php";
} elseif ($_GET["my_menu"]=="my_foto") {
        $MyMenu="My_foto.php";
} else {                // Значение по умолчанию
        $MyMenu="Correspondence.php";
}

include("./MyMenu/".$MyMenu);
?>


                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" align="center" valign="bottom" style="border-style: none; border-width: medium" height="431">
                        <a href='
                        <?php
switch($dat1M)
{
    case "01":  $m = "janv"; break;
    case "02":  $m = "fev";  break;
    case "03":  $m = "mart"; break;
    case "04":  $m = "apr";  break;
    case "05":  $m = "maj";  break;
    case "06":  $m = "ijun"; break;
    case "07":  $m = "ijul"; break;
    case "08":  $m = "aug";  break;
    case "09":  $m = "sent"; break;
    case "10":  $m = "okt";  break;
    case "11":  $m = "noj";  break;
    case "12":  $m = "dek";  break;
    default: $m = "janv";
}

echo ("http://starover-pomorec.com/kalendar/".$m.".html"); ?>
'>
                        <img border="0" src="images_menu/kalendar.gif"></a><a target="_self" href="http://starover-pomorec.com/Vestnik/vestnik.html"><img border="0" src="images_menu/vestnik.gif"></a><a target="_self" href="http://starover-pomorec.com/video/v1.html"><img border="0" src="images_menu/kino0000.gif"></a></td>
                        </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" align="center" valign="bottom" style="border-style: none; border-width: medium" height="70">
                        <a href="adminletter.php">
                        <img border="0" src="images_menu/adminletter.gif"></a><p style="margin-top: 0; margin-bottom: 0">&nbsp;</p></td>
                        </tr>
                <tr>
                        <td width="756" colspan="2" background="images_menu/ornament.jpg" height="18"></td>
                </tr>
                <tr>
                        <td width="756" colspan="2"><span lang="ru">
                        <?php
                        include("menu.php");
                        ?>
                        </span></td>
                </tr>
                <tr>
                        <td width="756" colspan="2" bgcolor="#3C1109">&nbsp;</td>
                </tr>
        </table>

<img src="images_menu/m1p.jpg" width="1" height="1" ><img src="images_menu/m2p.jpg" width="1" height="1" ><img src="images_menu/m3p.jpg" width="1" height="1" ><img src="images_menu/m4p.jpg" width="1" height="1" ><img src="images_menu/m5p.jpg" width="1" height="1" >
</div>
<?php if ($_SESSION['Num'] == 1){
echo ("<div align='center'><a target='_blank' href='./Admin/A_read.php'><font face='Arial' size='1' color='#FF0000'>Input for the admin</font></a></div>");
} ?>
<p align="center">&nbsp;</p>
