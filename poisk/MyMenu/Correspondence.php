<?php
//обработчик ошибок:
$Err=$_GET["error"];  // обработчик ошибок
if ($Err == "good") {
        ?><p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;<i><b>
        <font face="Arial" size="2" color="#FF0000">Сообщение скрыто !</font></b></i></p><?php
} elseif (($Err)&&($Err <> "good")) {
        $file_arr = file("errors.txt");
        ?><p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;<i><b>
        <font face="Arial" size="2" color="#FF0000"><?php echo $file_arr[$Err-1]; ?></font></b></i></p><?php
}
?><p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;</p><?php
//конец обработки ошибок.
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

$Ret = "estado.php?my_menu=correspondence";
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

// читаем сообщения из БД
$Result = mysql_query("SELECT id, date, otprav, text FROM ".$userstable." WHERE poluch=".$_SESSION['Num']." AND prochtenie='-' ORDER BY date DESC");

while($RezArr = mysql_fetch_array($Result)){  // всё загоняем в массив
   $str = array('id'=>$RezArr["id"], 'date'=>$RezArr["date"], 'otprav'=>$RezArr["otprav"], 'text'=>$RezArr["text"]);
   $SA[] = $str;
}
MYSQL_CLOSE(); // закрываем соединение с БД

$k = count($SA);
if ($k >= 1){
For($i=0; $i<=$k-1; $i++){ // ГЛАВНЫЙ ЦИКЛ
//============================== вывод таблицы =================================

?><table align="center" width="560" height="42" <?php

if ($i == $k-1){   // если конец массива-выборки
        ?>style="border-collapse: collapse; border: 1px solid #FFCB71" <?php
} else {
        ?>style="border-left:1px solid #FFCB71; border-right:1px solid #FFCB71; border-top:1px solid #FFCB71; border-bottom:0px solid #FFCB71; border-collapse: collapse; " <?php
}
                        ?>>
                <tr>
                        <td align="center" width="130" rowspan="2" valign="top" style="border-left:1px solid #FFCB71; border-right:1px solid #FFCB71; border-top:1px solid #FFCB71; border-bottom:medium none #FFCB71; border-collapse: collapse; ">
                        <p align="center" style="margin-top: 0; margin-bottom: 0">
                        <font color="#663300" face="Arial" size="1">
                        <span lang="ru">
                        <?php echo $SA[$i]["date"]; // дата-время отправки сообщения
                        ?>
                        </span></font>
                        <p align="center" style="margin-top: 0; margin-bottom: 0"></p>
                        <img border="0" src='
                        <?php
                        $arr_p_types = array(".gif",".jpg",".png",".jpeg","n.gif","n.jpg","n.png","n.jpeg");
                        $dirI = opendir ("./foto"); // открытие каталога
                        foreach($arr_p_types as $types) { // поиск изображения
                                 $I_A="./foto/".$SA[$i]["otprav"].$types;  // подстановка Num
                                  if (file_exists($I_A)) {
                                          break;
                                  } else {
                                          $I_A="./images_menu/noimage4.gif";
                                  }// if (file_exists($I_A))
                        } //foreach($arr_p_types as $types)
                        echo ($I_A);
                        ?>' height="70" vspace="5">
                        <p align="center" style="margin-top: 0; margin-bottom: 0">
                              <span><font size="1">&nbsp;</font></span>
                        </p>
                        </td>
                        <td width="424" height="21" style="border-style:none; border-width:medium; " bordercolor="#FFCB71" bgcolor="#FFCB71" colspan="2">
                        <p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:10px">
                        <font face="Arial" color="#800000"><span lang="ru">
                        <?php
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

// читаем сообщения из БД
$sql ='SELECT * FROM '.$userstable.' WHERE num='.$SA[$i]["otprav"];
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     $s="Человек не нейден";
}else{
     $Arr[0] = mysql_result(mysql_query("SELECT name FROM ".$userstable." WHERE num=".$SA[$i]["otprav"]), 0);
     $Arr[1] = mysql_result(mysql_query("SELECT father_name FROM ".$userstable." WHERE num=".$SA[$i]["otprav"]), 0);
     $Arr[2] = mysql_result(mysql_query("SELECT family FROM ".$userstable." WHERE num=".$SA[$i]["otprav"]), 0);
     $s = $Arr[0]." ".$Arr[1]." ".$Arr[2];
}
echo $s;  // подстановка Имя  Отчество  Фамилия

                        ?>
                        </span></font></td>
                </tr>
                <tr>
                        <td style="border-style:none; border-width:medium; margin-top: 10; margin-bottom: 10" bordercolor="#FFCB71" width="393">
                        <p style="text-indent: 10px; margin: 0 10px">&nbsp;</p>
                        <p style="text-indent: 10px; margin: 0 10px"><span lang="ru">
                        <font color="#663300">
                        <?php echo $SA[$i]["text"]; // вывод текста сообщения
                        ?>
                        </font></span></p>
                        <p style="text-indent: 10px; margin: 0 10px">&nbsp;</p></td>
                        <td style="border-left:1px solid #FFCB71; border-right:1px solid #FFCB71; border-top:medium none #FFCB71; border-bottom:medium none #FFCB71; border-collapse: collapse" width="-2" valign="top">
<?php if($SA[$i]["otprav"] <> "1"){ ?>
                        <a title="Показать переписку" href='
                        <?php echo ("../visitor.php?order=".$SA[$i]["otprav"]."&vis_menu=correspondence"); ?>
                        '>
                        <img border="0" src="images_menu/corr1.gif" width="28" height="28" vspace="5"></a>
<?php } ?>
                        <p style="margin-top: 0; margin-bottom: 0"></p>
                        <a title="Скрыть сообщение" href='
                        <?php echo ("./MyMenu/c_del.php?k=".$SA[$i]["id"]);  // вставка номера сообщения
                        ?>
                        '>
                        <img border="0" src="images_menu/corr2.gif" width="28" height="28" vspace='<?php if ($SA[$i]["otprav"] == "1"){ echo "5"; }else{ echo "2"; } ?>'></a></td>
                        </tr>
        </table>
<?php

//=========================== конец вывода таблицы =============================


} // For($i=0; $i<=count($SA)-1; $i++)
MYSQL_CLOSE(); // закрываем соединение с БД
}else{ // если файл с сообщениями пустой или отсутствует
        ?><p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;<i><b>
        <font face="Arial" size="2" color="#FF0000"><?php
        echo "У Вас нет новых сообщений !";
        ?></font></b></i></p><?php
}
?>