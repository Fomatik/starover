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
<script language=javascript>
<!--
function Kn(objekt) {
document[objekt].src = "../images_menu/cir2a.gif"

}
function Ko(objekt) {
document[objekt].src = "../images_menu/cir2.gif"
}

//-->
</script>

</head>
<body background="../images_menu/begerast281.jpg">
<div align="center">
        <table border="0" style="border-collapse: collapse" width="760">
                <tr>
                        <td width="760" colspan="2" height="140">
                        <img border="0" src="../images_menu/gorro.jpg" width="760" height="145"></td>
                </tr>
                <tr>
                        <td width="758" colspan="2"><span lang="ru">
                        <?php if ($_SESSION['Num']){include("menu.php");}else{include("menuEn.php");} ?></span></td>
                </tr>
                <tr>
                        <td width="758" colspan="2" background="../images_menu/ornament.jpg" height="18"></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" height="24">&nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8" height="24" style="text-indent: 13">
                        <b><font face="Arial" style="font-size: 9pt">ДОСКА ОБЪЯВЛЕНИЙ</font></b></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" align="center" valign="top">
                        &nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8" align="center" style="font-family: Arial; font-size: 10pt">
                        <div align="center"></div>
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                                <table border="0" style="border-collapse: collapse" width="460" height="50">
                                        <tr>
                                                <td width="60" align="center" rowspan="5">
                                                &nbsp;</td>
                                                <td width="60" align="center" height="20">
                                                <img name="Cv1" border="0" src="../images_menu/cir2.gif" width="16" height="20"></td>
                                                <td width="225" align="center" height="20" onmouseover="Kn('Cv1')" onmouseout="Ko('Cv1')">
                                                <b>
                                                <u><font size="2" color="#800000">
                                                <a href="person_search_form.php"><font color="#993366">Поиск отдельного
                                                человека</font></a></font></u></b></td>
                                                <td width="66" align="center" rowspan="5">
                                                &nbsp;</td>
                                        </tr>
                                        <tr>
                                                <td width="60">
                                                </td>
                                                <td width="225"></td>
                                                </tr>
                                        <tr>
                                                <td width="60" align="center" height="20">
                                                <img name="Cv2" border="0" src="../images_menu/cir2.gif" width="16" height="20" align="top"></td>
                                                <td width="225" align="center" height="20" onmouseover="Kn('Cv2')" onmouseout="Ko('Cv2')">
                                                <b>
                                                <u><font size="2" color="#800000">
                                                <a href="relatives_search_form.php">
                                                <font color="#993366">Поиск
                                                группы людей</font></a></font></u></b></td>
                                                </tr>
                                        <tr>
                                                <td width="60">
                                                </td>
                                                <td width="225"></td>
                                                </tr>

                                </table>
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <p style="text-align: center; margin-top: 0; margin-bottom: 0">
                        <font color="#808080"><i>Чтобы подать объявление или оставить
                        отзыв, пожалуйста, <b>авторизуйтесь</b>!</i></font></p>
                        <p style="text-align: center; margin-top: 0; margin-bottom: 0">
                        <i>
                        <font color="#808080"><span lang="ru"><font size="2">О</font>бъявления
                        в свободной форме перед публикацией будут проходить проверку. </span></font>
                        </i></p>
                        <p style="text-align: center; margin-top: 0; margin-bottom: 0">
                        &nbsp;</p>
                                <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <p style="margin-top: 0; margin-bottom: 0">
                        <img border="0" src="../images_menu/p.gif" width="567" height="52"></p>
                        <div align="center">
<?php include("./bulletin_board.php"); ?>
                        </div>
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
                        <?php if ($_SESSION['Num']){include("menu.php");}else{include("menuEn.php");} ?>                        </span></td>
                </tr>
                <tr>
                        <td width="756" colspan="2" bgcolor="#3C1109">&nbsp;</td>
                </tr>
        </table>
</div>




