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
                        <td width="758" colspan="2" background="./images_menu/ornament.jpg" height="18"></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" height="24">
                        <p align="center">
                        <font face="Arial" size="2" color="#FFFFFF"><b>случайные </b></font></td>
                        <td width="588" bgcolor="#F7F7E8" height="24" style="text-indent: 13">
                        <b><font face="Arial" style="font-size: 9pt" color="#800000">РЕЗУЛЬТАТ ПОИСКА</font></b></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" align="center" valign="top">
                        <p style="margin-top: 0; margin-bottom: 0">
                        <font face="Arial" size="2" color="#FFFFFF"><b>пользователи:</b></font></p>
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <?php include("randsearch.php"); ?>
                        <p>&nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8" valign="top">
                        <p>&nbsp;</p>
                        <div align="center"><?php include("r_s_table.php"); ?></div>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        </td>
                </tr>
                <tr>
                        <td width="756" colspan="2" background="./images_menu/ornament.jpg" height="18"></td>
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
