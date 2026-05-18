<?php session_start();
if (! $_SESSION['Num']){header( "Location: ./entrada.php" ); exit;}
if ($_GET["order"] == 1){ header( "Location: ./estado.php" ); exit;}
if (! $_GET["order"]){header( "Location: ./estado.php" ); exit;}
if ($_SESSION['Num'] == $_GET["order"]){header( "Location: ./estado.php" ); exit;}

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

$sql ='SELECT * FROM '.$userstable.' WHERE num='.$_GET["order"];
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     MYSQL_CLOSE(); // закрываем соединение с БД
     header( "Location: ./estado.php" ); exit;
}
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
                        <td width="170" bgcolor="#FFCB71" height="24">&nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8" height="24" style="text-indent: 13">
                        <b><font face="Arial" style="font-size: 9pt">В ГОСТЯХ :</font></b></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" align="center" valign="top">
                        <p style="text-indent: 10px; margin: 0 5px"><i><b>
                        <font face="Arial" size="2" color="#FFFFFF"><?php include("cit_read.php"); ?></font></b></i>
                        </p>
                        <p style="text-indent: 10px; margin: 0 5px">&nbsp;</p>
                        <p style="text-indent: 10px; margin: 0 5px">&nbsp;</p>
                        </td>
                        <td width="588" bgcolor="#F7F7E8">
                        <div align="center">
<?php


// читаем личную информацию гостя из БД

$datSQL = mysql_result(mysql_query("SELECT date_rozhd FROM ".$userstable." WHERE num=".$_GET["order"]), 0); // дата рождения
$datArrSQL = explode("-",$datSQL);
$INFO[0] = $datArrSQL[2]; // день рождения
$INFO[1] = $datArrSQL[1]; // месяц рождения
$INFO[2] = $datArrSQL[0]; // год рождения

$INFO[3] = mysql_result(mysql_query("SELECT name FROM ".$userstable." WHERE num=".$_GET["order"]), 0); // имя
$INFO[4] = mysql_result(mysql_query("SELECT family FROM ".$userstable." WHERE num=".$_GET["order"]), 0); //  фамилия
$INFO[5] = mysql_result(mysql_query("SELECT father_name FROM ".$userstable." WHERE num=".$_GET["order"]), 0); // отчество
$INFO[6] = mysql_result(mysql_query("SELECT cantry FROM ".$userstable." WHERE num=".$_GET["order"]), 0); // страна жительства
$INFO[7] = mysql_result(mysql_query("SELECT sity FROM ".$userstable." WHERE num=".$_GET["order"]), 0); // город жительства
$INFO[8] = mysql_result(mysql_query("SELECT cantry_korn FROM ".$userstable." WHERE num=".$_GET["order"]), 0); // страна корн
$INFO[9] = mysql_result(mysql_query("SELECT sity_korn FROM ".$userstable." WHERE num=".$_GET["order"]), 0); // город корн
$INFO[10] = mysql_result(mysql_query("SELECT zanjatija FROM ".$userstable." WHERE num=".$_GET["order"]), 0); // род занятий
$INFO[11] = mysql_result(mysql_query("SELECT interes FROM ".$userstable." WHERE num=".$_GET["order"]), 0); // интересы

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
                $INFO[12] = $V;
                }
?>
                                <table border="0" style="border-collapse: collapse; border: 1px solid #FFCB71" width="566">
                                        <tr>
                                                <td width="283">
                                                <p align="center">
                                                <img border="0" src='
<?php
$arr_p_types = array(".gif",".jpg",".png",".jpeg","n.gif","n.jpg","n.png","n.jpeg");
$dir = opendir ("./foto"); // открытие каталога
foreach($arr_p_types as $types) {
        $I_A="./foto/".$_GET["order"].$types;
        if (file_exists($I_A)) {
                break;
        } else {
                $I_A="./images_menu/noimage4.gif";
        }
}
closedir ($dir);  // закрытие каталога

echo ($I_A);
?>'></td>
                                                <td width="15">&nbsp;</td>
                                                <td width="260" align="left">
                                                <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                                                <font face="Arial" size="2" color="#663300">Имя:&nbsp;&nbsp;
                                                </font><font face="Arial" size="2" color="#800000">
                                                <b><?php echo $INFO[3]; ?></b></font><p style="margin-top: 0; margin-bottom: 0">
                                                <font face="Arial" size="2" color="#663300">Отчество:&nbsp;&nbsp;
                                                </font><font face="Arial" size="2" color="#800000">
                                                <b><?php echo $INFO[5]; ?></b></font></p>
                                                <p style="margin-top: 0; margin-bottom: 0">
                                                <font face="Arial" size="2" color="#663300">Фамилия:&nbsp;&nbsp;
                                                </font><font face="Arial" size="2" color="#800000">
                                                <b><?php echo $INFO[4]; ?></b></font></p>
