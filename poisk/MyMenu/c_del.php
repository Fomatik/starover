<?php // удаление сообщения из переписки
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}
$k = $_GET["k"];
if(! $k){header( "Location: ../estado.php" ); exit;}

$Ret = "../estado.php?my_menu=correspondence";

// подключение к базе данных:
$hostname = "localhost";
$username = "yryyr151_star";
$password = "125898521";

$dbName = "yryyr151_starover";  // имя БД
$userstable = "correspondence";        // имя таблицы

if (MYSQL_CONNECT($hostname,$username,$password) == 0){  // если ошибка соединения
    $err="41" ; // "Ошибка соединения с БД, авторизуйтесь еще раз !"
    header( "Location: ./entrada.php?error=$err" );
    exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
    $err="41" ; // "Ошибка соединения с БД, авторизуйтесь еще раз !"
    header( "Location: ./entrada.php?error=$err" );
    exit();
}

// читаем сообщения из БД
$sql = "SELECT id FROM ".$userstable." WHERE poluch=".$_SESSION['Num']." AND prochtenie='-' AND id=".$k ;
if(!($Res=mysql_query($sql)) || (mysql_num_rows($Res) == 0)) { // если количество найденых записей ноль
     echo "нет записей";
     MYSQL_CLOSE(); // закрываем соединение с БД
    header( "Location: $Ret&error=36" ); exit;
}else{
     mysql_query("UPDATE ".$userstable." SET prochtenie = '+' WHERE poluch=".$_SESSION['Num']." AND id=".$k);
     MYSQL_CLOSE(); // закрываем соединение с БД
     header( "Location: $Ret&error=good" ); // назад
     exit();
}

?>