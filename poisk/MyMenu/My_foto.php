<?php
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}
?>
<div align="center">
        <table border="0" style="border-collapse: collapse" width="594">
                <tr>
                        <td width="592" bgcolor="#F7F7E8" style="font-family: Arial; font-size: 10pt" align="center">

                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <p style="margin-top: 0; margin-bottom: 0">
                        <i><b><font face="Arial" size="2" color="#FF0000">
<?php
$Err=$_GET["error"];
if ($Err=="good") {
?><font color="#006600"><?php
echo ("Фотография загружена успешно !");
?></font><?php
} elseif ($Err=="delit") {
?><font color="#006600"><?php
echo ("Фотография удалена !");
?></font><?php
} else {

$file_arr = file("errors.txt");
echo $file_arr[$Err-1];

}
?>
                        </font></b></i></p>
                        <p><font color="#800000">Ваша фотография:</font></p>
                        <p align="center">
<font color="#800000">
<img border="2" src='<?php include("user_foto.php"); ?>' style="border: 1px double #FFCB71; "></font><p align="center" style="margin-left: 20px; margin-right: 20px">
<font color="#800000">Для того, чтобы загрузить фотографию или заменить существующую, выберите в
строке адрес изображения и нажмите &quot;Загрузить&quot;. Фотография, которая была до
этого, автоматически удалится. Требования, предъявляемые к изображению:</font><p align="center" style="margin-top: 0; margin-bottom: 0">
&nbsp;<p align="center" style="margin-top: 0; margin-bottom: 0">
<font color="#800000">формат: <span lang="en-us">jpeg, jpg, gif, png</span></font><p align="center" style="margin-top: 0; margin-bottom: 0">
<font color="#800000">размер: от 3 КБ до 5 МБ
                        </font>
                        <p align="center" style="margin-top: 0; margin-bottom: 0">
&nbsp;<p align="center" style="margin-top: 0; margin-bottom: 0">
&nbsp;<form enctype="multipart/form-data" action="MyMenu/loading_image.php" method="post">
<font color="#800000">
<input type="hidden" name="MAX_FILE_SIZE" value="5120000">
</font>
<div align="center">
        <table border="0" style="border-collapse: collapse" width="333">
                <tr>
                        <td>
<font color="#800000">
<input name="userfile" type="file" size="32">&nbsp;
                        </font>
                        </td>
                        <td width="83">
                        <p align="center">
<font color="#800000">
<input type="submit" value="Загрузить" onclick="this.disabled=1; this.form.submit()"></font></td>
                </tr>
        </table>
        <p align="center">&nbsp;</div>
</form>
                        <font color="#800000">Если Вы хотите удалить текущую фотографию с сервера, нажмите
                        &quot;Удалить&quot; :</font></p>
<form enctype="multipart/form-data" action="MyMenu/delit_foto.php" method="get">
<font color="#800000">
<input type="submit" value="У д а л и т ь" onclick="this.disabled=1; this.form.submit()">
</font>
</form>
</p>
                        <p>&nbsp;</td>
                </tr>
                </table>
</div>