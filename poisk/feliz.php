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
        header( "Location: ./entrada.php" );
        exit();
}
?>
<html>

<head>
<meta http-equiv="Content-Language" content="ru">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1251">
<title>ПОИСК СТАРОВЕРОВ-ПОМОРЦЕВ</title>
<meta name="description" content="Сайт при поддержке Борисовской Покровской Старообрядческой общины Древлеправославной Поморской Церкви">
<meta name="keywords" content="Поиск Старовер Старообрядчество Помор Древлеправославие Церковь Беларусь">
<style>
<!--
body {
        color: #400000;
}
body {
        background-color: #ECEBCA;
}
-->
</style>
</head>
<body background="./images_menu/begerast281.jpg">




<div align="center">
        <table border="0" style="border-collapse: collapse" width="760">
                <tr>
                        <td width="760" colspan="2" height="140">
                        <img border="0" src="images_menu/gorro.jpg"></td>
                </tr>
                <tr>
                        <td width="758" colspan="2"><span lang="ru">
                        <?php include("menuEn.php"); ?></span></td>
                </tr>
                <tr>
                        <td width="758" colspan="2" background="images_menu/ornament.jpg" height="18"></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" height="24">&nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8" height="24" style="text-indent: 13">
                        <font face="Arial" style="font-size: 9pt" color="#800000">
                        <b>РЕГИСТРАЦИЯ,&nbsp;&nbsp;&nbsp; шаг 2</b></font></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" align="center" valign="top">
                        &nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8" align="center">
                        <div align="center"></div>
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <p style="margin-top: 0; margin-bottom: 0">
                        <font face="Arial" size="2" color="#800000">Вы почти зарегистрированы на </font></p>
                        <p style="margin-top: 0; margin-bottom: 0"><font color="#800000"><b><span lang="en-us">
                        Poisk.Starover-Pomorec.com</span> <span lang="en-us">!</span></b></font></p>
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <p style="margin: 0 10px" align="left"><font face="Arial" size="2">
                        Следующие поля не обязательны для заполнения, но, разместив больше
                        информации о себе,&nbsp; Вы&nbsp; облегчите&nbsp; поиск&nbsp; другим&nbsp;
                        людям:&nbsp; а&nbsp; может&nbsp; быть&nbsp; Вас уже кто-нибудь ищет?</font></p>
                        <p style="margin: 0 10px" align="left">&nbsp;</p>
                        <table border="1" width="531" height="25" bordercolorlight="#FFCB71" style="border-collapse: collapse; border: 1px solid #FFCB71" bordercolordark="#FFCB71">
                                <tr>
                                        <td>

                        <p>
                        <form action="reg2.php" method="post">
                                <div align="center">
                                <table border="0" style="border-collapse: collapse" width="398" height="389">
                                        <tr>
                                                <td width="111" height="31">
                                                <font face="Arial" size="2" color="#800000">Дата рождения:</font></td>
                                                <td width="283" colspan="2" style="text-indent: 0; margin-left: 0; margin-right: 0" align="left" height="31">
<font size="-1" class="hdr"><select class="formbut" name="day">
<option value=0>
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
<option value=0>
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
<option value=0>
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
                                                <td width="111" height="41">
                                                <font face="Arial" size="2" color="#800000">Пол:</font></td>
                                                <td width="116" align="left" height="41">
                                                <p align="center"><font color="#800000">
                                                <input type="radio" name="gender" value="1" checked >&nbsp;
                                                М</font></td>
                                                <td width="165" align="left" height="41">
                                        <font color="#800000">
                                        <input type="radio" name="gender" value="2"> Ж</font></td>
                                        </tr>
                                        <tr>
                                                <td width="396" colspan="3" height="40" valign="bottom">
                                                <p align="left"><i><font face="Arial" size="2">Откуда
                                                идут корни<span lang="en-us"> (</span></font><font face="Arial" size="1">до
                                                </font><span lang="en-us"><font face="Arial" size="1">27
                                                символов) :</font></span></i></td>
                                        </tr>
                                        <tr>
                                                <td width="111" height="31">
                                                <font face="Arial" size="2" color="#800000">Страна:</font></td>
                                                <td width="283" colspan="2" align="left" height="31">
                                                <input type="text" name="k_cantry" size="31" maxlength="27"></td>
                                        </tr>
                                        <tr>
                                                <td width="111" height="35">
                                                <font face="Arial" size="2" color="#800000">Город:</font></td>
                                                <td width="283" colspan="2" align="left" height="35">
                                                <input type="text" name="k_city" size="31" maxlength="27"></td>
                                        </tr>
                                        <tr>
                                                <td width="396" colspan="3" height="40" valign="bottom">
                                                <p align="left"><i><font face="Arial" size="2">
                                                Дополнительная информация <span lang="en-us">(</span></font><font face="Arial" size="1">до
                                                5<span lang="en-us">0
                                                символов) :</span></font></i></td>
                                        </tr>
                                        <tr>
                                                <td width="111" height="44">
                                                <font face="Arial" size="2" color="#800000">Род занятий:</font></td>
                                                <td width="283" colspan="2" align="left" height="44">
                                                &nbsp;<textarea rows="2" name="employ" cols="23"></textarea></td>
                                        </tr>
                                        <tr>
                                                <td width="111" height="47">
                                                <font face="Arial" size="2" color="#800000">Интересы:</font></td>
                                                <td width="283" colspan="2" align="left" height="47">
                                                &nbsp;<textarea rows="2" name="interest" cols="23"></textarea></td>
                                        </tr>
                                        </table>
                                <p>&nbsp;
                                </p><p>
                                <input type="submit" value="Готово !" onclick="this.disabled=1; this.form.submit()">
                                </div>


                        </form>
                        </p>

                        </td>
                                </tr>
                        </table>

                        <p>&nbsp;</p>
                        <p>&nbsp;<p>&nbsp;<p>&nbsp;</td>
                </tr>
                <tr>
                        <td width="756" colspan="2" background="images_menu/ornament.jpg" height="18"></td>
                </tr>
                <tr>
                        <td width="756" colspan="2"><span lang="ru">
                        <?php include("menuEn.php"); ?>                        </span></td>
                </tr>
                <tr>
                        <td width="756" colspan="2" bgcolor="#3C1109">&nbsp;</td>
                </tr>
        </table>
</div>




