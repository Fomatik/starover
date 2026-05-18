<?php session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}?>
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
function mous(objekt1,urr1) {
document[objekt1].src = urr1
}
//-->
</script>

</head>
<body background="../images_menu/begerast281.jpg">
<div align="center">
        <table border="0" style="border-collapse: collapse" width="760">
                <tr>
                        <td width="760" colspan="2" height="140">
                        <img border="0" src="../images_menu/gorro.jpg"></td>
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
                        <td width="170" bgcolor="#FFCB71" height="24">&nbsp;&nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8" height="24" style="text-indent: 13">
                        <b><font face="Arial" style="font-size: 9pt" color="#800000">УДАЛЕНИЕ ОБЪЯВЛЕНИЯ</font></b></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" align="center" valign="top">
                        &nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8">

                <p style="text-align: center"></p>
                <p style="text-align: center">&nbsp;</p>
                <p style="text-align: center"><b>
                <font face="Arial" size="2" color="#800000"><span lang="ru">Вы
                действительно хотите удалить объявление?</span></font></b></p>
                <p style="text-align: center"><b>
                <font face="Arial" size="2" color="#800000"><span lang="ru">Вместе с
                объявлением будут удалены пришедшие на него отзывы.</span></font></b></p>
                <p style="text-align: center"><font face="Arial" color="#800000">&gt;&gt;&gt;
                <span lang="ru"><a href='<?php echo ("del_search2.php?id=".$_GET["id"]); ?>'><u><font size="2" face="Arial" color="#800000">ПРОДОЛЖИТЬ</font></u></a></span>
                &gt;&gt;&gt;</font></p>
                <p style="text-align: center">&nbsp;</p>
                <p style="text-align: center"><font face="Arial" color="#800000">&lt;&lt;&lt;</font><a href="<?php
if($_SESSION['Num'] == 1){
        echo '../Admin/A_notes_form.php';
}else{
        echo '../estado.php?my_menu=my_search';
}

?>"><font size="2" face="Arial" color="#800000">
                <u><span lang="ru">НАЗАД</span></u> </font></a>
                <font face="Arial" color="#800000">&lt;&lt;&lt;</font><p>&nbsp;</p>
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




