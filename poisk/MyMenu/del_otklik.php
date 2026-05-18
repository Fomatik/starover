<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

$id = $_GET["id_comment"];
if(! $id){
    $err="37" ; // "Запрашиваемая запись не найдена !"
    if($_SESSION['Num'] == 1){
          header( "Location: ../Admin/A_notes_form.php?error=$err" );
          exit();
    }else{
          header( "Location: ../estado.php?my_menu=my_search&error=$err" );
          exit();
    }
}

// определяем кол-во объявлений в базе:
// подключение к базе данных:
$hostname = "localhost";
$username = "yryyr151_star";
$password = "125898521";

$dbName = "yryyr151_starover";  // имя БД
$userstable = "notes_comment";        // имя таблицы

if (MYSQL_CONNECT($hostname,$username,$password) == 0){  // если ошибка соединения
    $err="36" ; // "На момент запроса БД была занята, повторите попытку еще раз !"
    header( "Location: ../estado.php?my_menu=my_search&error=$err" );
    exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
    $err="36" ; // "На момент запроса БД была занята, повторите попытку еще раз !"
    header( "Location: ../estado.php?my_menu=my_search&error=$err" );
    exit();
}

// определение количества отзывов:
$sql ="SELECT * FROM ".$userstable." WHERE id_comment=".$id;
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
    $err="37" ; // "Запрашиваемая запись не найдена !"
    if($_SESSION['Num'] == 1){
          header( "Location: ../Admin/A_notes_form.php?error=$err" );
          exit();
    }else{
          header( "Location: ../estado.php?my_menu=my_search&error=$err" );
          exit();
    }
}

// удаляем само объявление:
$sqlDel = "DELETE FROM ".$userstable." WHERE id_comment=".$id;
if(!($result=mysql_query($sqlDel)) || (mysql_affected_rows() <= 0)){
    $err="36" ; // "На момент запроса БД была занята, повторите попытку еще раз !"
    if($_SESSION['Num'] == 1){
          header( "Location: ../Admin/A_notes_form.php?error=$err" );
          exit();
    }else{
          header( "Location: ../estado.php?my_menu=my_search&error=$err" );
          exit();
    }
}
$err = "del_ot";
    if($_SESSION['Num'] == 1){
          header( "Location: ../Admin/A_notes_form.php?error=$err" );
          exit();
    }else{
          header( "Location: ../estado.php?my_menu=my_search&error=$err" );
          exit();
    }
?>