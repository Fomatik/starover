<?php
session_start();
if($_SESSION['Num'] <> 1){header( "Location: ./entrada.php" ); exit;}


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

// определение количества объявлений:
$sql ="SELECT num, name, father_name, family FROM ".$userstable." WHERE num=".$_GET["id"];
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     header( "Location: ./A_read.php?err=not" );
     exit();
} else {
     $RezArr = mysql_fetch_array($res);
}
$str = $RezArr['name'].' '.$RezArr['father_name'].' '.$RezArr['family'];


?>
<html>

<head>
<meta http-equiv="Content-Language" content="ru">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1251">
<title>Вы действительно хотите удалить</title>
<style fprolloverstyle>A:hover {font-weight: bold}
</style>
</head>

<body>

<p align="center">&nbsp;</p>
<p align="center">&nbsp;</p>
<p align="center">&nbsp;</p>
<p align="center"><font face="Arial" size="5" color="#008080">Вы действительно
хотите удалить аккаунт? :</font></p>
<p align="center"><b><i><font face="Arial" color="#993333" size="2"><?php
echo $str;
?></font></i></b></p>
<p align="center">&nbsp;</p>
<p align="center"><font face="Arial" size="5">
<a href="A_delete.php?id=
<?php
echo $RezArr['num'];
?>">
<font color="#FF0000"><span style="text-decoration: none">ДА</span></font></a></font></p>
<p align="center"><font face="Arial">
<a href="A_read.php">
<span style="text-decoration: none"><font color="#008080">Нет, вернуться назад</font></span></a></font></p>

