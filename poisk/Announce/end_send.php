<?php
session_start();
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
<body background="../images_menu/begerast281.jpg">
<div align="center">
        <table border="0" style="border-collapse: collapse" width="760">
                <tr>
                        <td width="760" colspan="2" height="140">
                        <img border="0" src="../images_menu/gorro.jpg" width="760" height="140"></td>
                </tr>
                <tr>
                        <td width="758" colspan="2"><span lang="ru">
                        <?php
                        include("menu.php");
                        ?>
                        </span></td>
                </tr>
                <tr>
                        <td width="758" colspan="2" background="../images_menu/ornament.jpg" height="18"></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" height="24">&nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8" height="24" style="text-indent: 13">
                        <b><font face="Arial" style="font-size: 9pt" color="#800000">ОТЗЫВЫ</font></b></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" align="center" valign="top">
                        <p style="margin-top: 0; margin-bottom: 0">
                        &nbsp;</p>
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <p style="margin-top: 0; margin-bottom: 0">
                        &nbsp;</p>
                        </td>
                        <td width="588" bgcolor="#F7F7E8" align="center" style="font-family: Arial; font-size: 10pt">
                        <div align="center"></div>
                        <p>&nbsp;</p>
<div align="center">
&nbsp;

<?php

if ($_SESSION['giper'] == 1) {
        ?>
<p><b><font color="#008000" size="2">Ваш отзыв отправлен автору объявления. Спасибо, что откликнулись !</font></b></p>
<p>&nbsp;</p>
<?php if($_GET["order"]){ ?>
<a href='<?php echo ("../visitor.php?order=".$_GET["order"]."&vis_menu=vis_search"); ?>' ><font style="font-size: 9pt" color="#663300">СТРАНИЦА&nbsp; АВТОРА&nbsp; ОБЪЯВЛЕНИЯ</font></a>
<?php } ?>
<p><a href='<?php echo ("./announcement.php?page=".$_GET["p"]); ?>'><font style="font-size: 9pt" color="#663300">ДОСКА&nbsp; ОБЪЯВЛЕНИЙ</font></a></p>
                <?php
}elseif ($_SESSION['giper'] == 2){
                ?>
<b><font color="#008000">Для того, что бы оставить отзыв, пожалуйста, войдите под своим именем и паролем, либо зарегистрируйтесь !</font></b>
<p>&nbsp;</p>
<p><span style="font-size: 9pt"><a href="../entrada.php"><font color="#663300">ВХОД НА САЙТ</font></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="../forma.php"><font color="#663300">РЕГИСТРАЦИЯ</font><a/></span></p>
                <?php
}else{
}

unset($_SESSION['giper']);


?>
</div>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p></td>
                </tr>
                <tr>
                        <td width="756" colspan="2" background="../images_menu/ornament.jpg" height="18"></td>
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




