<?php
session_start();
if( (! $_SESSION['Num']) || (! $_GET["order"]) ){header( "Location: ../entrada.php" ); exit;}

global $num_page;
global $Ret;

$num_page=$_GET["page"];    // номер страницы, кот. сейчас открывается
$Order=$_GET["order"];
$Ret = "visitor.php?order=".$Order."&vis_menu=correspondence";
$X=11; // кол-во сообщений, выводимых на странице - 1

// подключение к базе данных:
$hostname = "localhost";
$username = "yryyr151_star";
$password = "125898521";

$dbName = "yryyr151_starover";  // имя БД
$userstable = "correspondence";        // имя таблицы

if (MYSQL_CONNECT($hostname,$username,$password) == 0){  // если ошибка соединения
    $err="41" ; // "Ошибка соединения с БД, авторизуйтесь еще раз !"
    header( "Location: ./entrada.php?error=$err" );
    exit();
}elseif (mysql_select_db("$dbName") == false){ // если ошибка соединения c таблицей
    $err="41" ; // "Ошибка соединения с БД, авторизуйтесь еще раз !"
    header( "Location: ./entrada.php?error=$err" );
    exit();
}

// поиск переписки вцелом - есть она или нет
$sql ="SELECT id, date, otprav, text FROM ".$userstable." WHERE (otprav=".$_SESSION['Num']." AND poluch=".$Order." ) OR (otprav=".$Order." AND poluch=".$_SESSION['Num']." ) ORDER BY date DESC";
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
        ?><p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;<i><b>
        <font face="Arial" size="2" color="#FF0000"><?php
        echo "Ваша переписка отсутствует !";
        ?></font></b></i></p><?php
} else { // если переписка найдена

                // определение количества сообщений:
                $result = mysql_num_rows($res);

                $fl=floor($result/$X);  // определение числа страниц
                if ($X*$fl == $result) {
                      $pages=$fl;
                } else {
                      $pages=$fl+1;
                }
                if (! $num_page) {// если первый раз открывается
                      $num_page = 1;
                }

                if (($num_page < 1) || ($num_page > $pages)) {// если номер открываемой страницы не соответствует реальному диапазону
                        ?><p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;<i><b>
                        <font face="Arial" size="2" color="#FF0000"><?php
                        echo "Страница не найдена !";
                        ?></font></b></i></p><?php
                } else {  // если всё окей и страница соответствует диапазону, то - всё остальное тело программы
//==============================================================================
?><p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;</p><?php
// определение номеров нач и кон, выводимых на странице:
$N_1=($num_page-1)*$X + 1;
if (($pages == 1) || ($pages == $num_page)) {
        $N_2=$result;
} else {
        $N_2=$N_1-1+$X;
}


$k = 0; // счетчик количества сообщений
WHILE($RezArr = mysql_fetch_array($res)){  // читаем файл
// $RezArr["id"]
// $RezArr["date"]
// $RezArr["otprav"]
// $RezArr["text"]

$k = $k+1;
if ($k < $N_1) {  // если читаемое сообщение меньше нужного диапазона
        continue; // переходим к следующей строке
}

//----------------------------- вывод таблицы ----------------------------------
?>
<table border="0" align="center" style="border-collapse: collapse; border: 1px solid #FFCB71" width="558" height="180">
    <tr>
       <td align="center" style="border-collapse: collapse; border: 1px solid #FFCB71" valign="top">
           <p style="margin-top: 0; margin-bottom: 0"><font face="Arial" size="2" color="#9B4E00">
                  <?php echo $RezArr["date"]; ?>
           </font></p>
           <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
           <p style="margin-top: 0; margin-bottom: 0">
                  <img border="0" src='
                  <?php
                  $arr_p_types = array(".gif",".jpg",".png",".jpeg","n.gif","n.jpg","n.png","n.jpeg");
                  $dir = opendir ("./foto"); // открытие каталога
                  foreach($arr_p_types as $types) { // поиск изображения
                          $I_A="./foto/".$RezArr["otprav"].$types;
                          if (file_exists($I_A)) {
                                  break;
                          } else {
                                  $I_A="./images_menu/noimage4.gif";
                          } // if (file_exists($I_A))
                  } //foreach($arr_p_types as $types)
                  closedir ($dir);  // закрытие каталога
                  echo ($I_A);
                  ?>' height="70">
           </p>
           <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
           <p style="margin-top: 0; margin-bottom: 0">
              <font color="#800000" face="Arial" size="2">
                    <span lang="ru">
                          <?php
                          if ($RezArr["otprav"] == $_SESSION['Num']){
                              $name = $_SESSION['Name'];
                              $father = $_SESSION['Father'];
                              $family = $_SESSION['SurName'];
                          } else {
                              $name = $INFO[3];
                              $father = $INFO[5];
                              $family = $INFO[4];
                          }   
                          echo ($name." ".$father); ?>
                    </span>
              </font>
           </p>
           <p style="margin-top: 0; margin-bottom: 0">
              <font color="#800000" face="Arial" size="2">
                    <span lang="ru">
                          <?php echo ($family); ?>
                    </span>
              </font>
           </p>
       </td>
       <td width="411" style="border-right:medium none #FFCB71; border-top:medium none #FFCB71; border-bottom:medium none #FFCB71; border-left-style: none; border-left-width: medium; ">
           <p style="text-indent: 12px; margin: 12px; margin-top: 0; margin-bottom: 0">
              <span lang="ru">
                    <font face="Arial" color="#9B4E00" size="2">
                          <?php echo $RezArr["text"]; ?>
                    </font>
              </span>
           </p>
       </td>
    </tr>
</table>
<?php

$sum_text = "";
//------------------------- конец вывода таблицы -------------------------------


if ($k == $N_2+1) {  // если читаемое сообщение больше на 1 нужного диапазона
        break; // прекращаем вывод таблиц
}

} // WHILE

?> <p>&nbsp;</p><?php // абзац

//_|<_предыдущая||__||_1_||_..._||_Nd_0_|____|_Nd__||_..._||pages||__||следующая_>|
//______$p1_________________$p3____$p4________________$p5_________________$p7

// значения по умолчанию:
$Nd=7; // длина строки с номерами страниц (нечетное)
$p1=1; $p3=0; $p4=0;
$p5=0; $p7=1;
// кодировщик отображения:
if ($num_page == 1) $p1=0;
if ($num_page == $pages) $p7=0;
if ($pages > $Nd+1) {
        if ($num_page < (floor($Nd/2) + 3)) {
                $p4=2;
        } elseif (($num_page + 1 + floor($Nd/2)) >= $pages) {
                $p4=$pages - $Nd;
        } else {
                $p4=$num_page - floor($Nd/2);
        }
        if ($p4 > 2) $p3=1;
        if (($p4 + $Nd) <> $pages) $p5=1;
}
function OneTable_1 ($hyper_text) { // функция вывода квадрата с гипперссылкой на номер страницы либо текущей страницы
        global $num_page;
        global $Ret;
        if ($hyper_text == $num_page) { // если страница -- текущая
                ?><table border="1" style="border-collapse: collapse; border: 1px solid #FFCB71; float: left; margin-left:2; margin-right:2" width="20" height="20">
                <tr><td align="center"><span lang="en-us">
                <font face="Arial" size="2" color="#3C1109">
                <?php echo $hyper_text; ?>
                </font></span></td></tr>
                </table><?php
        } else {
                $hyper_add=$Ret."&page=".$hyper_text;
                ?><table border="1" style="border-collapse: collapse; border: 1px solid #FFCB71; float: left; margin-left:2; margin-right:2" width="20" height="20" bordercolor="#F7F7E8" bgcolor="#FFCB71">
                <tr><td align="center"><a href='
                <?php echo $hyper_add; ?>
                '><u><font face="Arial" size="2" color="#3C1109">
                <?php echo $hyper_text; ?>
                </font></u></a></td></tr>
                </table><?php
        }
}
Function OneTable_3 ($text){ // функция вывода квадрата с текстом
        ?><table border="0" style="border-collapse: collapse; float: left" width="20" height="20">
        <tr><td> <p align="center">
        <?php echo $text; ?>
        </p> </td></tr>
        </table><?php
}
// расшифровщик отображения:
?>
<table border="0" style="float: left" width="112" height="20" bordercolor="#F7F7E8"><tr><?php
if ($p1) { // если нужно отображать "<предыдущая" - отображаем
        $add=$Ret."&page=".($num_page-1);
        ?><td align="center"><font face="Arial" size="2" color="#FFBE53">&lt;</font>
                <a href='
                <?php echo $add; ?>
                '><font face="Arial" size="2" color="#FFBE53">
                <u>предыдущая</u></font></a>
        <?php
}
?></td></tr></table><?php

if ($pages > $Nd+1) { // если страниц больше, чем Nd+1  (8)
    OneTable_1("1"); // ссылка на 1-ю страницу
    if ($p3) OneTable_3("..."); // первое многоточие
    OneTable_1($p4); // первая цифра из ряда Nd
    for ($i=$p4+1; $i<$p4+$Nd; $i++) {  // отображение остального ряда Nd
        OneTable_1($i);
    }
    if ($p5) OneTable_3("..."); // второе многоточие
    OneTable_1($pages); // ссылка на последнюю страницу
} elseif (($pages > 1) && ($pages <= $Nd+2)) {
    for ($i=1; $i<=$pages; $i++) {  // отображение ссылок на страницы
        OneTable_1($i);
    }
}
if ($p7) { // "следующая>"
        $add=$Ret."&page=".($num_page+1);
        ?><table border="0" style="float: left" width="112" height="20" bordercolor="#F7F7E8">
        <tr><td align="center"><a href='
                <?php echo $add; ?>
                '><font face="Arial" size="2" color="#FFBE53">
                <u>следующая</u></font></a><font face="Arial" size="2" color="#FFBE53">&gt;</font></td></tr>
        </table><?php
}
//==============================================================================
                }

} // if (file_exists($addres))

?>