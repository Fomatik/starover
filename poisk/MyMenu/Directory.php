<html>
<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

//---------чтение информации из БД MySQL в $INFO--------------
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


// читаем личную информацию из БД


$DirectSQL = mysql_result(mysql_query("SELECT directory FROM ".$userstable." WHERE num=".$_SESSION['Num']), 0);
$DirectArr = explode("-",$DirectSQL);

if(! $DirectArr[0]){
             unset($DirectArr[0]);
} // если 1-й элемент массива пустой - удаляем его

$b = count($DirectArr); // определяет количество записей

if ($b <> 0) { // если есть записи
                ?><p align="center">&nbsp;<i><b><font face="Arial" size="2" color="#FF0000">
                <?php
                //---------------------------------- обработчик ошибок
                $Err=$_GET["error"];
                if ($Err == "good") {
                          echo "Запись удалена !" ;
                } elseif ($Err) {
                          $file_arr = file("errors.txt");
                          echo $file_arr[$Err-1];
                //------------------------------конец обработчик ошибок
                }
                ?>
                </font></b></i></p>
                <div align="right"><?php
                // ===НАЧАЛО главный цикл
                for($i=0;$i<=($b-1);$i++) {
                        $k=0;
                        $sql ='SELECT * FROM '.$userstable.' WHERE num='.$DirectArr[$i];
                        if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
                            $k="Человек не нейден";
                        }else{
                            $Arr[0] = mysql_result(mysql_query("SELECT name FROM ".$userstable." WHERE num=".$DirectArr[$i]), 0);
                            $Arr[1] = mysql_result(mysql_query("SELECT father_name FROM ".$userstable." WHERE num=".$DirectArr[$i]), 0);
                            $Arr[2] = mysql_result(mysql_query("SELECT family FROM ".$userstable." WHERE num=".$DirectArr[$i]), 0);
                        }
                        // вывод таблички с адресатом
                        ?><p><table border="0" style="border-collapse: collapse" width="537">
                           <tr>
                               <td align="center" width="117">
                                    <img border="0" align="center" src='
                                    <?php
                                    $arr_p_types = array(".gif",".jpg",".png",".jpeg","n.gif","n.jpg","n.png","n.jpeg");
                                    $dir = opendir ("./foto"); // открытие каталога
                                    foreach($arr_p_types as $types) {
                                            $I_A="./foto/".$DirectArr[$i].$types;
                                            if (file_exists($I_A)) {
                                                    break;
                                            } else {
                                                    $I_A="./images_menu/noimage4.gif";
                                            }
                                    }
                                    closedir ($dir);  // закрытие каталога

                                    echo ($I_A);

                                    ?>' height="65" >
                               </td>
                               <td align="center">
                                    <a title="Перейти" href='<?php echo ("../visitor.php?order=".$DirectArr[$i]); ?>'>
                                       <font size="4" color="#9B4E00"><?php
          if($k == "0"){
             echo ($Arr[0]." ".$Arr[1]." ".$Arr[2]);
          }else{ echo $k;}
             ?></font>
                                    </a>
                               </td>
                               <td align="center" width="99">
                                    <a title="Удалить адрес из записной книжки" href='<?php echo ("MyMenu/dir_del_worker.php?ord=".$DirectArr[$i]); ?>' >
                                       <img border="0" src="images_menu/corr2.gif">
                                    </a>
                               </td>
                           </tr>
                        </table></p><?php
                } //while
                // ===КОНЕЦ главный цикл

                ?> </div> <?php

} else {// ($b == 0)

        ?><div align="center">
          <i><b><font face="Arial" size="2" color="#FF0000">Записная книжка пуста !</font></b></i>
          </div>
        <?php
}
MYSQL_CLOSE(); // закрываем соединение с БД
?>
</html>