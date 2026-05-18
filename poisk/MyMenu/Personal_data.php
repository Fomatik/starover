<?php
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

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

$datSQL = mysql_result(mysql_query("SELECT date_rozhd FROM ".$userstable." WHERE num=".$_SESSION['Num']), 0); // дата рождения
$datArrSQL = explode("-",$datSQL);
$array[0] = $datArrSQL[2]; // день рождения
$array[1] = $datArrSQL[1]; // месяц рождения
$array[2] = $datArrSQL[0]; // год рождения

if ($array[1] == 1){$array[1] = "январь";}
if ($array[1] == 2){$array[1] = "февраль";}
if ($array[1] == 3){$array[1] = "март";}
if ($array[1] == 4){$array[1] = "апрель";}
if ($array[1] == 5){$array[1] = "май";}
if ($array[1] == 6){$array[1] = "июнь";}
if ($array[1] == 7){$array[1] = "июль";}
if ($array[1] == 8){$array[1] = "август";}
if ($array[1] == 9){$array[1] = "сентябрь";}
if ($array[1] == 10){$array[1] = "октябрь";}
if ($array[1] == 11){$array[1] = "ноябрь";}
if ($array[1] == 12){$array[1] = "декабрь";}


$zn = array("login", "name", "family", "father_name", "cantry", "sity", "mail", "cantry_korn", "sity_korn", "zanjatija", "interes");

for($i=1; $i<=count($zn); $i++) {
$array[] = mysql_result(mysql_query("SELECT ".$zn[$i-1]." FROM ".$userstable." WHERE num=".$_SESSION['Num']), 0);
}

MYSQL_CLOSE(); // закрываем соединение с БД
?>

<html>

<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1251">
</head>

<body>

<p style="margin-top: 0; margin-bottom: 0" align="center">
<i><b><font face="Arial" size="2" color="#FF0000">
<?php
$Err=$_GET["error"];  // обработчик ошибок
if ($Err == "good") {
        echo "Изменения успешно внесены !";
} elseif (($Err)&&($Err <> "good")) {
        $file_arr = file("errors.txt");
        echo $file_arr[$Err-1];
}
?>
</font></b></i></p>
                        <div align="center">&nbsp;
                        <table border="1" width="566" height="25" bordercolorlight="#FFCB71" style="border-collapse: collapse; border: 1px solid #FFCB71" bordercolordark="#FFCB71">
                                <tr>
                                        <td style="color: #400000">

<p style="margin-top: 0; margin-bottom: 0" align="center">&nbsp;</p>

