<?php
session_start();
if (! $_SESSION['Num']){
        $_SESSION['giper'] = 2;
        header( "Location: ./end_send.php" );
        exit;
}
if($_SESSION['Num'] == $_GET['order']){header( "Location: ./announcement.php" ); exit;}

if((! $_GET['order'])||(! $_GET['id'])||(! $_GET['p'])){
        header( "Location: ./announcement.php" );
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
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <p style="margin-top: 0; margin-bottom: 0"><i><font color="#FF0000">
                        <b>
<?php
$Err=$_GET["error"];
if ($Err) {
        $file_arr = file("../errors.txt");
        echo $file_arr[$Err-1];
}
?>
                        </b></font></i></p>
                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>

                        <div align="center">
                                <table width="548">
                                        <tr>
                                                <td>
                                                <p align="center" style="margin-bottom: 0"><b><font face="Arial" color="#008000">
                                                <span lang="ru">Если Вы обладаете какой-либо информацией о разыскиваемых,
                                                </span></font></b></p>
                                                                                                <p align="center" style="margin-top: 0">
                                                                                                <b>
                                                                                                <font face="Arial" color="#008000">
                                                <span lang="ru">&#1087;&#1086;&#1078;&#1072;&#1083;&#1091;&#1081;&#1089;&#1090;&#1072;, &#1079;&#1072;&#1087;&#1086;&#1083;&#1085;&#1080;&#1090;&#1077; &#1080; &#1086;&#1090;&#1087;&#1088;&#1072;&#1074;&#1100;&#1090;&#1077; &#1092;&#1086;&#1088;&#1084;&#1091;
                                                </span>!</font></b></p></td>
                                        </tr>
                                </table>
                                <p align="center" style="margin-top: 0">&nbsp;</p>
                                <table border="1" style="border-collapse: collapse; border: 1px solid #FFFFFF" width="569" height="32" bgcolor="#FFCB71">
                                        <tr>
                                                <td width="126" align="center" style="border-collapse: collapse; border: 1px solid #FFFFFF">
                                                <font color="#663300" face="Arial"><span lang="ru">&#1055;&#1086;&#1080;&#1089;&#1082;</span></font></td>
                                                <td width="250" align="center" style="border-collapse: collapse; border: 1px solid #FFFFFF">
                                                <font color="#663300" face="Arial"><span lang="ru">&#1044;&#1086;&#1087;&#1086;&#1083;&#1085;&#1080;&#1090;&#1077;&#1083;&#1100;&#1085;&#1072;&#1103; &#1080;&#1085;&#1092;&#1086;&#1088;&#1084;&#1072;&#1094;&#1080;&#1103;</span></font></td>
                                                <td width="113" align="center" style="border-collapse: collapse; border: 1px solid #FFFFFF">
                                                <span lang="ru"><font face="Arial" color="#663300">&#1040;&#1074;&#1090;&#1086;&#1088;</font>
                                                </span></td>
                                                <td width="66" align="center" style="border-collapse: collapse; border: 1px solid #FFFFFF">
                                                <font color="#663300" face="Arial"><span lang="ru">&#1044;&#1072;&#1090;&#1072;</span></font></td>
                                        </tr>
                                </table>
                                <?php include("otklik_table.php"); ?>
                                <div align="center">&nbsp;<p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                                        <p style="margin-top: 0; margin-bottom: 0">
                                        <font face="Arial" size="2" color="#663300"><span lang="ru">
                                        &#1040;&#1074;&#1090;&#1086;&#1088; &#1086;тзыва:</span></font></p>
                                        <i><span lang="ru">
                                        <font face="Arial" size="2" color="#BF5224">
<?php
echo ($_SESSION['Name']." ".$_SESSION['Father']." ".$_SESSION['SurName']." (".$_SESSION['Cantry']);
if ( (substr_count($_SESSION['City']," ")) || (substr_count($_SESSION['City'],".")) ){
        echo ", ";
} else {
        echo ", г. ";
}
echo ($_SESSION['City']." )");
?>
                    </font></span></i><p style="margin-top: 0; margin-bottom: 0">&nbsp;</div>
                                <!--webbot BOT="GeneratedScript" PREVIEW=" " startspan --><script Language="JavaScript" Type="text/javascript"><!--
function FrontPage_Form1_Validator(theForm)
{

  if (theForm.kom.value == "")
  {
    alert("Введите значение в поле \"kom\".");
    theForm.kom.focus();
    return (false);
  }

  if (theForm.kom.value.length > 500)
  {
    alert("Введите не более 500 знаков в поле \"kom\".");
    theForm.kom.focus();
    return (false);
  }
  return (true);
}
//--></script><!--webbot BOT="GeneratedScript" endspan --><form action="./work_otklik.php" method="POST" onsubmit="return FrontPage_Form1_Validator(this)" language="JavaScript" name="FrontPage_Form1">
                                        <span lang="ru"><font color="#663300" face="Arial" size="2">Текст
                                                </font><font color="#663300" face="Arial" size="1">(0 - 
										500)</font><font color="#663300" face="Arial" size="2">:</font></span><p align="center" style="margin-top: 0; margin-bottom: 0">
                                        <!--webbot bot="Validation" B-Value-Required="TRUE" I-Maximum-Length="500" -->
                                        <textarea rows="6" name="kom" cols="44"><?php if ($_SESSION['Rk']){ echo $_SESSION['Rk']; unset($_SESSION['Rk']); }  ?></textarea></p>
                                        <p align="center">
                                        <input type="hidden" name="id" value='<?php echo $_GET["id"]; ?>'>
                                        <input type="hidden" name="order" value='<?php echo $Order; ?>'>
                                        <input type="hidden" name="p" value='<?php echo $_GET["p"]; ?>'>

                                        <input type="hidden" name="name" value='<?php echo $NoteArr['name']; ?>'>
                                        <input type="hidden" name="father" value='<?php echo $NoteArr['father']; ?>'>
                                        <input type="hidden" name="family" value='<?php echo $NoteArr['family']; ?>'>
                                        <input type="hidden" name="looking" value='<?php echo $NoteArr['looking']; ?>'>
                                        <input type="hidden" name="fam_relatives" value='<?php echo $NoteArr['fam_relatives']; ?>'>

                                        <input type="submit" value="Оставить отзыв" name="B1" onclick="this.disabled=1; this.form.submit()"></p>
                                </form>
                                <p>&nbsp;</div><p>

                        </p>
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




