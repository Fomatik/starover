<?php

$Login=$_POST["log"];
$Pass1=$_POST["pas"];

// кодируем спецсимволы:
$Login=htmlspecialchars($Login);
$Pass1=htmlspecialchars($Pass1);

// обрезка пробелов:
$Login=trim($Login);
$Pass1=trim($Pass1);

// проверка на пустую строку:
function Net_str($var,$N_err) {
        if (empty($var)) {
        header( "Location: ./entrada.php?error=$N_err" );
        exit();
        }
}
Net_str($Login,1);
Net_str($Pass1,2);

// --------ПРОВЕРКА НА СУЩЕСТВОВАНИЕ ТАКОГО ЛОГИНА----------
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


$sql ="SELECT num FROM ".$userstable." WHERE login='".$Login."' AND pass='".$Pass1."'";
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     MYSQL_CLOSE(); // закрываем соединение с БД
     $err="42" ;
     header( "Location: ./entrada.php?error=$err" );   // на выход
     exit();
}else{
     // читаем  БД
     $Result = mysql_query("SELECT num, name, family, father_name, cantry, sity FROM ".$userstable." WHERE login='".$Login."' AND pass='".$Pass1."'");
     $RezArr = mysql_fetch_array($Result);  // всё загоняем в массив

     MYSQL_CLOSE(); // закрываем соединение с БД
}

if ($_SESSION){session_destroy();} // удаление старой сессии
session_start(); // создание сессии
$_SESSION['Name']=$RezArr["name"];
$_SESSION['SurName']=$RezArr["family"];
$_SESSION['Father']=$RezArr["father_name"];
$_SESSION['Cantry']=$RezArr["cantry"];
$_SESSION['City']=$RezArr["sity"];

$_SESSION['Num']=$RezArr["num"];

// идем дальше:
header( "Location: ./estado.php" );
?>