<form action="MyMenu/p_d_worker.php" method="post">
                <div align="center">
                        <table border="0" style="border-collapse: collapse" width="424">
                                <tr>
                                        <td align="left" width="164" height="30" style="color: #400000">
                                        &nbsp;</td>
                                        <td align="center" width="256" height="30" valign="bottom" style="color: #400000">
                                        <font face="Arial" size="1">3 - 15 символов :</font></td>
                                </tr>
                                <tr>
                                        <td align="left" width="164" height="30" style="color: #400000">
                                        <p>
                                        <font face="Arial" color="#800000" size="2">Логин<span lang="ru">*:</span></font></td>
                                        <td align="center" width="256" height="30" style="color: #400000">
                                        <input type="text" name="Nlog"
                                        value='<?php echo($array[3]); ?>' size="40" maxlength="15"></td>
                                </tr>
                                <tr>
                                        <td width="164" height="30" style="color: #400000">
                                        <p align="left">
                                        <font face="Arial" color="#800000" size="2">Новый пароль*<span lang="ru">:</span></font></td>
                                        <td align="center" width="256" height="30" style="color: #400000">
                                        <input type="password" name="Npass1" size="40" maxlength="15"></td>
                                </tr>
                                <tr>
                                        <td width="164" height="30" style="color: #400000">
                                        <p align="left">
                                        <font face="Arial" size="2" color="#800000"><span lang="ru">
                                        Повторите новый пароль</span>*<span lang="ru">:</span></font></td>
                                        <td align="center" width="256" height="30" style="color: #400000">
                                        <input type="password" name="Npass2" size="40" maxlength="15"></td>
                                </tr>
                                <tr>
                                        <td width="164" height="30" style="color: #400000">&nbsp;</td>
                                        <td align="center" width="256" height="30" valign="bottom" style="color: #400000">
                                        <font face="Arial" size="1">1 - 27 символов :</font></td>
                                </tr>
                                <tr>
                                        <td width="164" height="30" style="color: #400000">
                                        <p align="left">
                                        <font face="Arial" color="#800000" size="2">Фамилия<span lang="ru">*:</span></font></td>
                                        <td align="center" width="256" height="30" style="color: #400000"><input type="text" name="Nf"
                                        value='<?php echo($array[5]); ?>' size="40" maxlength="27"></td>
                                </tr>
                                <tr>
                                        <td width="164" height="30" style="color: #400000">
                                        <p align="left">
                                        <font face="Arial" color="#800000" size="2">Имя<span lang="ru">*:</span></font></td>
                                        <td align="center" width="256" height="30" style="color: #400000"><input type=text name="Ni"
                                        value='<?php echo($array[4]); ?>' size="40" maxlength="27"></td>
                                </tr>
                                <tr>
                                        <td width="164" height="30" style="color: #400000">
                                        <p align="left">
                                        <font face="Arial" color="#800000" size="2">Отчество<span lang="ru">*:</span></font></td>
                                        <td align="center" width="256" height="30" style="color: #400000"><input type="text" name="No"
                                        value='<?php echo($array[6]); ?>' size="40" maxlength="27"></td>
                                </tr>
                                <tr>
                                        <td width="164" height="30" style="color: #400000">
                                        <p align="left">
                                        <font face="Arial" color="#800000" size="2">Страна
                                        <span lang="ru">проживания*:</span></font></td>
                                        <td align="center" width="256" height="30" style="color: #400000"><input type="text" name="Ns"
                                        value='<?php echo($array[7]); ?>' size="40" maxlength="27"></td>
                                </tr>
                                <tr>
                                        <td width="164" height="30" style="color: #400000">
                                        <p align="left">
                                        <font face="Arial" color="#800000" size="2">Город<span lang="ru">*:</span></font></td>
                                        <td align="center" width="256" height="30" style="color: #400000"><input type="text" name="Ng"
                                        value='<?php echo($array[8]); ?>' size="40" maxlength="27"></td>
                                </tr>
                                <tr>
                                        <td width="164" height="30" style="color: #400000">&nbsp;</td>
                                        <td align="center" width="256" height="30" style="color: #400000">&nbsp;</td>
                                </tr>
                                <tr>
                                        <td width="164" height="30" style="color: #400000">
                                        <p align="left">
                                        <font face="Arial" color="#800000" size="2">e-mail*<span lang="ru">:</span></font></td>
                                <td align="center" width="256" height="30" style="color: #400000"><input type="text" name="Nm"
                                value='<?php echo($array[9]); ?>' size="40" maxlength="27"></td>
                                </tr>
                        </table>

                        &nbsp;
                                <div align="center">
                                <table border="0" style="border-collapse: collapse" width="424" height="306">
                                        <tr>
                                                <td width="164" height="38">
                                                <p align="left">
                                                <font face="Arial" size="2" color="#800000">Дата
                                                рождения:</font></td>
                                                <td width="256" style="text-indent: 0; margin-left: 0; margin-right: 0" align="left" height="38">
