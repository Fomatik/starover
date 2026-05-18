<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

global $type;
global $id;

$id = $_POST['id'];
$type = $_POST['type'];

$info[0]=$_POST["Nf"];
$info[1]=$_POST["Ni"];
$info[2]=$_POST["No"];
$info[3]=$_POST["year"];
$info[4]=$_POST["kto_1"];
$info[5]=$_POST["rod_f"];
$info[6]=$_POST["D_info"];

$kto_2=$_POST["kto_2"];
//------------------------------ профилактика ----------------------------------
// кодируем спецсимволы, обрезка пробелов:
for($i=0;$i<=7;$i++) {
       $info[$i]=htmlspecialchars($info[$i]);
       $info[$i]=trim($info[$i]);
}
$kto_2=htmlspecialchars($kto_2);
$free_info=htmlspecialchars($free_info);
$kto_2=trim($kto_2);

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
if (strlen($info[6]) > 110) { $info[6]=substr($info[6], 0, 110);}
if (strlen($kto_2) > 27) { $kto_2=substr($kto_2, 0, 27);  }

if ($kto_2) $info[4]=$kto_2; // если есть свой вариант, то "Ищу" из списка заменяется своим вар.

// проверка на пустую строку:
function Net_str($var,$N_err) {
        global $id;
        if (empty($var)) {
                  $return_add = "rev_search_form.php?id=".$id."&error=$N_err";
                  header( "Location: $return_add" );
                  exit();
        }
}
if ($type == "p" ) {
        Net_str($info[0],5);
        Net_str($info[1],4);
}
if ($type == "r" ) {
        Net_str($info[4],34);
        Net_str($info[6],34);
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
function Nou_address($var) {
        global $id;
        $arr_add = array("http","www","com","org","net","ru","by","//");
        foreach($arr_add as $add) {
                if (substr_count($var,$add)) {
                    $return_add = "rev_search_form.php?id=".$id."&error=33";
                    header( "Location: $return_add" );
                    exit();
                }
        }

}
for ($i=0;$i<=6;$i++) { Nou_address ($info[$i]); }
//--------------------------- конец профилактики -------------------------------

// подключение к базе данных:
$hostname = "localhost";
$username = "yryyr151_star";
$password = "125898521";

$dbName = "yryyr151_starover";  // имя БД
$userstable = "notes";        // имя таблицы

if (MYSQL_CONNECT($hostname,$username,$password) == 0){  // если ошибка соединения
    $err="36" ; // "На момент запроса БД была занята, повторите попытку еще раз !"
    header( "Location: ./rev_search_form.php?error=$err" );
    exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
    $err="36" ; // "На момент запроса БД была занята, повторите попытку еще раз !"
    header( "Location: ./rev_search_form.php?error=$err" );
    exit();
}

$sql='SELECT num FROM '.$userstable.' WHERE id_note='.$id;
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     $err="37" ; // "Запрашиваемая запись не найдена !"
     header( "Location: ./rev_search_form.php?error=$err" );
     exit();
}else{
     $RezArr = mysql_fetch_array($res);
     if($_SESSION['Num'] <> 1){
     if($RezArr['num'] <> $_SESSION['Num']){
                  $err="43" ; // "У Вас недостаточно прав пользователя, что бы выполнить это действие !"
                  header( "Location: ./rev_search_form.php?error=$err" );
                  exit();
     }
     }
}

// записываем данные в таблицу:
$q = mysql_query("UPDATE ".$userstable." SET
name = '".$info[1]."',
father = '".$info[2]."',
family = '".$info[0]."',
year = '".$info[3]."',
looking = '".$info[4]."',
fam_relatives = '".$info[5]."',
more_info = '".$info[6]."' WHERE id_note=".$id);

MYSQL_CLOSE(); // закрываем соединение с БД

$err = "rev";
    if($_SESSION['Num'] == 1){
          header( "Location: ../Admin/A_notes_form.php?error=$err" );
          exit();
    }else{
          header( "Location: ../estado.php?my_menu=my_search&error=$err" );
          exit();
    }
?>