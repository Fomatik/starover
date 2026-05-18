<?php

$Login=strtolower($_POST["Nlog"]); // преобразуем в нижний регистр
$Pass1=strtolower($_POST["Npass"]);
$Pass2=strtolower($_POST["N2pass"]);
$Name=$_POST["Ni"];
$SurName=$_POST["Nf"];
$Father=$_POST["No"];
$Cantry=$_POST["Ns"];
$City=$_POST["Ng"];
$Mail=$_POST["Nm"];

// кодируем спецсимволы:
$Login=htmlspecialchars($Login);
$Pass1=htmlspecialchars($Pass1);
$Pass2=htmlspecialchars($Pass2);
$Name=htmlspecialchars($Name);
$SurName=htmlspecialchars($SurName);
$Father=htmlspecialchars($Father);
$Cantry=htmlspecialchars($Cantry);
$City=htmlspecialchars($City);
$Mail=htmlspecialchars($Mail);

// обрезка пробелов:
$Login=trim($Login);
$Pass1=trim($Pass1);
$Pass2=trim($Pass2);
$Name=trim($Name);
$SurName=trim($SurName);
$Father=trim($Father);
$Cantry=trim($Cantry);
$City=trim($City);
$Mail=trim($Mail);

if ($_SESSION){session_destroy();} // удаление старой сессии
// создание сессии:
session_start();
$_SESSION['Login']=$Login ;
$_SESSION['Name']=$Name ;
$_SESSION['SurName']=$SurName ;
$_SESSION['Father']=$Father ;
$_SESSION['Cantry']=$Cantry ;
$_SESSION['City']=$City ;
$_SESSION['Mail']=$Mail ;

// проверка на пустую строку:
function Net_str($var,$N_err) {
        if (empty($var)) {
        header( "Location: ./forma.php?error=$N_err" );
        exit();
        }
}
Net_str($Login,1);
Net_str($Pass1,2);
Net_str($Pass2,3);
Net_str($Name,4);
Net_str($SurName,5);
Net_str($Father,6);
Net_str($Cantry,7);
Net_str($City,8);
Net_str($Mail,9);

// проверка на минимальную и максимальную длину строки:
function Minlen_str($var,$N_err) {
        if (strlen($var)<3) {
        header( "Location: ./forma.php?error=$N_err" );
        exit();
        }
}
function Maxlen_str($var,$maxL,$N_err) {
        if (strlen($var)>$maxL) {
        header( "Location: ./forma.php?error=$N_err" );
        exit();
        }
}
Minlen_str($Login,13);
Maxlen_str($Login,15,14);
Minlen_str($Pass1,15);
Maxlen_str($Pass1,15,16);

Maxlen_str($Name,27,17);
Maxlen_str($SurName,27,18);
Maxlen_str($Father,27,19);
Maxlen_str($Cantry,27,20);
Maxlen_str($City,27,21);
Maxlen_str($Mail,27,22);

// проверка правильности e-mail:
if (!preg_match("/[0-9a-z_]+@[0-9a-z_^\.]+\.[a-z]{2,3}/i", $Mail)) {
        $err="10" ;
        header( "Location: ./forma.php?error=$err" );
        exit();
}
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

// --------ПРОВЕРКА НА СУЩЕСТВОВАНИЕ ТАКОГО ЛОГИНА----------

// количество найденных записей по запросу логина. если записей не найдено, rez=0, т.е. такого логина нет
$q = mysql_query("SELECT login FROM ".$userstable." WHERE login='".$Login."'");
$rez = mysql_num_rows($q);

if ($rez > 0){ // если есть такой логин - назад с ошибкой
    $err="12" ;
    header( "Location: ./forma.php?error=$err" );
    exit();
}

// проверка, совпадают ли Pass1 и Pass2:
if ($Pass1 <> $Pass2) {
        $err="11" ;
        header( "Location: ./forma.php?error=$err" );
        exit();
}
   $dat=date("Y-m-d H:i:s", time() + 8*3600);                  // получение даты-время регистрации

  if (!empty($_SERVER['HTTP_CLIENT_IP']))       // получение IP
  {
    $ip=$_SERVER['HTTP_CLIENT_IP'];
  }
  elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
  {
    $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
  }
  else
  {
    $ip=$_SERVER['REMOTE_ADDR'];
  }

// форматирование регистра:
  $Name=strtolower($Name);
  $Name=ucfirst($Name);
$SurName=strtolower($SurName);
$SurName=ucfirst($SurName);
  $Father=strtolower($Father);
  $Father=ucfirst($Father);
$Cantry=strtolower($Cantry);
$Cantry=ucfirst($Cantry);
  $City=strtolower($City);
  $City=ucfirst($City);

// передаём данные в следующий скрипт по регистрации:
$_SESSION['Reg1']=$Login;
$_SESSION['Reg2']=$Pass1;
$_SESSION['Reg3']=$dat;
$_SESSION['Reg4']=$ip;
$_SESSION['Reg5']=$Name;
$_SESSION['Reg6']=$SurName;
$_SESSION['Reg7']=$Father;
$_SESSION['Reg8']=$Cantry;
$_SESSION['Reg9']=$City;
$_SESSION['Reg10']=$Mail;

MYSQL_CLOSE(); // закрываем соединение с БД

// другие переменные в сессии, удаление лишнего:
unset($_SESSION['Login']);
unset($_SESSION['Mail']);
// идем дальше:
header( "Location: ./feliz.php" );
?>