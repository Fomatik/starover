<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ./entrada.php" ); exit;}

$Ainfo[0]=$_POST["Nf"];
$Ainfo[1]=$_POST["city"];
$Ainfo[2]=$_POST["Ni"];
$Ainfo[3]=$_POST["cantry"];
$Ainfo[4]=$_POST["k_city"];
$Ainfo[5]=$_POST["g_r"];
$Ainfo[6]=$_POST["gender"];
$Ainfo[7]=$_POST["k_cantry"];

for($i=0;$i<=7;$i++) {
       $Ainfo[$i]=htmlspecialchars($Ainfo[$i]);         // кодируем спецсимволы
       $Ainfo[$i]=trim($Ainfo[$i]);                     // обрезка пробелов
}
// проверка на максимальную длину строки и обрезка остального,
// правка регистра
for ($i=0;$i<=4;$i++) {
        $_Sl=strlen($Ainfo[$i]);
        if ($_Sl > 27) {
            $Ainfo[$i]=substr($Ainfo[$i], 0, 27);
        }
        $Ainfo[$i]=strtolower($Ainfo[$i]);  // все буквы - маленькие
        $Ainfo[$i]=ucfirst($Ainfo[$i]);     // первая - большая
}
$_Sl=strlen($Ainfo[5]);
        if ($_Sl > 4) {
            $Ainfo[5]=substr($Ainfo[5], 0, 4);
        }
$_Sl=strlen($Ainfo[6]);
        if ($_Sl > 1) {
            $Ainfo[6]=substr($Ainfo[6], 0, 1);
        }
$_Sl=strlen($Ainfo[7]);
        if ($_Sl > 27) {
            $Ainfo[7]=substr($Ainfo[7], 0, 27);
        }
$Ainfo[7]=strtolower($Ainfo[7]);  // все буквы - маленькие
$Ainfo[7]=ucfirst($Ainfo[7]);     // первая - большая

$control = 0;
foreach($Ainfo as $key=>$value){
    if((($key<>5)and($value))||(($key==5)and($value <> '0'))){
       $control = 1;
    }
}
if($control == 0){
        header( "Location: ./formsearch.php?error=25" );
        exit();
}

$Akey[0]='family';
$Akey[1]='sity';
$Akey[2]='name';
$Akey[3]='cantry';
$Akey[4]='sity_korn';
$Akey[5]='date_rozhd';
$Akey[6]='sex';
$Akey[7]='cantry_korn';

for($i=0;$i<=7;$i++){
        if($Ainfo[$i]){
                if($s1){$s1=$s1." AND ";}
                $s1 = $s1."(locate(lower('".$Ainfo[$i]."'),lower(".$Akey[$i]."))>0)";
        }
}

// подключение к базе данных:
$hostname = "localhost";
$username = "yryyr151_star";
$password = "125898521";

$dbName = "yryyr151_starover";  // имя БД
$userstable = "general";        // имя таблицы

if (MYSQL_CONNECT($hostname,$username,$password) == 0){  // если ошибка соединения
    $err="41" ; // "Ошибка соединения с БД, авторизуйтесь еще раз !"
    header( "Location: ./formsearch.php?error=$err" );
    exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
    $err="41" ; // "Ошибка соединения с БД, авторизуйтесь еще раз !"
    header( "Location: ./formsearch.php?error=$err" );
    exit();
}

$sql = "SELECT num FROM ".$userstable." WHERE ".$s1;

$Result = mysql_query($sql);  // выполняем запрос в БД
$NumArr = array(); //очистка массива
while($RezArr = mysql_fetch_array($Result)){  // всё загоняем в массив
   if($RezArr["num"] <> 1) {
      $NumArr[] = $RezArr["num"];
   }
}

MYSQL_CLOSE(); // закрываем соединение с БД

array_unique($NumArr); // Удаляет дублирующиеся значения из массива

if (count($NumArr) == 0){
        header( "Location: ./reading_search.php?page=0" );
        exit();
}else{
        // отправка данных на отображение
        $_SESSION['NumArr']=$NumArr;
        $_SESSION['search_result']=count($NumArr);
        header( "Location: ./reading_search.php?page=1" );

}


?>