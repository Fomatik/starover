<?php session_start();
$control=false;
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

$id = $_GET['id'];
IF((! $_GET['error'])||(($_GET['error'])&&($id))){
if(! $id){
    $err="37" ; // "Запрашиваемая запись не найдена !"
    header( "Location: ./rev_search_form.php?error=$err" );
    exit();
}

// определяем кол-во объявлений в базе:
// подключение к базе данных:
$hostname = "localhost";
$username = "yryyr151_star";
$password = "125898521";

$dbName = "yryyr151_starover";  // имя БД
$userstable = "notes";        // имя таблицы

if (MYSQL_CONNECT($hostname,$username,$password) == 0){  // если ошибка соединения
    $err="36" ; // "На момент запроса БД была занята, повторите попытку еще раз !"
    header( "Location: ./rev_search_form.php?error=$err" );
    exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
    $err="36" ; // "На момент запроса БД была занята, повторите попытку еще раз !"
    header( "Location: ./rev_search_form.php?error=$err" );
    exit();
}

// определение количества объявлений:
$sql ="SELECT * FROM ".$userstable." WHERE id_note=".$id;
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     $err="37" ; // "Запрашиваемая запись не найдена !"
     header( "Location: ./rev_search_form.php?error=$err" );
     exit();
} else {
     $RezArr = mysql_fetch_array($res);
     if($_SESSION['Num'] <> 1){
     if($RezArr['num'] <> $_SESSION['Num']){
                  $err="43" ; // "У Вас недостаточно прав пользователя, что бы выполнить это действие !"
                  header( "Location: ./rev_search_form.php?error=$err" );
                  exit();
     }
     }
}

MYSQL_CLOSE(); // закрываем соединение с БД

$control=true;

}// IF(! $GET['error'])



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
<body background="../images_menu/begerast281.jpg">
<div align="center">
        <table border="0" style="border-collapse: collapse" width="760">
                <tr>
                        <td width="760" colspan="2" height="140">
                        <img border="0" src="../images_menu/gorro.jpg"></td>
                </tr>
                <tr>
                        <td width="758" colspan="2"><span lang="ru">
                        <?php
                        include("menu.php");
                        ?>
                        </span></td>
                </tr>
                <tr>
                        <td width="758" colspan="2" background="../images_menu/ornament.jpg" height="18"></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" height="24">&nbsp;&nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8" height="24" style="text-indent: 13">
                        <b><font face="Arial" style="font-size: 9pt" color="#800000">ИЗМЕНЕНИЕ ОБЪЯВЛЕНИЯ</font></b></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" align="center" valign="top">
                        &nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8">
                        <div align="center">
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p></div>
                        <div align="center">
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p></div>
                        <div align="center">
                             <div align="center"><i><b><font face="Arial" size="2" color="#FF0000">
     <?php     // обработчик ошибок:
     $Err=$_GET["error"];
     if ($Err) {
             $file_arr = file("../errors.txt");
             echo $file_arr[$Err-1];
     }
     ?>
     </font></b></i></div>
     <p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <p align="center" style="margin-top: 0; margin-bottom: 0"><?php include("rsf_worker.php"); ?></p>
                                </div>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</td>
                </tr>
                <tr>
                        <td width="756" colspan="2" background="../images_menu/ornament.jpg" height="18"></td>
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
</div>




