<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

echo ($_SESSION['SurName']." ".$_SESSION['Name']." ".$_SESSION['Father'].",");
echo ('<br>');
$dat = date("d.m.y");
?>
<p style="margin-top: 0; margin-bottom: 0">
Дата подачи объявления: <?php echo $dat; ?></p>