<p align="center">
<font size="-1" class="hdr"><select class="formbut" name="day">
<option value=0><?php echo($array[0]); ?>
<option value=1>1
<option value=2>2
<option value=3>3
<option value=4>4
<option value=5>5
<option value=6>6
<option value=7>7
<option value=8>8
<option value=9>9
<option value=10>10
<option value=11>11
<option value=12>12
<option value=13>13
<option value=14>14
<option value=15>15
<option value=16>16
<option value=17>17
<option value=18>18
<option value=19>19
<option value=20>20
<option value=21>21
<option value=22>22
<option value=23>23
<option value=24>24
<option value=25>25
<option value=26>26
<option value=27>27
<option value=28>28
<option value=29>29
<option value=30>30
<option value=31>31
</select><span lang="en-us">&nbsp;&nbsp;&nbsp;&nbsp; </span><select name="month" class="formbut">
<option value=0><?php echo($array[1]); ?>
<option value=01>январь
<option value=02>февраль
<option value=03>март
<option value=04>апрель
<option value=05>май
<option value=06>июнь
<option value=07>июль
<option value=08>август
<option value=09>сентябрь
<option value=10>октябрь
<option value=11>ноябрь
<option value=12>декабрь
</select><span lang="en-us">&nbsp;&nbsp;&nbsp;&nbsp; </span><select name="year" class="formbut">
<option value=0><?php echo($array[2]); ?>
<option value=1930>1930
<option value=1931>1931
<option value=1932>1932
<option value=1933>1933
<option value=1934>1934
<option value=1935>1935
<option value=1936>1936
<option value=1937>1937
<option value=1938>1938
<option value=1939>1939
<option value=1940>1940
<option value=1941>1941
<option value=1942>1942
<option value=1943>1943
<option value=1944>1944
<option value=1945>1945
<option value=1946>1946
<option value=1947>1947
<option value=1948>1948
<option value=1949>1949
<option value=1950>1950
<option value=1951>1951
<option value=1952>1952
<option value=1953>1953
<option value=1954>1954
<option value=1955>1955
<option value=1956>1956
<option value=1957>1957
<option value=1958>1958
<option value=1959>1959
<option value=1960>1960
<option value=1961>1961
<option value=1962>1962
<option value=1963>1963
<option value=1964>1964
<option value=1965>1965
<option value=1966>1966
<option value=1967>1967
<option value=1968>1968
<option value=1969>1969
<option value=1970>1970
<option value=1971>1971
<option value=1972>1972
<option value=1973>1973
<option value=1974>1974
<option value=1975>1975
<option value=1976>1976
<option value=1977>1977
<option value=1978>1978
<option value=1979>1979
<option value=1980>1980
<option value=1981>1981
<option value=1982>1982
<option value=1983>1983
<option value=1984>1984
<option value=1985>1985
<option value=1986>1986
<option value=1987>1987
<option value=1988>1988
<option value=1989>1989
<option value=1990>1990
<option value=1991>1991
<option value=1992>1992
<option value=1993>1993
<option value=1994>1994
<option value=1995>1995
<option value=1996>1996
<option value=1997>1997
<option value=1998>1998
<option value=1999>1999
<option value=2000>2000
<option value=2001>2001
<option value=2002>2002
<option value=2003>2003
<option value=2004>2004
<option value=2005>2005
<option value=2006>2006
<option value=2007>2007
<option value=2008>2008
<option value=2009>2009
<option value=2010>2010
</select></font>

                                            </td>
                                        </tr>
                                        <tr>
                                                <td width="426" colspan="2" height="42">
                                                <p align="left"><i><font face="Arial" size="2">Откуда
                                                идут корни<span lang="en-us"> (</span></font><font face="Arial" size="1">до
                                                </font><span lang="en-us"><font face="Arial" size="1">27
                                                символов) :</font></span></i></td>
                                        </tr>
                                        <tr>
                                                <td width="164" height="30">
                                                <p align="left">
                                                <font face="Arial" size="2" color="#800000">Страна:</font></td>
                                                <td width="256" align="left" height="30">
                                                <p align="center">
                                                <input type="text" name="k_cantry" size="31" maxlength="27" value='<?php echo($array[10]); ?>'></td>
                                        </tr>
                                        <tr>
                                                <td width="164" height="30">
                                                <p align="left">
                                                <font face="Arial" size="2" color="#800000">Город:</font></td>
                                                <td width="256" align="left" height="30">
                                                <p align="center">
                                                <input type="text" name="k_city" size="31" maxlength="27" value='<?php echo($array[11]); ?>' ></td>
                                        </tr>
                                        <tr>
                                                <td width="426" colspan="2" height="42" valign="bottom">
                                                <p align="left"><i><font face="Arial" size="2">
                                                Дополнительная информация <span lang="en-us">(</span></font><font face="Arial" size="1">до
                                                5<span lang="en-us">0 символов) :</span></font></i></td>
                                        </tr>
                                        <tr>
                                                <td width="164" height="62">
                                                <p align="left">
                                                <font face="Arial" size="2" color="#800000">Род занятий:</font></td>
                                                <td width="256" align="left" height="62">
                                                <p align="center">&nbsp;<textarea rows="2" name="employ" cols="23"><?php echo($array[12]); ?></textarea></td>
                                        </tr>
                                        <tr>
                                                <td width="164" height="62">
                                                <p align="left">
                                                <font face="Arial" size="2" color="#800000">Интересы:</font></td>
                                                <td width="256" align="left" height="62">
                                                <p align="center">&nbsp;<textarea rows="2" name="interest" cols="23"><?php echo($array[13]); ?></textarea></td>
                                        </tr>
                                        </table>
                                <p></p>
                                <input type="submit" value="Внести изменения" onclick="this.disabled=1; this.form.submit()">
                                </div>


                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</div>
                </form>
                </td>
                                </tr>
                        </table>
                        </div>
                        