<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ./entrada.php" ); exit;}

$Text = $_POST["ci_text"];
$length = 1000; // максимальная длина цитаты

$Ret = "./re_citation.php?error=33";

//--------------------------------- профилактика -------------------------------
$Text = trim($Text); // обрезаем пробелы

$Text = htmlspecialchars($Text); // кодируем спецсимволы
if (strlen($Text) > $length) { // проверка на макс. длину строки и обрезка остального
        $Text=substr($Text, 0, $length);
}
$arr_char = array("http","www","com","org","net","ru","by","//");  // проверка на рекламу, интернет адреса:
foreach($arr_char as $char) {
        if (substr_count($Text,$char)){
                $_SESSION['ret_text'] = $Text;
                header( "Location: $Ret" );
                exit;
        }
} // foreach
//------------------------------ конец профилактики ----------------------------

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

// изменяем личную информацию в БД
mysql_query("UPDATE ".$userstable." SET citation = '".$Text."' WHERE num = ".$_SESSION['Num']);
MYSQL_CLOSE(); // закрываем соединение с БД

header( "Location: ./estado.php" ); // назад
?>