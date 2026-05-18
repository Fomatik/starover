<?php
session_start();
if($_SESSION['Num'] <> 1){header( "Location: ./entrada.php" ); exit;}

$id = $_GET['id'];
if(! $id){
    header( "Location: ./A_read.php?err=not" );
    exit();
}

// определяем кол-во объявлений в базе:
// подключение к базе данных:
$hostname = "localhost";
$username = "yryyr151_star";
$password = "125898521";

$dbName = "yryyr151_starover";  // имя БД
$userstable = "general";        // имя таблицы

if (MYSQL_CONNECT($hostname,$username,$password) == 0){  // если ошибка соединения
    $err="36" ; // "На момент запроса БД была занята, повторите попытку еще раз !"
    header( "Location: ../estado.php?my_menu=my_search&error=$err" );
    exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
    $err="36" ; // "На момент запроса БД была занята, повторите попытку еще раз !"
    header( "Location: ../estado.php?my_menu=my_search&error=$err" );
    exit();
}

// определение, есть ли такой человек с заданным id:
$sql ="SELECT * FROM ".$userstable." WHERE num=".$id;
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     header( "Location: ./A_read.php?err=not" );
     exit();
}

// удаляем само объявление:
$sqlDel = "DELETE FROM ".$userstable." WHERE num=".$id;
if(!($result=mysql_query($sqlDel)) || (mysql_affected_rows() <= 0)){
        header( "Location: ./A_read.php?err=rep" );
        exit();
}

header( "Location: ./A_read.php?err=ok" );


?>