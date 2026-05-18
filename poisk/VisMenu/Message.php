<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">


</head>

<body bgcolor="#F7F7E8">
<p align="center" style="margin-top: 0; margin-bottom: 0"><i><b><font face="Arial" size="2" color="#FF0000">
<?php
$Err=$_GET["error"];
if ($Err == "good") {
        echo "&#1057;&#1086;&#1086;&#1073;&#1097;&#1077;&#1085;&#1080;&#1077; &#1086;&#1090;&#1087;&#1088;&#1072;&#1074;&#1083;&#1077;&#1085;&#1086; !";
} elseif (($Err)&&($Err <> "good")) {
        $file_arr = file("errors.txt");
        echo $file_arr[$Err-1];
}
?>
</font></b></i></p>

                        <form method="POST" style="text-align: center; margin-top:0; margin-bottom:0" action="./VisMenu/m_worker.php">
        <div align="center">
                &nbsp;<table border="0" width="453" height="20">
                        <tr>
                                <td width="60">

<p align="left"><font color="#663300" face="Arial" size="2"><span lang="ru">&#1040;&#1074;&#1090;&#1086;&#1088; :</span></font></p>
                                </td>
                                <td width="240" style="font-family: Arial; font-size: 10pt; color: #800000; font-weight: bold"><?php echo ($_SESSION['Name']." ".$_SESSION['Father']." ".$_SESSION['SurName']); ?></td>
                                <td width="142" rowspan="3" valign="middle">
                                <input type="submit" name="B1" value="&#1054;&#1090;&#1087;&#1088;&#1072;&#1074;&#1080;&#1090;&#1100;" style="float: right; font-family:Arial; font-size:10pt; "  onclick="this.disabled=1; this.form.submit()"></td>
                        </tr>
                        <tr>
                                <td width="60"><font color="#663300" face="Arial" size="2"><span lang="ru">&#1050;&#1086;&#1084;&#1091; :</span></font></td>
                                <td width="240" style="font-family: Arial; font-size: 10pt; color: #800000; font-weight: bold"><?php echo ($INFO[3]." ".$INFO[5]." ".$INFO[4]); ?></td>
                        </tr>
                        <tr>
                                <td width="60"><font color="#663300" face="Arial" size="2"><span lang="ru">&#1044;&#1072;&#1090;&#1072; :</span></font></td>
                                <td width="240" style="font-family: Arial; font-size: 10pt; color: #800000; font-weight: bold"><?php $dat=date("d.m.y"); echo $dat; ?></td>
                        </tr>
                </table>
        </div>
        <p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;<input type="hidden" name="order" value='<?php echo $_GET["order"]; ?>'></p>
        <p align="center" style="margin-top: 0; margin-bottom: 0"><span lang="ru">
        <font size="1" face="Arial" color="#808080">&#1058;&#1077;&#1082;&#1089;&#1090; &#1089;&#1086;&#1086;&#1073;&#1097;&#1077;&#1085;&#1080;&#1103; :</font></span></p>
        <p align="center" style="margin-top: 0; margin-bottom: 0"><textarea rows="12" name="text" cols="53"><?php if ($_SESSION['re_text']){ echo $_SESSION['re_text']; unset($_SESSION['re_text']); } ?></textarea></p>
</form>

