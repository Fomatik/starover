<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

$Num = $_SESSION['Num'];
//-------- Input_Session ---------
// 'Num'
// 'Name'
// 'SurName'
// 'Father'
// 'Cantry'
// 'City'
//-------------$array_str[]-------------------
//0 - login
//1 - pass
//2 - pass
//3 - Фамилия
//4 - Имя
//5 - Отчество
//6 - Страна проживания
//7 - Город
//8 - e-mail
//9 - число рождения
//10 - месяц рождения
//11 - год рождения
//12 - Страна корни
//13 - Город корни
//14 - Род занятий
//15 - Интересы
//---------------------------------------------

foreach($_POST as $index => $val) {  // переводим все в масив
      $array_str[] = $val;
}

$array_str[0] = strtolower($array_str[0]);  // преобразуем в нижний регистр Логин и Пароли
$array_str[1] = strtolower($array_str[1]);
$array_str[2] = strtolower($array_str[2]);

//============================== профилактика : ================================
function Minlen_str($var,$N_err) {  // функция проверки на минимальную длину строки
        if (strlen($var)<3) {
        header( "Location: ../estado.php?my_menu=personal_data&error=$N_err" );
        exit();
        }
} // Minlen_str
function Maxlen_str($var,$maxL,$N_err) {  // функция проверки на максимальную длину строки
        if (strlen($var)>$maxL) {
        header( "Location: ../estado.php?my_menu=personal_data&error=$N_err" );
        exit();
        }
} // Maxlen_str

foreach($array_str as $index => $val) {
      $array_str[$index] = htmlspecialchars($array_str[$index]);    // кодируем спецсимволы
      $array_str[$index] = trim($array_str[$index]);                // обрезка пробелов

      if(($index=0)||(($index>2)&&($index<9))) { // выбор обязательных параметров, кроме паролей (0, 3-8)
              if (empty($array_str[$index])) {   // проверка на пустую строку
                      header( "Location: ../estado.php?my_menu=personal_data&error=34" );
                      exit();
              }
      }
      if (($index>2)&&($index<9)) { // проверка на максимальную длину строки от Имени до E-mail (3-8)
           $t = $index+13;
           Maxlen_str($array_str[$index],27,$t);
      }
} // foreach

Minlen_str($array_str[0],13); Maxlen_str($array_str[0],15,14); // проверка на мин и макс длину строки Логина

if (($array_str[1])&&($array_str[2])) {   // если введены Пароли
      Minlen_str($array_str[1],15); Maxlen_str($array_str[1],15,16); // проверка на мин и макс длину
      if (($array_str[1])<>($array_str[2])) {  // если пароли не совпадают
           header( "Location: ../estado.php?my_menu=personal_data&error=11" );
           exit();
      }
} elseif (($array_str[1])&&(! $array_str[2])) { // Пароль не подтвержден
        header( "Location: ../estado.php?my_menu=personal_data&error=3" );
        exit();
}

// проверка правильности e-mail:
if (!preg_match("/[0-9a-z_]+@[0-9a-z_^\.]+\.[a-z]{2,3}/i", $array_str[8])) {
        header( "Location: ../estado.php?my_menu=personal_data&error=10" );
        exit();
}
//========================= конец профилактики. ================================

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


//определяем дату для записи в БД SQL
$datSQL = mysql_result(mysql_query("SELECT date_rozhd FROM ".$userstable." WHERE num=".$_SESSION['Num']), 0); // дата рождения
$datArrSQL = explode("-",$datSQL);
$D0 = $datArrSQL[2]; // день рождения
$M0 = $datArrSQL[1]; // месяц рождения
$Y0 = $datArrSQL[0]; // год рождения

if($array_str[9]<>0){ // опарация над датой рождения /число/
    $Dnew = $array_str[9];
}else{
    $Dnew = $D0;
}

if($array_str[10]<>0){ // опарация над датой рождения /месяц/
    $Mnew = $array_str[10];
}else{
    $Mnew = $M0;
}

if($array_str[11]<>0){ // опарация над датой рождения /год/
    $Ynew = $array_str[11];
}else{
    $Ynew = $Y0;
}
$newDate = $Ynew."-".$Mnew."-".$Dnew;

// записываем данные в таблицу:
$q = mysql_query("UPDATE ".$userstable." SET
login = '".$array_str[0]."',
family = '".$array_str[3]."',
name = '".$array_str[4]."',
father_name = '".$array_str[5]."',
cantry = '".$array_str[6]."',
sity = '".$array_str[7]."',
mail = '".$array_str[8]."',
date_rozhd = '".$newDate."',
cantry_korn = '".$array_str[12]."',
sity_korn = '".$array_str[13]."',
zanjatija = '".$array_str[14]."',
interes = '".$array_str[15]."' WHERE num = ".$_SESSION['Num']);

if($array_str[1]){ // если есть пароль - меняем пароль
    $q = mysql_query("UPDATE ".$userstable." SET pass = '".$array_str[1]."' WHERE num = ".$_SESSION['Num']);
}

MYSQL_CLOSE(); // закрываем соединение с БД

$_SESSION['Name'] = $array_str[4];    // добавляем данные в сессию
$_SESSION['SurName'] = $array_str[3];
$_SESSION['Father'] = $array_str[5];
$_SESSION['Cantry'] = $array_str[6];
$_SESSION['City'] = $array_str[7];

header( "Location: ../estado.php?my_menu=personal_data&error=good" ); // назад
?>