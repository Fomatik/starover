<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}
if($_SESSION['Num'] == $_POST["order"]){header( "Location: ./announcement.php" ); exit;}

$id = $_POST["id"];  // номер объявления в пользовательской базе Б2 (MyMenu/Search) по базе Б1
$Order = $_POST["order"]; // номер пользователя (автора объявления)
$Kom2 = $_POST["kom"]; // текст отзыва

$Ret = "./otklik_form.php?order=".$Order."&id=".$id."&p=".$_POST["p"];

//------------------------------ профилактика ----------------------------------
$Kom2 = trim($Kom2); // обрезаем пробелы
if (empty($Kom2)){ // если пустая строка
        $_SESSION['Rk'] = $_POST["kom"];
        $return_add = $Ret."&error=35";
        header( "Location: $return_add" );
        exit;
}
$Kom2 = htmlspecialchars($Kom2); // кодируем спецсимволы
if (strlen($Kom2) > 500) { // проверка на макс. длину строки и обрезка остального
        $Kom2 = substr($Kom2, 0, 500);
}
$arr_char = array("http","www","com","org","net","ru","by","//");  // проверка на рекламу, интернет адреса:
foreach($arr_char as $char) {
        if (substr_count($Kom2,$char)){
                $_SESSION['Rk'] = $_POST["kom"];
                $return_add = $Ret."&error=33";
                header( "Location: $return_add" );
                exit;
        }
} // foreach

if(! $id){
        $_SESSION['Rk'] = $_POST["kom"];
        header( "Location: ./announcement.php" );
        exit;
}
//--------------------------- конец профилактики -------------------------------
// записываем новый отзыв:

// подключение к базе данных:
$hostname = "localhost";
$username = "yryyr151_star";
$password = "125898521";

$dbName = "yryyr151_starover";  // имя БД
$userstable = "notes_comment";        // имя таблицы

if (MYSQL_CONNECT($hostname,$username,$password) == 0){  // если ошибка соединения
        $_SESSION['Rk'] = $_POST["kom"];
        $return_add = $Ret."&error=35";
        header( "Location: $return_add" );
        exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
        $_SESSION['Rk'] = $_POST["kom"];
        $return_add = $Ret."&error=35";
        header( "Location: $return_add" );
        exit;
}

$dat=date("Y-m-d H:i:s", time() + 8*3600);                  // получение даты-время

// записываем данные в таблицу:
$q = mysql_query("INSERT INTO ".$userstable."(
date,
id_note,
num_autor,
text
) VALUES (
'".$dat."',
'".$id."',
'".$_SESSION['Num']."',
'".$Kom2."'
)");

if($Order){ // если есть автор
$userstable = "general";        // имя таблицы
$eMail = mysql_result(mysql_query("SELECT mail FROM ".$userstable." WHERE num=".$Order), 0); //  фамилия

//------- строка для отправки сообщения о том, что на объявл. подан отзыв ------
if ( $_POST['name'] <> ""){ // ----> person
        $kago_shukae = "Вы ищете: ".$_POST['name']." ".$_POST['father']." ".$_POST['family'];
}
if ( $_POST['looking'] <> ""){ // ----> relatives
        $kago_shukae = "Вы ищете: ".$_POST['looking']." - ".$_POST['fam_relatives'];
}
//-------------------------конец строки для ... --------------------------------

//============ отправка сообщения от имени администрации сайта =================

$userstable = "correspondence";        // имя таблицы
$dat=date("Y-m-d H:i:s", time() + 8*3600);                  // получение даты-время
// записываем данные в таблицу:
$q = mysql_query("INSERT INTO ".$userstable."(
date,
otprav,
poluch,
text
) VALUES (
'".$dat."',
'1',
'".$Order."',
'Здравствуйте!<br><b>На Ваше объявление был оставлен отзыв </b><br>(".$kago_shukae.")'
)");

//========= конец отправки сообщения от имени администрации сайта ==============
//------------------ отправка сообщения на e-mail: -----------------------------
// чтение файла с e-mail min_1.txt
        $subject = "Новый отзыв";
        $head="Староверие. Поиск родных и близких <starover-pomorec@tut.by>";
        $text_mail="------- http://Poisk.Starover-Pomorec.com --------\n";
        $text_mail.="Здравствуйте! На ваше объявление был оставлен отзыв;\n";
        $text_mail.="Автор: ".$_SESSION['Name']." ".$_SESSION['Father']." ".$_SESSION['SurName']."\n";
        $text_mail.="Дата: ".$dat."\n";
        $text_mail.="--------------------------------------------------";
        mail(trim($eMail), $subject, $text_mail, 'From: '.$head);
//--------------- конец отправка сообщения на e-mail: --------------------------
}

$_SESSION['giper'] = 1;
$return_add = "./end_send.php?order=".$Order."&p=".$_POST["p"];
header( "Location: $return_add" );

?>