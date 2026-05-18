<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

$id = $_GET["id"];
if(! $id){
    $err="37" ; // "Запрашиваемая запись не найдена !"
    header( "Location: ../estado.php?my_menu=my_search&error=$err" );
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
    header( "Location: ../estado.php?my_menu=my_search&error=$err" );
    exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
    $err="36" ; // "На момент запроса БД была занята, повторите попытку еще раз !"
    header( "Location: ../estado.php?my_menu=my_search&error=$err" );
    exit();
}

// определение количества объявлений:
$sql ="SELECT num FROM ".$userstable." WHERE id_note=".$id;
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
    $err="37" ; // "Запрашиваемая запись не найдена !"
    if($_SESSION['Num'] == 1){
          header( "Location: ../Admin/A_notes_form.php?error=$err" );
          exit();
    }else{
          header( "Location: ../estado.php?my_menu=my_search&error=$err" );
          exit();
    }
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

// удаляем само объявление:
$sqlDel = "DELETE FROM ".$userstable." WHERE id_note=".$id;
if(!($result=mysql_query($sqlDel)) || (mysql_affected_rows() <= 0)){
        $err="36" ; // "На момент запроса БД была занята, повторите попытку еще раз !"
        header( "Location: ./rev_search_form.php?error=$err" );
        exit();
}else{  // удаляем отзывы
        $userstable = "notes_comment";
        // проверка, есть ли отзывы:
        $sql ="SELECT * FROM ".$userstable." WHERE id_note=".$id;
        if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
        } else {  // если отзывы есть - удаляем
                     $sqlDel = "DELETE FROM ".$userstable." WHERE id_note=".$id;
                     if(!($result=mysql_query($sqlDel)) || (mysql_affected_rows() <= 0)){
                                  $err="36" ; // "На момент запроса БД была занята, повторите попытку еще раз !"
                                  header( "Location: ./rev_search_form.php?error=$err" );
                                  exit();
                     }
        }

}


$err = "del";
    if($_SESSION['Num'] == 1){
          header( "Location: ../Admin/A_notes_form.php?error=$err" );
          exit();
    }else{
          header( "Location: ../estado.php?my_menu=my_search&error=$err" );
          exit();
    }
?>