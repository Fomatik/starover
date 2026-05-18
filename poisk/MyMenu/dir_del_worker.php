<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}
$N = $_GET["ord"];
if(! $N){header( "Location: ../estado.php?my_menu=directory" ); exit;}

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
$DirStrSQL = mysql_result(mysql_query("SELECT directory FROM ".$userstable." WHERE num=".$_SESSION['Num']), 0); // строка с адресами
$directoryArr = explode("-",$DirStrSQL);

$b =0;
// ищем запись об удаляемом человеке и удаляем его
for($i=0; $i<=count($directoryArr)-1; $i++){
    if($directoryArr[$i] == $N){
        $x=$i;
        $b=1;
    }
}
if($b=1){
   unset($directoryArr[$x]);
   if(! $directoryArr[0]){
             unset($directoryArr[0]);
   } // если 1-й элемент массива пустой - удаляем его
   $str = implode("-", $directoryArr);  // формирование строки
   mysql_query("UPDATE ".$userstable." SET directory = '".$str."' WHERE num = ".$_SESSION['Num']);
   MYSQL_CLOSE(); // закрываем соединение с БД
   header( "Location: ../estado.php?my_menu=directory&error=good" );
}else{
   MYSQL_CLOSE(); // закрываем соединение с БД
   header( "Location: ../estado.php?my_menu=directory&error=37" );
}

?>