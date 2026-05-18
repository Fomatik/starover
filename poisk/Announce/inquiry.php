<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}
$AdminMail = "yry.yrin@tut.by";

global $Forma;
global $info;
global $free_info;
$Forma=$_POST["forma"]; // "relatives", "person", "free"

$info[0]=$_POST["Nf"];
$info[1]=$_POST["Ni"];
$info[2]=$_POST["No"];
$info[3]=$_POST["year"];
$info[4]=$_POST["kto_1"];
$info[5]=$_POST["rod_f"];
$info[6]=$_POST["D_info"];

$kto_2=$_POST["kto_2"];
$free_info=$_POST["free_info"];

// кодируем спецсимволы, обрезка пробелов:
for($i=0;$i<=7;$i++) {
       $info[$i]=htmlspecialchars($info[$i]);
       $info[$i]=trim($info[$i]);
}
$kto_2=htmlspecialchars($kto_2);
$free_info=htmlspecialchars($free_info);
$kto_2=trim($kto_2);
$free_info=trim($free_info);

// проверка на максимальную длину строки и обрезка остального:
for ($i=0;$i<=5;$i++){
        if ($i <> 3) {
                $length = 27;
        }else{
                $length = 4;
        }
        if (strlen($info[$i]) > $length){
                $info[$i]=substr($info[$i], 0, $length);
        }
}
if (strlen($info[6]) > 500) { $info[6]=substr($info[6], 0, 500);}
if (strlen($kto_2) > 27) { $kto_2=substr($kto_2, 0, 27);  }
if (strlen($free_info) > 500) { $free_info=substr($free_info, 0, 500);}

if ($kto_2) $info[4]=$kto_2; // если есть свой вариант, то "Ищу" из списка заменяется своим вар.

// проверка на пустую строку:
function Net_str($var,$N_err) {
        global $Forma;
        global $info;
        global $free_info;
        if (empty($var)) {
                  $return_add=$Forma."_search_form.php?error=$N_err";
                  if ($Forma == "person") {
                          $_SESSION['inquiry_Nf']=$info[0];
                          $_SESSION['inquiry_Ni']=$info[1];
                          $_SESSION['inquiry_No']=$info[2];
                          $_SESSION['inquiry_Dinfo']=$info[6];
                  }
                  if ($Forma == "relatives") {
                          $_SESSION['inquiry_Kt']=$info[4];
                          $_SESSION['inquiry_Rf']=$info[5];
                          $_SESSION['inquiry_Dinfo']=$info[6];
                  }
                  if ($Forma == "free") {
                          $_SESSION['inquiry_Finfo']=$free_info;
                    }
                  header( "Location: $return_add" );
                  exit();
        }
}
if ($Forma == "person" ) {
        Net_str($info[0],5);
        Net_str($info[1],4);
}
if ($Forma == "relatives" ) {
        Net_str($info[4],34);
        Net_str($info[6],34);
}
if ($Forma == "free" ) {
        Net_str($free_info,35);
}

// форматирование регистра :
// Ф, И, О, доп Фамилия - с большой буквы
// кого ищу - с маленькой буквы
for ($i=0;$i<=2;$i++) {
        $info[$i]=strtolower($info[$i]); // все буквы - маленькие
        $info[$i]=ucfirst($info[$i]);    // первая - большая
}
$info[4]=strtolower($info[4]);

// проверка на рекламу: интернет адреса:
$arr_add = array("http","www","com","org","net","ru","by","//");
function Nou_address($var) {
        global $Forma;
        global $info;
        global $free_info;

        $arr_add = array("http","www","com","org","net","ru","by","//");
        foreach($arr_add as $add) {
                if (substr_count($var,$add)) {
                    $return_add=$Forma."_search_form.php?error=33";
                    if ($Forma == "person") {
                          $_SESSION['inquiry_Nf']=$info[0];
                          $_SESSION['inquiry_Ni']=$info[1];
                          $_SESSION['inquiry_No']=$info[2];
                          $_SESSION['inquiry_Dinfo']=$info[6];
                    }
                    if ($Forma == "relatives") {
                          $_SESSION['inquiry_Kt']=$info[4];
                          $_SESSION['inquiry_Rf']=$info[5];
                          $_SESSION['inquiry_Dinfo']=$info[6];
                    }
                    if ($Forma == "free") {
                          $_SESSION['inquiry_Finfo']=$free_info;
                    }
                    header( "Location: $return_add" );
                    exit();
                }
        }

}
for ($i=0;$i<=6;$i++) {
        Nou_address ($info[$i]);
}
Nou_address ($free_info);

