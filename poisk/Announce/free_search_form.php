<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}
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
                        <img border="0" src="../images_menu/gorro.jpg" width="760" height="145"></td>
                </tr>
                <tr>
                        <td width="758" colspan="2"><span lang="ru">
                        <?php
                        include("./menu.php");
                        ?>
                        </span></td>
                </tr>
                <tr>
                        <td width="758" colspan="2" background="../images_menu/ornament.jpg" height="18"></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" height="24">&nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8" height="24" style="text-indent: 13">
                        <b><font face="Arial" style="font-size: 9pt" color="#800000">
                        ОБЪЯВЛЕНИЕ В СВОБОДНОЙ ФОРМЕ</font></b></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" align="center" valign="top">
                        &nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8" align="center" style="font-family: Arial; font-size: 10pt">
                        <div align="center"></div>
                <div align="center">
                        &nbsp;<p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                                                <p class="plain" style="text-indent: 0mm; margin-top: 0; margin-left:10px; text-align:center; margin-bottom:0">
                <font face="Arial" color="#800000" size="2">После отправления заявки
                Ваше объявление пройдет проверку и оптимизацию для помещения на доску
                объявлений (изменение текста будет с Вами согласовано), после чего
                информация будет <span lang="ru">опубликована на сайте</span>.</font></p>
                                                <p class="plain" style="text-indent: 0mm; margin-top: 0; margin-left:10px; text-align:center; margin-bottom:0">
                &nbsp;</p>
                                                <p class="plain" style="text-indent: 0mm; margin-top: 0; margin-left:10px; text-align:center; margin-bottom:0">
                &nbsp;</p>
                <div align="center">
                        <table border="1" width="531" height="295" bordercolorlight="#FFCB71" style="border-collapse: collapse; border: 1px solid #FFCB71" bordercolordark="#FFCB71">
                                <tr>
                                        <td style="color: #400000">
                                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                                        <p style="margin-top: 0; margin-bottom: 0" align="center">
                                        </p>
                                        <p style="margin-top: 0; margin-bottom: 0" align="center">
                                        <i><b><font face="Arial" size="2" color="#FF0000">&nbsp;<?php
$Err=$_GET["error"];
$file_arr = file("../errors.txt");
echo $file_arr[$Err-1];
session_start();
?>
</font></b></i></p>
                                        <p style="margin-top: 0; margin-bottom: 0" align="center">
                                        &nbsp;</p>
                                        <!--webbot BOT="GeneratedScript" PREVIEW=" " startspan --><script Language="JavaScript" Type="text/javascript"><!--
function FrontPage_Form1_Validator(theForm)
{

  if (theForm.free_info.value == "")
  {
    alert("Введите значение в поле \"free_info\".");
    theForm.free_info.focus();
    return (false);
  }

  if (theForm.free_info.value.length > 500)
  {
    alert("Введите не более 500 знаков в поле \"free_info\".");
    theForm.free_info.focus();
    return (false);
  }
  return (true);
}
//--></script><!--webbot BOT="GeneratedScript" endspan --><form method="POST" action="inquiry.php" onsubmit="return FrontPage_Form1_Validator(this)" language="JavaScript" name="FrontPage_Form1">
                                                <div align="center">
                                                <table width="435" height="20" style="font-family: Arial; color: #800000; font-size: 10pt">
                                                        <tr>
                                                                <td width="153" style="color: #400000">&nbsp;</td>
                                                                <td width="272" align="center" style="color: #400000">
                                                                <font face="Arial" size="1">
																1 - 500 символов :</font></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="153" style="color: #400000"><font color="#800000"><i>
                                                                <span lang="ru">Текст объявления</span>*:</i></font></td>
                                                                <td width="272" align="center" style="color: #400000">
                                                                <!--webbot bot="Validation" B-Value-Required="TRUE" I-Maximum-Length="500" -->
                                                                <textarea rows="4" name="free_info" cols="30"><?php echo($_SESSION['inquiry_Finfo']); unset($_SESSION['inquiry_Finfo']); ?></textarea></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="153" style="color: #400000">&nbsp;</td>
                                                                <td width="272" align="center" style="color: #400000">&nbsp;<input type="hidden" name="forma" value="free" >
</td>
                                                        </tr>
                                                        <tr>
                                                                <td height="50" width="153" style="color: #400000">
                                                                <font color="#800000"><span lang="ru"><i>Автор
                                                                объявления</i></span><i>:</i></font></td>
                                                                <td height="50" width="272" style="color: #808080; font-style: italic">
                                                                <?php include("fio_data.php"); ?></td>
                                                                </tr>
                                                </table>
                                                </div>
                                                <p class="plain" style="text-indent: 0mm; text-align: center; margin-left: 10px; margin-top: 0">
                                                &nbsp;</p>
                                                <p class="plain" style="text-indent: 0mm; text-align: center; margin-left: 10px; margin-top: 0">
                                                <input type="submit" value="Отправить" name="B1" onclick="this.disabled=1; this.form.submit()"></p>
                                        </form>
                                        </p>
                </td>
                                </tr>
                        </table>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
                                </div>
                <p>&nbsp;</p>
                </td>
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