<?php
if($INFO[2]<>0){
                ?><p style="margin-top: 0; margin-bottom: 0"><font face="Arial" size="2" color="#663300">Возраст:&nbsp;&nbsp;</font>
                <font face="Arial" size="2" color="#800000"><b>
                <?php echo $INFO[12]; ?>
                </b></font></p>
                <?php
}
?>
                                                <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                                                <p style="margin-top: 0; margin-bottom: 0">
                                                <font face="Arial" size="2" color="#663300">Место жительства:
                                                </font><font face="Arial" size="2" color="#800000">
                                                <b><?php echo ($INFO[6].", г.".$INFO[7]); ?></b></font></p>
                                                <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
<?php
if(! empty($INFO[8])){
        ?>

                                                <p style="margin-top: 0; margin-bottom: 0">
                                                <font face="Arial" size="2" color="#663300">Откуда корни:&nbsp;&nbsp;</font><font face="Arial" size="2" color="#800000">
                                                <b>
                                                <?php echo ($INFO[8]);
                                                if(! empty($INFO[9])) {
                                                echo (", г. ".$INFO[9]);
                                                }
                                                ?></b></font></p>
                                                <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
<?php
}
if(! empty($INFO[10])){
        ?>
                                                <p style="margin-top: 0; margin-bottom: 0">
                                                <font face="Arial" size="2" color="#663300">Род занятий:<span lang="en-us">
                                                </span>&nbsp;</font><font face="Arial" size="2" color="#800000">
                                                <b><?php echo $INFO[10]; ?></b></font></p>
                                                <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
        <?php
}
if(! empty($INFO[11])){
        ?>

                                                <p style="margin-top: 0; margin-bottom: 0">
                                                <font face="Arial" size="2" color="#663300">Интересы:&nbsp;&nbsp;
                                                </font><font face="Arial" size="2" color="#800000">
                                                <b><?php echo $INFO[11]; ?></b></font></p>
        <?php
}
?>
                                                <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p></td>
                                        </tr>
                                </table>
                        </div>

<p align="center">

   <img border="0" src="images_menu/v01.jpg" width="55" height="65"><a target="_self" href='<?php echo("visitor.php?order=".$_GET["order"]."&vis_menu=vis_search"); ?>' title='<?php echo ($INFO_1[0]." ".$INFO_1[2]." разыскивает"); ?>'><img name="R3" border="0" src="images_menu/v3p.jpg" width="88" height="65" onmouseover="mous('R3','images_menu/v3a.jpg')" onmouseout="mous('R3','images_menu/v3p.jpg')"></a><a target="_self" href='<?php echo("visitor.php?order=".$_GET["order"]."&vis_menu=vis_directory"); ?>' title="Адресная книга"><img name="R5" border="0" src="images_menu/v5p.jpg" width="88" height="65" onmouseover="mous('R5','images_menu/v5a.jpg')" onmouseout="mous('R5','images_menu/v5p.jpg')"></a><img border="0" src="images_menu/v02.jpg" width="30" height="65"><a target="_self" href='<?php echo("visitor.php?order=".$_GET["order"]."&vis_menu=message"); ?>' title="Написать сообщение"><img name="R1" border="0" src="images_menu/v1p.jpg" width="88" height="65" onmouseover="mous('R1','images_menu/v1a.jpg')" onmouseout="mous('R1','images_menu/v1p.jpg')"></a><a target="_self" href='<?php echo("visitor.php?order=".$_GET["order"]."&vis_menu=correspondence"); ?>' title="Показать нашу переписку"><img name="R2" border="0" src="images_menu/v2p.jpg" width="88" height="65" onmouseover="mous('R2','images_menu/v2a.jpg')" onmouseout="mous('R2','images_menu/v2p.jpg')"></a><a target="_self" href="./VisMenu/add_rec.php<?php echo ("?order=".$_GET["order"]); ?>" title="Добавить адрес в мою адресную книгу"><img name="R4" border="0" src="images_menu/v4p.jpg" width="88" height="65" onmouseover="mous('R4','images_menu/v4a.jpg')" onmouseout="mous('R4','images_menu/v4p.jpg')"></a><img border="0" src="images_menu/v03.jpg" width="55" height="65">

</p>


<?php   // Управление Vis_Menu на странице гостя
if ($_GET["vis_menu"]=="message") {
        $VisMenu="Message.php";
} elseif ($_GET["vis_menu"]=="correspondence") {
        $VisMenu="Correspondence.php";
} elseif ($_GET["vis_menu"]=="vis_search") {
        $VisMenu="Vis_search.php";
} elseif ($_GET["vis_menu"]=="remember") {
        $VisMenu="Remember.php";
} elseif ($_GET["vis_menu"]=="vis_directory") {
                $VisMenu="Vis_directory.php";
} else {                // Значение по умолчанию
        $VisMenu="Vis_search.php";
}

include("./VisMenu/".$VisMenu);
?>


                        <p>&nbsp;</p>
                        <p>&nbsp;</td>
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
<img src="images_menu/v1a.jpg" width="1" height="1" ><img src="images_menu/v2a.jpg" width="1" height="1" ><img src="images_menu/v3a.jpg" width="1" height="1" ><img src="images_menu/v4a.jpg" width="1" height="1" ><img src="images_menu/v5a.jpg" width="1" height="1" >
</div>

