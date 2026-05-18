<?php
session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

$max_size=5072000;
$min_size=3072;
$max_H=310;
$max_W=282;
$valid_types = array("gif","jpg","png","jpeg");

$error=0;
// обработка файла на ошибки:
if (is_uploaded_file($_FILES['userfile']['tmp_name'])) {  // проверка, загрузился ли файл
        $filename = $_FILES['userfile']['tmp_name'];    // копируем адрес временного файла
        // определяем расширение файла в $exp
        $exp = substr($_FILES['userfile']['name'],1 + strrpos($_FILES['userfile']['name'],"."));
        $exp = strtolower($exp);  //  весь регистр - нижний
        if (filesize($filename) > $max_size) {
                 $error=26;   // размер файла больше 5 МБ
        } elseif (filesize($filename) < $min_size) {
                 $error=27;  // размер файла меньше 3 КБ
        } elseif (!in_array($exp, $valid_types)) {
                 $error=28; // формат изображения не поддерживается
        } else {
                $P_S = GetImageSize($filename); // чтение W и H изображения
                $prop=$P_S[1]/$P_S[0];
                if (($prop > 2.48) || ($prop < 0.4651)) {
                       $error=29; // ошибка пропорции
                }
        }
} else {
        $error=31; // пустой файл
}

if ($error <> 0) {
        header( "Location: ../estado.php?my_menu=my_foto&error=$error" );
} else {
        // проверка, есть ли еще граф. файлы на этого пользователя, если есть - удаляем
        $arr_p_types = array(".gif",".jpg",".png",".jpeg","n.gif","n.jpg","n.png","n.jpeg");
        $_suf="n.";
        $dir = opendir ("../foto"); // открытие каталога
        foreach($arr_p_types as $types) {
                $I_A="../foto/".$_SESSION['Num'].$types;
                if (file_exists($I_A)) {
                    if (substr($types,0,1)=="n") {// если первый символ $types="n", то новый файл будет без "n"
                                  $_suf=".";
                           }
                    unlink($I_A);   // удаление
                }
        }
        closedir ($dir);  // закрытие каталога

       $I_A="../foto/".$_SESSION['Num'].$_suf.$exp;
           // вычисляем пропорции:

           $w2=$P_S[0]; $h2=$P_S[1];
           if ($prop > $max_H/$max_W) { // если вертикальное
              if ($P_S[1] > $max_H) {   // если нужно уменьшать
                 $w2=$max_H/$prop; $h2=$max_H;
              }
           } else {                     // если горизонтальное
              if ($P_S[0] > $max_W) {   // если нужно уменьшать
                 $w2=$max_W; $h2=$max_W * $prop;
              }
           }

        if ($exp == "gif") {
           header('Content-type: image/gif');   // включаем обработчик GIF
           $img = imagecreatefromGIF($filename); // создаем изобр из файла
        }
        if ($exp == "png") {
           header('Content-type: image/png');
           $img = imagecreatefromPNG($filename);
        }
        if ($exp == "jpg" || $exp == "jpeg") {
           header('Content-type: image/jpeg');
           $img = imagecreatefromJPEG($filename);
        }

        $new_image = imagecreatetruecolor($w2,$h2); // созд пустого изображения
        $color = imagecolorallocate($new_image, 247,247,232); // определение цвета фона
        imagefilledrectangle($new_image, 0,0, $w2,$h2, $color); // квадрат из цвета фона
        imagecopyresampled($new_image,$img, 0,0, 0,0, $w2,$h2, $P_S[0],$P_S[1]);//уменьшение

        if ($exp == "gif") imageGIF($new_image,$I_A);
        if ($exp == "png") imagePNG($new_image,$I_A);
        if ($exp == "jpg" || $exp == "jpeg") imageJPEG($new_image,$I_A);

        imagedestroy($new_image);
        imagedestroy($img);

        header( "Location: ../estado.php?my_menu=my_foto&error=good" );
} // else ($error <> 0)
?>