<?php
session_start();
?><html>
<head>
  <title></title>
</head>

<body>
<p align="center"><a href="A_read.php">”правление пользовател€ми</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="A_notes_form.php">”правление объ€влени€ми</a></p>
<?php

// обработчик ошибок:
     $Err=$_GET["error"];
     if ($Err == "del") {
             echo '<div align="center"><i><b><font face="Arial" size="2" color="#FF0000">'.'ќбъ€вление удалено !'.'</font></b></i></div><p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>';
     }elseif ($Err == "del_ot") {
             echo '<div align="center"><i><b><font face="Arial" size="2" color="#FF0000">'.'ќтзыв удален !'.'</font></b></i></div><p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>';
     }elseif ($Err == "rev"){
             echo '<div align="center"><i><b><font face="Arial" size="2" color="#FF0000">'.'»зменени€ успешно внесены !'.'</font></b></i></div><p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>';
     }elseif ( ($Err) && ($Err <> "del") && ($Err <> "del_ot") && ($Err <> "rev") ) {
             $file_arr = file("errors.txt");
             echo $file_arr[$Err-1];
     }

     echo '<br />';
     include('A_notes.php');
?>

