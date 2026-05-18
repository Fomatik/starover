<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

$arr_p_types = array(".gif",".jpg",".png",".jpeg","n.gif","n.jpg","n.png","n.jpeg");
$control=0;

        $dir = opendir ("../foto"); // открытие каталога
        foreach($arr_p_types as $types) {
                $I_A="../foto/".$_SESSION['Num'].$types;
                if (file_exists($I_A)) {
                   unlink($I_A);   // удаление
                   $control=1;
                }
        }
        closedir ($dir);  // закрытие каталога

if ($control == 0) {
        header( "Location: ../estado.php?my_menu=my_foto&error=32" );
} else {
        header( "Location: ../estado.php?my_menu=my_foto&error=delit" );
}
?>