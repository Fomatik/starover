<?php   // добавление гостя в адресную книгу
session_start();
if( (! $_SESSION['Num']) || (! $_GET["order"]) ){header( "Location: ../entrada.php" ); exit;}

if ($_GET["order"] == 1){ // если попытались добавить в книжку админа - домой
        header( "Location: ../estado.php" );
        exit;
}

$Ret = "../visitor.php?order=".$_GET["order"]."&vis_menu=remember";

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



// ищем запись о добавляемом человеке (вдруг уже записан)
$x=0; // обозначает, есть(1) или нет(0) этот адрес в записной книжке
for($i=0; $i<=count($directoryArr)-1; $i++){
    if($directoryArr[$i] == $_GET["order"]){
        $x=1;
    }
}

if ($x==1){
        MYSQL_CLOSE(); // закрываем соединение с БД
        $return_add = $Ret."&error=39";
        header( "Location: $return_add" );
        exit;
}else{
        $directoryArr[] = $_GET["order"];
        if(! $directoryArr[0]){
             unset($directoryArr[0]);
        } // если 1-й элемент массива пустой - удаляем его

        $str = implode("-", $directoryArr);  // формирование строки
        mysql_query("UPDATE ".$userstable." SET directory = '".$str."' WHERE num = ".$_SESSION['Num']);
        MYSQL_CLOSE(); // закрываем соединение с БД
        $return_add = $Ret."&error=good";
        header( "Location: $return_add" );
        exit;
}

?>