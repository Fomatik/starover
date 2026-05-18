<?php
session_start();
if($_SESSION['Num'] <> 1){header( "Location: ./entrada.php" ); exit;}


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

// определение количества объявлений:
$sql ="SELECT * FROM ".$userstable." ORDER BY num";
if(!($res=mysql_query($sql)) || (mysql_num_rows($res) == 0)) { // если количество найденых записей ноль
     $result = 0;
} else {
     $result = mysql_num_rows($res);
}

if($_GET['err'] == "not"){
        echo ('<p align="center"><font face="Arial" color="#FF0000">Удаление не произошло - аккаунт не найден !</font></p>');
}
if($_GET['err'] == "rep"){
        echo ('<p align="center"><font face="Arial" color="#0000FF">На момент запроса БД была занята - повторите запрос еще раз !</font></p>');
}
if($_GET['err'] == "ok"){
        echo ('<p align="center"><font face="Arial" color="#33CC33">Запись удалена !</font></p>');
}
?>
<p align="center"><a href="A_read.php">Управление пользователями</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="A_notes_form.php">Управление объявлениями</a></p>
<table border="1" style="border-collapse: collapse; font-family:Arial" height="166" >
        <tr>
                <td height="35" width="64" align="center"><font color="#C0C0C0"><b>№</b></font></td>
                <td height="35" width="151" align="center"><b>Num</b></td>
                <td height="35" width="151" align="center"><b>Логин</b></td>
                <td height="35" width="151" align="center"><b>Пароль</b></td>
                <td height="35" width="151" align="center"><b>Имя</b></td>
                <td height="35" width="151" align="center"><b>Отчество</b></td>
                <td height="35" width="151" align="center"><b>Фамилия</b></td>
                <td height="35" width="152" align="center"><b>e-mail</b></td>
                <td height="15" width="152" align="center">действия</td>
        </tr>
        <tr>
<?php
while ($RezArr = mysql_fetch_array($res)){
        $n = $n+1;
?>
<tr>
                <td width="64" valign="top" align="center" height="23"><font color="#C0C0C0"><?php echo $n; ?></font></td>
                <td width="151" valign="top" align="center" height="23"><?php echo $RezArr['num']; ?></td>
                <td width="151" valign="top" align="center" height="23"><?php echo $RezArr['login']; ?></td>
                <td width="151" valign="top" align="center" height="23"><?php echo $RezArr['pass']; ?></td>
                <td width="151" valign="top" align="center" height="23"><?php echo $RezArr['name']; ?></td>
                <td width="151" valign="top" align="center" height="23"><?php echo $RezArr['father_name']; ?></td>
                <td width="151" valign="top" align="center" height="23"><?php echo $RezArr['family']; ?></td>
                <td width="152" valign="top" align="center" height="23"><?php echo $RezArr['mail']; ?></td>
                <td width="152" valign="top" align="center" height="15">
<?php
if($RezArr['num'] <> 1){
        echo '<a href="./A_delete_form.php?id='.$RezArr['num'].'"><i>удалить</i></a>';
}
?></td>
</tr>

<?php
} // while
?></tr></table><?php

?>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
