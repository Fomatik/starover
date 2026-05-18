<?php

$dat = date("m");
switch($dat)
{
    case 1:  $m = "janv"; break;
    case 2:  $m = "fev";  break;
    case 3:  $m = "mart"; break;
    case 4:  $m = "apr";  break;
    case 5:  $m = "maj";  break;
    case 6:  $m = "ijun"; break;
    case 7:  $m = "ijul"; break;
    case 8:  $m = "aug";  break;
    case 9:  $m = "sent"; break;
    case 10:  $m = "okt";  break;
    case 11:  $m = "noj";  break;
    case 12:  $m = "dek";  break;
    default: $m = "janv";
}

echo ("kalendar/".$m.".html");

?>