<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ./entrada.php" ); exit;}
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
                        <?php
                        include("menu.php");
                        ?>
                        </span></td>
                </tr>
                <tr>
                        <td width="758" colspan="2" background="images_menu/ornament.jpg" height="18"></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" height="24">
                        <p align="center">
                        <font face="Arial" size="2" color="#FFFFFF"><b>случайные </b></font></td>
                        <td width="593" bgcolor="#F7F7E8" height="24" style="text-indent: 13">
                        <b><font face="Arial" style="font-size: 9pt" color="#800000">ПОИСК</font></b></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" align="center" valign="top">
                        <p style="margin-top: 0; margin-bottom: 0">
                        <font face="Arial" size="2" color="#FFFFFF"><b>пользователи:</b></font></p>
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <?php include("randsearch.php"); ?>
                        <p>&nbsp;</td>
                        <td width="593" bgcolor="#F7F7E8" align="center" valign="top">
                        <div align="center"></div>
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <table border="0" style="border-collapse: collapse" width="389" height="70">
                                <tr>
                                        <td width="143" height="26" align="right"><img border="0" src="images_menu/u0.gif" width="25" height="25" align="center" hspace="0"><img border="0" src="images_menu/u0.gif" width="25" height="25" align="center" hspace="0"><img border="0" src="images_menu/u0.gif" width="25" height="25" align="center" hspace="0"></td>
                                        <td align="center" width="100" height="26"><b>
                                        <font face="Arial" color="#993366">ПОИСК</font></b></td>
                                        <td width="140" height="26"><b>
                                        <img border="0" src="images_menu/u0.gif" width="25" height="25" align="center" hspace="0"><img border="0" src="images_menu/u0.gif" width="25" height="25" align="center" hspace="0"><img border="0" src="images_menu/u0.gif" width="25" height="25" align="center" hspace="0"></b></td>
                                </tr>
                                <tr>
                                        <td colspan="3">
                        <p style="margin: 0 10px" align="center"><i>
                        <font face="Arial" color="#800000">по
                        базе зарегистрированных пользователей</font></i></p>
                                        </td>
                                        </tr>
                        </table>
                        <p style="margin: 0 10px" align="center">&nbsp;</p>
                        <p style="margin: 0 10px" align="center">&nbsp;</p>
                        <table border="1" width="517" height="25" bordercolorlight="#FFCB71" style="border-collapse: collapse; border: 1px solid #FFCB71" bordercolordark="#FFCB71">
                                <tr>
                                        <td>
                        <p style="margin-top: 0; margin-bottom: 0" align="center">&nbsp;</p>
                        <p style="margin-top: 0; margin-bottom: 0" align="center"><i><b><font face="Arial" size="2" color="#FF0000">
<?php
$Err=$_GET["error"];
if ($Err) {
$file_arr = file("errors.txt");
echo $file_arr[$Err-1];
}
?>
</font></b></i></p>
<p style="margin-top: 0; margin-bottom: 0" align="center">&nbsp;</p>
                        <form action="search.php" method="post">
                                <div align="center">
                                <table border="0" style="border-collapse: collapse" width="329" height="278">
                                        <tr>
                                                <td width="111" height="31">
                                                <font color="#800000" face="Arial" size="2">Имя:</font></td>
                                                <td width="214" colspan="2" style="text-indent: 0; margin-left: 0; margin-right: 0" align="left" height="31">
                                                <input type="text" name="Ni" size="31" maxlength="27"></td>
                                        </tr>
                                        <tr>
                                                <td width="111" height="31">
                                                <font color="#800000" face="Arial" size="2">Фамилия:</font></td>
                                                <td width="214" colspan="2" style="text-indent: 0; margin-left: 0; margin-right: 0" align="left" height="31">
                                                <input type="text" name="Nf" size="31" maxlength="27"></td>
                                        </tr>
                                        <tr>
                                                <td width="111" height="31">
                                                <font face="Arial" size="2" color="#800000">Год рождения:</font></td>
                                                <td width="123" style="text-indent: 0; margin-left: 0; margin-right: 0" align="left" height="31">
                                                <p><font size="-1" class="hdr"><select name="g_r" class="formbut">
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
</select></font><font face="Arial" size="2" color="#800000"><span lang="en-us">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                </span>Пол:</font></td>
                                                <td width="89" style="text-indent: 0; margin-left: 0; margin-right: 0" align="left" height="31">
                                                <p><font color="#800000">
                                                <input type="radio" name="gender" value="1">&nbsp;М<span lang="en-us">
                                                </span>
                                        <input type="radio" name="gender" value="2"> Ж</font></td>
                                        </tr>
                                        <tr>
                                                <td width="327" colspan="3" height="50">
                                                <i><font face="Arial" size="2">Место проживания </font><span lang="en-us">
                                                <font face="Arial" size="1">:</font></span></i></td>
                                        </tr>
                                        <tr>
                                                <td width="111" height="31">
                                                <font face="Arial" size="2" color="#800000">Страна:</font></td>
                                                <td width="214" colspan="2" height="31">
                                                <input type="text" name="cantry" size="31" maxlength="27"></td>
                                        </tr>
                                        <tr>
                                                <td width="111" height="31">
                                                <font face="Arial" size="2" color="#800000">Город
                                                (деревня):</font></td>
                                                <td width="214" colspan="2" height="31">
                                                <input type="text" name="city" size="31" maxlength="27"></td>
                                        </tr>
                                        <tr>
                                                <td width="327" colspan="3" height="50">
                                                <p align="left"><i><font face="Arial" size="2">Откуда
                                                идут корни </font><span lang="en-us">
                                                <font face="Arial" size="1">:</font></span></i></td>
                                        </tr>
                                        <tr>
                                                <td width="111" height="31">
                                                <font face="Arial" size="2" color="#800000">Страна:</font></td>
                                                <td width="214" colspan="2" align="left" height="31">
                                                <input type="text" name="k_cantry" size="31" maxlength="27"></td>
                                        </tr>
                                        <tr>
                                                <td width="111" height="32">
                                                <font face="Arial" size="2" color="#800000">Город
                                                (деревня):</font></td>
                                                <td width="214" colspan="2" align="left" height="32">
                                                <input type="text" name="k_city" size="31" maxlength="27"></td>
                                        </tr>
                                        </table>
                                <p>&nbsp;
                                <input type="submit" value="Искать">
                                </p>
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
                        <?php
                        include("menu.php");
                        ?>
                        </span></td>
                </tr>
                <tr>
                        <td width="756" colspan="2" bgcolor="#3C1109">&nbsp;</td>
                </tr>
        </table>
</div>




