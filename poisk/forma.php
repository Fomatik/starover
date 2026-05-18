<?php
session_start(); // "PHPSESSID"
?><html>
<head>
<title>ПОИСК СТАРОВЕРОВ-ПОМОРЦЕВ</title>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1251">
<meta name="Description" content="Сайт Борисовской Покровской Старообрядческой общины Древлеправославной Поморской Церкви">
<meta name="Keywords" content="Поиск Старовер Старообрядчество Помор Древлеправославие Церковь г.Борисов Беларусь">
<style type="text/css">
<!--
body,td,th {
        color: #400000;
}
body {
        background-color: #ECEBCA;
}
a:link {
        color: #800000;
        text-decoration: none;
        font-family: Geneva, Arial, Helvetica, sans-serif;
        font-size: 10pt;
        font-style: normal;
        font-weight: bold;
}
a:visited {
        text-decoration: none;
        color: #800000;
        text-decoration: none;
        font-family: Geneva, Arial, Helvetica, sans-serif;
        font-size: 10pt;
        font-style: normal;
        font-weight: bold;
}
a:hover {
        text-decoration: underline;
        color: #800000;
        text-decoration: none;
        font-family: Geneva, Arial, Helvetica, sans-serif;
        font-size: 11pt;
        font-style: normal;
        font-weight: normal;
}
a:active {
        text-decoration: none;
        color: #800000;
        text-decoration: none;
        font-family: Geneva, Arial, Helvetica, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: normal;
}
h1,h2,h3,h4,h5,h6 {
        font-family: Geneva, Arial, Helvetica, sans-serif;
        font-weight: bold;
        padding-left: 10px;
}
h1 {
        font-size: 18px;
}
h2 {
        font-size: 16px;
}
h3 {
        font-size: 14px;
}
.plain {
        text-align: justify;
        text-indent: 10mm;
        padding-left: 10px;
        padding-right: 5px;
}
.news {
        font-family: Geneva, Arial, Helvetica, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: normal;
        color: #400000;
        text-decoration: none;
        text-indent: 5mm;
        padding-right: 5px;
        padding-left: 5px;
}
.style2 {color: #FF0000}
h4 {
        font-size: 12px;
}
.Буквица {
        text-align: justify;
        text-indent: 10mm;
        padding-left: 10px;
        padding-right: 5px;
        font-size: 18px;
        font-weight: bold;
}
-->

</style>
</head>
<body background="./images_menu/begerast281.jpg">
<table width="760" border="0" align="center" cellspacing="0">
  <tr>
    <td colspan="2"><img src="images_menu/gorro.jpg" width="760" height="145"></td>
  </tr>
  <tr>
  <td colspan="2">
  <?php include("./menuEn.php"); ?></td>
  </tr>
  <tr>
    <td background="images_menu/ornament.jpg" bgcolor="#FFCB71" width="760" colspan="2">
        <img src="../images/spacer00.gif" width="1" height="1"><font size="2">&nbsp;
        </font></td>
  </tr>

  <tr>
    <td bgcolor="#FFCB71" width="170">
        <h4 align="center">&nbsp;</h4>
        </td>
    <td bgcolor="#F7F7E8" width="593"><h4><font color="#800000"><span lang="ru">РЕГИСТРАЦИЯ,&nbsp;&nbsp;&nbsp; шаг
        1</span></font></h4></td>
  </tr>
  <tr>
    <td valign="top" bgcolor="#FFCB71" height="586" width="170">
                &nbsp;<p>&nbsp;</p>
                <p>&nbsp;</p>
                <p>
                &nbsp;</td>
    <td valign="top" bgcolor="#F7F7E8" height="40" style="text-align: left; margin-left: 0" width="593">
      &nbsp;<p class="plain" style="text-indent: 0mm; margin-top: 0; margin-left:10px">
                &nbsp;</p>
                <p class="plain" style="text-indent: 0mm; margin-top: 0; margin-left:10px; text-align:center">
                <font color="#993366"><b>Poisk.Starover-Pomorec.com - </b>
                <span lang="ru"><font face="Arial" size="2">сайт для поиска родных,
                близких, а также знакомства и общения.&nbsp;<br>
&nbsp;</font></span></font></p>
                <p class="plain" style="text-indent: 0mm; margin-top: 0; margin-left:10px; text-align:center">
                <font color="#800000"><span lang="ru">Все поля обязательны для
                заполнения!</span></font></p>
                <div align="center">
                        <table border="1" width="531" height="25" bordercolorlight="#FFCB71" style="border-collapse: collapse; border: 1px solid #FFCB71" bordercolordark="#FFCB71">
                                <tr>
                                        <td>
                                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                                        <p style="margin-top: 0; margin-bottom: 0" align="center">
                                        <i><b><font face="Arial" size="2" color="#FF0000">
<?php
$Err=$_GET["error"];
$file_arr = file("errors.txt");
echo $file_arr[$Err-1];
?>
</font></b></i></p>
<form action="reg1.php" method="post">
                <div align="center">
                        <table border="0" style="border-collapse: collapse" width="424">
                                <tr>
                                        <td align="left" width="164" height="30">
                                        &nbsp;</td>
                                        <td align="center" width="256" height="30" valign="bottom">
                                        <font face="Arial" size="1">3 - 15 символов :</font></td>
                                </tr>
                                <tr>
                                        <td align="left" width="164" height="30">
                                        <font face="Arial" color="#800000" size="2">Логин<span lang="ru">:</span></font></td>
                                        <td align="center" width="256" height="30">
                                        <input type="text" name="Nlog"
                                        value='<?php echo($_SESSION['Login']);
                                        unset($_SESSION['Login']);
                                        ?>' size="40" maxlength="15"></td>
                                </tr>
                                <tr>
                                        <td align="left" width="164" height="30">
                                        <font face="Arial" color="#800000" size="2">Пароль<span lang="ru">:</span></font></td>
                                        <td align="center" width="256" height="30"><input type="password" name="Npass" size="40" maxlength="15"></td>
                                </tr>
                                <tr>
                                        <td align="left" width="164" height="30">
                                        <font face="Arial" size="2" color="#800000"><span lang="ru">
                                        Повторите пароль:</span></font></td>
                                        <td align="center" width="256" height="30"><input type="password" name="N2pass" size="40" maxlength="15"></td>
                                </tr>
                                <tr>
                                        <td align="left" width="164" height="30">&nbsp;</td>
                                        <td align="center" width="256" height="30" valign="bottom">
                                        <font face="Arial" size="1">1 - 30 символов :</font></td>
                                </tr>
                                <tr>
                                        <td align="left" width="164" height="30">
                                        <font face="Arial" color="#800000" size="2">Имя<span lang="ru">:</span></font></td>
                                        <td align="center" width="256" height="30"><input type=text name="Ni"
                                        value='<?php echo($_SESSION['Name']);
                                        unset($_SESSION['Name']);
                                        ?>' size="40" maxlength="27"></td>
                                </tr>
                                <tr>
                                        <td align="left" width="164" height="30">
                                        <font face="Arial" color="#800000" size="2">Отчество<span lang="ru">:</span></font></td>
                                        <td align="center" width="256" height="30"><input type="text" name="No"
                                        value='<?php echo($_SESSION['Father']);
                                        unset($_SESSION['Father']);
                                        ?>' size="40" maxlength="27"></td>
                                </tr>
                                <tr>
                                        <td align="left" width="164" height="30">
                                        <font face="Arial" color="#800000" size="2">Фамилия<span lang="ru">:</span></font></td>
                                        <td align="center" width="256" height="30"><input type="text" name="Nf"
                                        value='<?php echo($_SESSION['SurName']);
                                        unset($_SESSION['SurName']);
                                        ?>' size="40" maxlength="27"></td>
                                </tr>
                                <tr>
                                        <td align="left" width="164" height="30">
                                        <font face="Arial" color="#800000" size="2">Страна
                                        <span lang="ru">проживания:</span></font></td>
                                        <td align="center" width="256" height="30"><input type="text" name="Ns"
                                        value='<?php echo($_SESSION['Cantry']);
                                        unset($_SESSION['Cantry']);
                                        ?>' size="40" maxlength="27"></td>
                                </tr>
                                <tr>
                                        <td align="left" width="164" height="30">
                                        <font face="Arial" color="#800000" size="2">Город<span lang="ru">
                                        </span><span lang="ru">(деревня):</span></font></td>
                                        <td align="center" width="256" height="30"><input type="text" name="Ng"
                                        value='<?php echo($_SESSION['City']);
                                        unset($_SESSION['City']);
                                        ?>' size="40" maxlength="27"></td>
                                </tr>
                                <tr>
                                        <td align="left" width="164" height="30">&nbsp;</td>
                                        <td align="center" width="256" height="30">&nbsp;</td>
                                </tr>
                                <tr>
                                        <td align="left" width="164" height="30">
                                        <font face="Arial" color="#800000" size="2">e-mail<span lang="ru">:</span></font></td>
                                <td align="center" width="256" height="30"><input type="text" name="Nm"
                                value='<?php echo($_SESSION['Mail']);
                                unset($_SESSION['Mail']);
                                ?>' size="40" maxlength="27"></td>
                                </tr>
                        </table>
                        <?php
session_destroy();
?>
                        &nbsp;
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</div>
                <p class="plain" style="text-align: left; text-indent: 0mm; margin-top: 11px">

                <p style="text-align: center">
                <input type="submit" value="Продолжить &gt;&gt;&gt;" onclick="this.disabled=1; this.form.submit()">
                </p>
                </form>
                </p>
                </td>
                                </tr>
                        </table>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
                </td>
  </tr>
  <tr>
    <td colspan="2" background="images_menu/ornament.jpg" bgcolor="#FFCB71">
        <font size="2">&nbsp;</font></td>
  </tr>
  <tr><td colspan="2">
    <?php include("./menuEn.php"); ?></td></tr>
  <tr>
    <td colspan="2">
      <table width="100%"  border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td bgcolor="#3C1109">&nbsp;</td>
        </tr>
    </table></td>
  </tr>
</table>
