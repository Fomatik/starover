<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

$Text = $_POST["text"];
$Order = $_POST["order"];
$length = 1000; // максимальная длина строки сообщения

$Ret = "../visitor.php?order=".$Order."&vis_menu=message";
if ($Order == 1){ $Ret = "../adminletter.php?"; } // если письмо - админу

//--------------------------------- профилактика -------------------------------
$Text = trim($Text); // обрезаем пробелы
if (empty($Text)){ // если пустая строка
        $return_add = $Ret."&error=35";
        $_SESSION['re_text'] = $Text;
        header( "Location: $return_add" );
        exit;
}
$Text = htmlspecialchars($Text); // кодируем спецсимволы
if (strlen($Text) > $length) { // проверка на макс. длину строки и обрезка остального
        $Text=substr($Text, 0, $length);
}
$arr_char = array("http","www","com","org","net","ru","by","//");  // проверка на рекламу, интернет адреса:
foreach($arr_char as $char) {
        if (substr_count($Text,$char)){
                $_SESSION['re_text'] = $Text;
                $return_add = $Ret."&error=33";
                header( "Location: $return_add" );
                exit;
        }
} // foreach
//------------------------------ конец профилактики ----------------------------

// подключение к базе данных:
$hostname = "localhost";
$username = "yryyr151_star";
$password = "125898521";

$dbName = "yryyr151_starover";  // имя БД
$userstable = "correspondence";        // имя таблицы

if (MYSQL_CONNECT($hostname,$username,$password) == 0){  // если ошибка соединения
    $err="30" ; // "Извините, ошибка записи !"
    header( "Location: $Ret?error=$err" );
    exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
    $err="30" ; // "Извините, ошибка записи !"
    header( "Location: $Ret?error=$err" );
    exit();
}

$dat=date("Y-m-d H:i:s", time() + 8*3600);                  // получение даты-время

// записываем данные в таблицу:
$q = mysql_query("INSERT INTO ".$userstable."(
date,
otprav,
poluch,
text
) VALUES (
'".$dat."',
'".$_SESSION['Num']."',
'".$Order."',
'".$Text."'
)");

$userstable = "general";        // имя таблицы
$eMail = mysql_result(mysql_query("SELECT mail FROM ".$userstable." WHERE num=".$Order), 0); //  фамилия

MYSQL_CLOSE(); // закрываем соединение с БД

//------------------ отправка сообщения на e-mail: -----------------------------
        $subject = "Вам новое сообщение";
        $head="Староверие. Поиск родных и близких <starover-pomorec@tut.by>";
        $text_mail="------- http://Poisk.Starover-Pomorec.com --------\n";
        $text_mail.="Здравствуйте! Вам пришло новое сообщение;\n";
        $text_mail.="Автор: ".$_SESSION['Name']." ".$_SESSION['Father']." ".$_SESSION['SurName']."\n";
        $text_mail.="Дата: ".$dat."\n";
        $text_mail.="--------------------------------------------------";
        mail(trim($eMail), $subject, $text_mail, 'From: '.$head);
//--------------- конец отправка сообщения на e-mail: --------------------------
$return_add = $Ret."&error=good";
header( "Location: $return_add" ); // назад

?>