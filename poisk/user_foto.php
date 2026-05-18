<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ./entrada.php" ); exit;}

$arr_p_types = array(".gif",".jpg",".png",".jpeg","n.gif","n.jpg","n.png","n.jpeg");
$dir = opendir ("./foto"); // открытие каталога
foreach($arr_p_types as $types) {
        $I_A="./foto/".$_SESSION['Num'].$types;
        if (file_exists($I_A)) {
                break;
        } else {
                $I_A="./images_menu/noimage4.gif";
        }
}
closedir ($dir);  // закрытие каталога

echo ($I_A);
?>