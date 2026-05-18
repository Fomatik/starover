<?php // чтение цитаты
if(! $_SESSION['Num']){header( "Location: ./entrada.php" ); exit;}

if ($_GET["order"]){
        $N = $_GET['order'];
}else{
        $N = $_SESSION['Num'];
}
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

echo mysql_result(mysql_query("SELECT citation FROM ".$userstable." WHERE num=".$N), 0); // цитата

//MYSQL_CLOSE(); // закрываем соединение с БД
?>