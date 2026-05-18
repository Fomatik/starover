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
h4 {
        font-family: Geneva, Arial, Helvetica, sans-serif;
        font-weight: bold;
        padding-left: 10px;
}
h4 {
        font-size: 12px;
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
                        <h4><font color="#800000"><span lang="ru">ПОИСК ГРУППЫ ЛЮДЕЙ</span></font></h4></td>
                </tr>
                <tr>
                        <td width="170" bgcolor="#FFCB71" align="center" valign="top">
                        &nbsp;</td>
                        <td width="588" bgcolor="#F7F7E8" align="center" style="font-family: Arial; font-size: 10pt">
                        <div align="center"></div>
                <div align="center">
                        &nbsp;<p class="plain" style="text-indent: 0mm; margin-top: 0; margin-left:10px; text-align:center; margin-bottom:0">
                <font face="Arial" color="#800000" size="2">Эта информация будет
                помещена на доску объявлений.</font></p>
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

  if (theForm.D_info.value == "")
  {
    alert("Введите значение в поле \"D_info\".");
    theForm.D_info.focus();
    return (false);
  }

  if (theForm.D_info.value.length > 500)
  {
    alert("Введите не более 500 знаков в поле \"D_info\".");
    theForm.D_info.focus();
    return (false);
  }
  return (true);
}
//--></script><!--webbot BOT="GeneratedScript" endspan --><form method="POST" action="inquiry.php" onsubmit="return FrontPage_Form1_Validator(this)" language="JavaScript" name="FrontPage_Form1">
                                                <div align="center">
                                                <table width="426" height="20" style="font-family: Arial; color: #800000; font-size: 10pt">
                                                        <tr>
                                                                <td colspan="3" height="12" style="color: #400000">
                                                                <p align="left"><i>Кто разыскивается:</i></td>
                                                        </tr>
                                                        <tr>
                                                                <td height="18" width="136" style="color: #400000">
                                                                </td>
                                                                <td height="18" width="120" style="color: #400000">
                                                                <font color="#AAAAAA">из списка:</font></td>
                                                                <td height="18" width="157" style="color: #400000">
                                                                <p align="left">
                                                                <font color="#AAAAAA">свой текст<span lang="ru">
                                                                <font size="1">(0 - 27)</font></span>:</font></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136" style="color: #400000"><font color="#800000">Ищу*</font>:</td>
                                                                <td width="120" align="left" style="color: #400000">
                                                                <select name="kto_1" class="formbut">
<option value=0>
<option value=родственников>родственников
<option value=друзей>друзей

</select></td>
                                                                <td width="157" align="left" style="color: #400000">
                                                                <font color="#AAAAAA">
                                                                <input name="kto_2" size="19" style="float: left" value='<?php if ($_SESSION['inquiry_Kt']) echo($_SESSION['inquiry_Kt']); unset($_SESSION['inquiry_Kt']); ?>' maxlength="27"></font></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136" style="color: #400000">&nbsp;</td>
                                                                <td width="280" align="left" colspan="2" style="color: #400000">
                                                                &nbsp;</td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136" style="color: #400000">&nbsp;</td>
                                                                <td width="280" align="left" colspan="2" style="color: #400000">
                                                                <font face="Arial" size="1"><span lang="ru">0</span>
                                                                - 27 символов :</font></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136" style="color: #400000"><font color="#800000">Если
                                                                известна фами-лия родственников, семьи:</font></td>
                                                                <td width="280" align="left" colspan="2" style="color: #400000">
                                                                <input type="text" name="rod_f" size="40" value='<?php echo($_SESSION['inquiry_Rf']); unset($_SESSION['inquiry_Rf']); ?>' maxlength="27"></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136" style="color: #400000">&nbsp;</td>
                                                                <td width="280" align="left" colspan="2" style="color: #400000"><input type="hidden" name="forma" value="relatives" >
                                                                &nbsp;</td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136" style="color: #400000">&nbsp;</td>
                                                                <td width="280" align="left" colspan="2" style="color: #400000">&nbsp;</td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136" style="color: #400000">&nbsp;</td>
                                                                <td width="280" align="left" colspan="2" style="color: #400000">
                                                                <font face="Arial" size="1">1 - 
																500<span lang="en-us"> символов :</span></font></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136" style="color: #400000"><font color="#800000">Дополнительная
                                                                информация*:</font></td>
                                                                <td width="280" align="left" colspan="2" style="color: #400000">
                                                                <!--webbot bot="Validation" B-Value-Required="TRUE" I-Maximum-Length="500" -->
                                                                <textarea rows="3" name="D_info" cols="30"><?php echo($_SESSION['inquiry_Dinfo']); unset($_SESSION['inquiry_Dinfo']); ?></textarea></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136" style="color: #400000">&nbsp;</td>
                                                                <td width="280" align="left" colspan="2" style="color: #400000">
                                                                (Например: &quot;<span lang="ru">Проживает
                                                                </span>в Витебской обл.&quot;, &quot;Вместе
                                                                ездили в Мурманск в 2007 г.&quot; и т.п.)</td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136" height="50" style="color: #400000"><i>Разыскивает:</i></td>
                                                                <td width="280" align="left" colspan="2" height="50" style="color: #808080; font-style: italic">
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




