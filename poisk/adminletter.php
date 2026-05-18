<?php session_start(); 
if(! $_SESSION['Num']){header( "Location: ./entrada.php" ); exit;}?>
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
<body bgcolor="#ECEBCA" background="images_menu/begerast281.jpg">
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
			<td width="758" colspan="2" background="images_menu/ornament.jpg" height="18"></td>
		</tr>
		<tr>
			<td width="170" bgcolor="#FFCB71" height="24">&nbsp;&nbsp;</td>
			<td width="588" bgcolor="#F7F7E8" height="24" style="text-indent: 13">
			<b><font face="Arial" style="font-size: 9pt" color="#800000">ПИСЬМО 
			АДМИНИСТРАЦИИ</font></b></td>
		</tr>
		<tr>
			<td width="170" bgcolor="#FFCB71" align="center" valign="top">
			&nbsp;</td>
			<td width="588" bgcolor="#F7F7E8">
			<div align="center">
			<p style="margin-top: 0; margin-bottom: 0">&nbsp;<i><b><font face="Arial" size="2" color="#FF0000"><?php 
if ( ($_GET["error"]) && ($_GET["error"] <> "good") ) {
	$Err=$_GET["error"];
	$file_arr = file("errors.txt");
	?><p style="margin-top: 0; margin-bottom: 0"><?php echo $file_arr[$Err-1]; ?></p><?php
}
?>
  			</font></b></i></p>
			<p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
				<p style="margin-top: 0; margin-bottom: 0">
<?php if( ($_GET["error"]) && ($_GET["error"] == "good") ){
	?><font face="Arial" color="#993366">Ваше письмо отправлено!</font><?php
}else{
?>
				<font face="Arial" color="#993366">Пишите нам свои предложения, 
				замечания по работе сайта,</font></p>
			<p style="margin-top: 0; margin-bottom: 0">
			<font face="Arial" color="#993366">мы рассмотрим все письма!</font></p>
			<p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>		
				<table border="0" style="border-collapse: collapse" width="421" height="20">
					<tr>
						<td>
				<p style="text-indent: 10px; margin: 10px" align="center">
				<font color="#808080"><i>Автор письма: <?php echo ($_SESSION['Name']." ".$_SESSION['Father']." ".$_SESSION['SurName']); ?></i></font></p></td>
					</tr>
				</table>
				</div>
				<p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>			
			<form method="POST" style="text-align: center" action="./VisMenu/m_worker.php">
	<p align="center" style="margin-top: 0; margin-bottom: 0">
	<font face="Arial" size="1" color="#808080">Новый текст :</font></p><font color="#800000" size="3" face="Arial">
<textarea rows="12" name="text" cols="49"><?php if ($_SESSION['re_text']){ echo $_SESSION['re_text']; unset($_SESSION['re_text']); } ?></textarea></font><p>
<input type="hidden" name="order" value="1">
				<font face="Arial" color="#800000" size="3">
				<input type="submit" value="Отправить" name="B1" style="font-family: Arial; font-size: 10pt; color: #400000" onclick="this.disabled=1; this.form.submit()"></font></p>
			</form>
<?php } ?>
			<p align="center">&nbsp;</p>
			<p>&nbsp;</p>
			<p>&nbsp;</p>
			<p>&nbsp;</p>
			<p>&nbsp;</p>
			<p>&nbsp;</td>
		</tr>
		<tr>
			<td width="756" colspan="2" background="images_menu/ornament.jpg" height="18"></td>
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




