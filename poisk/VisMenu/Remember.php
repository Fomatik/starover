<div align="center"><i><b><font face="Arial" size="2" color="#FF0000"><?php
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

$Err=$_GET["error"];  // обработчик ошибок
if ($Err == "good") {
        echo "Адрес добавлен в адресную книгу !";
} elseif (($Err)&&($Err <> "good")) {
        $file_arr = file("errors.txt");
        echo $file_arr[$Err-1];
}
?>
</font></b></i></div>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>