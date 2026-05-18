<?php
session_start();

if ( (! $_SESSION['Reg1']) ||
     (! $_SESSION['Reg2']) ||
     (! $_SESSION['Reg3']) ||
     (! $_SESSION['Reg4']) ||
     (! $_SESSION['Reg5']) ||
     (! $_SESSION['Reg6']) ||
     (! $_SESSION['Reg7']) ||
     (! $_SESSION['Reg8']) ||
     (! $_SESSION['Reg9']) ||
     (! $_SESSION['Reg10']) ){
        header( "Location:  ./forma.php?error=40" ); // пройдите первый этап регистрации
        exit();
}

$info[0]=$_POST["day"];
$info[1]=$_POST["month"];
$info[2]=$_POST["year"];
$info[3]=$_POST["gender"];
$info[4]=$_POST["k_cantry"];
$info[5]=$_POST["k_city"];
$info[6]=$_POST["employ"];
$info[7]=$_POST["interest"];

for($i=0;$i<=7;$i++) {
       $info[$i]=htmlspecialchars($info[$i]);         // кодируем спецсимволы
       $info[$i]=trim($info[$i]);                     // обрезка пробелов
}
// проверка на максимальную длину строки и обрезка остального:
if (strlen($info[0]) > 2) { $info[0]=substr($info[0], 0, 2); }
if (strlen($info[1]) > 2) { $info[0]=substr($info[1], 0, 2); }
if (strlen($info[2]) > 4) { $info[0]=substr($info[2], 0, 4); }
if (strlen($info[3]) > 1) { $info[0]=substr($info[3], 0, 1); }
if (strlen($info[4]) > 27) { $info[0]=substr($info[4], 0, 27); }
if (strlen($info[5]) > 27) { $info[0]=substr($info[5], 0, 27); }
if (strlen($info[6]) > 50) { $info[0]=substr($info[6], 0, 50); }
if (strlen($info[7]) > 50) { $info[0]=substr($info[7], 0, 50); }

// форматирование регистра:
$info[4]=strtolower($info[4]);
$info[4]=ucfirst($info[4]);
$info[5]=strtolower($info[5]);
$info[5]=ucfirst($info[5]);

// приведение даты к должному виду:
$dat = $info[2].'-'.$info[1].'-'.$info[0];

// подключение к базе данных:
$hostname = "localhost";
$username = "yryyr151_star";
$password = "125898521";

$dbName = "yryyr151_starover";  // имя БД
$userstable = "general";        // имя таблицы

if (MYSQL_CONNECT($hostname,$username,$password) == 0){  // если ошибка соединения
    $err="30" ; // "Извините, ошибка записи !"
    header( "Location: ./forma.php?error=$err" );
    exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
    $err="30" ; // "Извините, ошибка записи !"
    header( "Location: ./forma.php?error=$err" );
    exit();
}

$citation = mysql_result(mysql_query("SELECT citation FROM ".$userstable." WHERE num=1"), 0); // цитата по умолчанию как у администратора

// записываем данные в таблицу:
$q = mysql_query("INSERT INTO ".$userstable."(
login,
pass,
date_registr,
ip,
name,
family,
father_name,
cantry,
sity,
mail,
date_rozhd,
sex,
cantry_korn,
sity_korn,
zanjatija,
interes,
citation
) VALUES (
'".$_SESSION['Reg1']."',
'".$_SESSION['Reg2']."',
'".$_SESSION['Reg3']."',
'".$_SESSION['Reg4']."',
'".$_SESSION['Reg5']."',
'".$_SESSION['Reg6']."',
'".$_SESSION['Reg7']."',
'".$_SESSION['Reg8']."',
'".$_SESSION['Reg9']."',
'".$_SESSION['Reg10']."',
'".$dat."',
'".$info[3]=$_POST["gender"]."',
'".$info[4]=$_POST["k_cantry"]."',
'".$info[5]=$_POST["k_city"]."',
'".$info[6]=$_POST["employ"]."',
'".$info[7]=$_POST["interest"]."',
'".$citation."'
)");

// связываем сессию с конкретным человеком:
$_SESSION['Num'] = mysql_insert_id();

//------------------ отправка сообщения на e-mail: -----------------------------
        $subject = "Поздравляем с регистрацией на Poisk.SP";
        $head="Староверие <starover-pomorec@tut.by>";
        $text_mail="------- http://Poisk.Starover-Pomorec.com --------\n";
        $text_mail.="Здравствуйте, ".$_SESSION['Reg5']." ".$_SESSION['Reg7'].", \n";
        $text_mail.="поздравляем Вас с регистрацией на Poisk.SP!\n";
        $text_mail.="Дата: ".$_SESSION['Reg3']."\n \n";
        $text_mail.="Данные для входа: \n";
        $text_mail.="login ".$_SESSION['Reg1']."\n";
        $text_mail.="password ".$_SESSION['Reg2']."\n \n";
        $text_mail.="С уважением, Poisk.SP \n";
        $text_mail.="--------------------------------------------------";
        mail(trim($_SESSION['Reg10']), $subject, $text_mail, 'From: '.$head);
//--------------- конец отправка сообщения на e-mail: --------------------------
//============ отправка сообщения от имени администрации сайта =================
$text_so = '<b>Здравствуйте, поздравляем Вас с успешной регистрацией!</b><br />Ресурс Староверие создается для
поиска родных и близких, общения и знакомства единомышленников. По всем вопросам работы ресурса обращайтесь к администрации
воспользовавшись ссылкой ниже. <i>Мы ждем Ваших советов и предложений по развитию и усовершенствованию "поисковика".</i> Удачного Вам поиска!<br />
С уважением, Poisk.SP';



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
'".$_SESSION['Num']."',
'".$text_so."'
)");

//========= конец отправки сообщения от имени администрации сайта ==============

unset($_SESSION['Reg1']);
unset($_SESSION['Reg2']);
unset($_SESSION['Reg3']);
unset($_SESSION['Reg4']);
unset($_SESSION['Reg5']);
unset($_SESSION['Reg6']);
unset($_SESSION['Reg7']);
unset($_SESSION['Reg8']);
unset($_SESSION['Reg9']);
unset($_SESSION['Reg10']);

MYSQL_CLOSE(); // закрываем соединение с БД

 //идем дальше:
header( "Location: ./estado.php" );

?>