$data=date("d.m.y - H:i:s", time() + 8*3600); // получение даты-время подачи заявки

if ($Forma == "free" ) {
        //------------------ отправка сообщения на e-mail: -----------------------------
        $subject = "Добавлено новое объявление в свободной форме";
        $head="Староверие. Поиск родных и близких <starover-pomorec@tut.by>";
        $text_mail="------- http://Poisk.Starover-Pomorec.com --------\n";
        $text_mail.="Добавлено новое объявление в свободной форме\n";
        $text_mail.="Автор: ".$_SESSION['SurName']." ".$_SESSION['Name']." ".$_SESSION['Father']."\n";
        $text_mail.="Num: ".$_SESSION['Num']."\n";
        $text_mail.="Дата-время регистрации: ".$data."\n";
        $text_mail.="-------------- Текст объявления:------------------\n";
        $text_mail.=$free_info."\n";
        $text_mail.="--------------------------------------------------";
        mail($AdminMail, $subject, $text_mail, 'From: '.$head);
        //--------------- конец отправка сообщения на e-mail: --------------------------
} else {

//----------------- запись объявления в БД ----------------------------------

// подключение к базе данных:
$hostname = "localhost";
$username = "yryyr151_star";
$password = "125898521";

$dbName = "yryyr151_starover";  // имя БД
$userstable = "notes";        // имя таблицы

if (MYSQL_CONNECT($hostname,$username,$password) == 0){  // если ошибка соединения
        $return_add=$Forma."_search_form.php?error=30"; // "Извините, ошибка записи !"
        if ($Forma == "person") {
                $_SESSION['inquiry_Nf']=$info[0];
                $_SESSION['inquiry_Ni']=$info[1];
                $_SESSION['inquiry_No']=$info[2];
                $_SESSION['inquiry_Dinfo']=$info[6];
        }
        if ($Forma == "relatives") {
                $_SESSION['inquiry_Kt']=$info[4];
                $_SESSION['inquiry_Rf']=$info[5];
                $_SESSION['inquiry_Dinfo']=$info[6];
        }
        header( "Location: $return_add" );
        exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
        $return_add=$Forma."_search_form.php?error=30"; // "Извините, ошибка записи !"
        if ($Forma == "person") {
                $_SESSION['inquiry_Nf']=$info[0];
                $_SESSION['inquiry_Ni']=$info[1];
                $_SESSION['inquiry_No']=$info[2];
                $_SESSION['inquiry_Dinfo']=$info[6];
        }
        if ($Forma == "relatives") {
                $_SESSION['inquiry_Kt']=$info[4];
                $_SESSION['inquiry_Rf']=$info[5];
                $_SESSION['inquiry_Dinfo']=$info[6];
        }
        header( "Location: $return_add" );
        exit();
}

$data=date("Y-m-d H:i:s", time() + 8*3600);                  // получение даты-время

if ($Forma == "relatives"){ // назначаем тип объявления
    $type = "r";
}elseif($Forma == "person"){
    $type = "p";
}elseif($Forma == "free"){
         $type = "f";
}else{
        $type = "f";
}

// записываем данные в таблицу:
$q = mysql_query("INSERT INTO ".$userstable."(
date,
type,
num,
name,
father,
family,
year,
looking,
fam_relatives,
more_info
) VALUES (
'".$data."',
'".$type."',
'".$_SESSION['Num']."',
'".$info[1]."',
'".$info[2]."',
'".$info[0]."',
'".$info[3]."',
'".$info[4]."',
'".$info[5]."',
'".$info[6]."'
)");

MYSQL_CLOSE(); // закрываем соединение с БД
//----------------- конец запись объявления в БД ----------------------------
}

// идем дальше:
header( "Location: accepted.php" );

?>