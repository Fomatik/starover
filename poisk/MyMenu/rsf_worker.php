<?php
if($control == true){

session_start();
if(! $_SESSION['Num']){header( "Location: ../entrada.php" ); exit;}

  // определение вида формы:
        if ($RezArr['type'] == "p"){ // => person
?><table align="center" border="1" width="531" height="295" bordercolorlight="#FFCB71" style="border-collapse: collapse; border: 1px solid #FFCB71" bordercolordark="#FFCB71">
                                <tr>
                                        <td>
                                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                                        <p style="margin-top: 0; margin-bottom: 0" align="center">
                                        </p>
                                        <p style="margin-top: 0; margin-bottom: 0" align="center">
                                        &nbsp;</p>
                                        <form method="POST" action="rev_search.php">
                                                <div align="center">
                                                <table width="409" height="20" style="font-family: Arial; color: #800000; font-size: 10pt">
                                                        <tr>
                                                                <td colspan="2" height="33">
                                                                <p align="left"><i>Кто разыскивается:</i></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="132">&nbsp;</td>
                                                                <td width="267" align="center">
                                                                <font face="Arial" size="1">1
                                                                - 27 символов :</font></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="132"><font color="#800000">Фамилия*:</font></td>
                                                                <td width="267" align="center">
                                                                <input type="text" name="Nf" size="40" value='<?php echo $RezArr["family"]; ?>' maxlength="27"></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="132"><font color="#800000">Имя*:</font></td>
                                                                <td width="267" align="center">
                                                                <input type="text" name="Ni" size="40" value='<?php echo $RezArr["name"]; ?>' maxlength="27"></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="132"><font color="#800000">Отчество:</font></td>
                                                                <td width="267" align="center">
                                                                <input type="text" name="No" size="40" value='<?php echo $RezArr["father"]; ?>' maxlength="27"></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="132"><font color="#800000">Год рождения:</font></td>
                                                                <td width="267" align="center">
                                                                <select name="year" class="formbut">
<option value=
<?php
if ($RezArr["year"] <> "0"){
      echo $RezArr["year"].">".$RezArr["year"];
}else{
      echo "0>0";
}
?>
<option value=1910>1910
<option value=1911>1911
<option value=1912>1912
<option value=1913>1913
<option value=1914>1914
<option value=1915>1915
<option value=1916>1916
<option value=1917>1917
<option value=1918>1918
<option value=1919>1919
<option value=1920>1920
<option value=1921>1921
<option value=1922>1922
<option value=1923>1923
<option value=1924>1924
<option value=1925>1925
<option value=1926>1926
<option value=1927>1927
<option value=1928>1928
<option value=1929>1929
<option value=1930>1930
<option value=1931>1931
<option value=1932>1932
<option value=1933>1933
<option value=1934>1934
<option value=1935>1935
<option value=1936>1936
<option value=1937>1937
<option value=1938>1938
<option value=1939>1939
<option value=1940>1940
<option value=1941>1941
<option value=1942>1942
<option value=1943>1943
<option value=1944>1944
<option value=1945>1945
<option value=1946>1946
<option value=1947>1947
<option value=1948>1948
<option value=1949>1949
<option value=1950>1950
<option value=1951>1951
<option value=1952>1952
<option value=1953>1953
<option value=1954>1954
<option value=1955>1955
<option value=1956>1956
<option value=1957>1957
<option value=1958>1958
<option value=1959>1959
<option value=1960>1960
<option value=1961>1961
<option value=1962>1962
<option value=1963>1963
<option value=1964>1964
<option value=1965>1965
<option value=1966>1966
<option value=1967>1967
<option value=1968>1968
<option value=1969>1969
<option value=1970>1970
<option value=1971>1971
<option value=1972>1972
<option value=1973>1973
<option value=1974>1974
<option value=1975>1975
<option value=1976>1976
<option value=1977>1977
<option value=1978>1978
<option value=1979>1979
<option value=1980>1980
<option value=1981>1981
<option value=1982>1982
<option value=1983>1983
<option value=1984>1984
<option value=1985>1985
<option value=1986>1986
<option value=1987>1987
<option value=1988>1988
<option value=1989>1989
<option value=1990>1990
<option value=1991>1991
<option value=1992>1992
<option value=1993>1993
<option value=1994>1994
<option value=1995>1995
<option value=1996>1996
<option value=1997>1997
<option value=1998>1998
<option value=1999>1999
<option value=2000>2000
<option value=2001>2001
<option value=2002>2002
<option value=2003>2003
<option value=2004>2004
<option value=2005>2005
<option value=2006>2006
<option value=2007>2007
<option value=2008>2008
<option value=2009>2009
<option value=2010>2010
</select></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="132">&nbsp;</td>
                                                                <td width="267" align="center">&nbsp;<input type="hidden" name="forma" value="person" >
</td>
                                                        </tr>
                                                        <tr>
                                                                <td width="132">&nbsp;</td>
                                                                <td width="267" align="center">
                                                                <font face="Arial" size="1">1 - 120<span lang="en-us"> символов :</span></font></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="132"><font color="#800000">Дополнительная
                                                                информация:</font></td>
                                                                <td width="267" align="center">
                                                                <textarea rows="3" name="D_info" cols="30"><?php echo $RezArr["more_info"]; ?></textarea></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="132">&nbsp;</td>
                                                                <td width="267" align="center"><span lang="ru">
                                                                </span></td>
                                                        </tr>
                                                        <tr>
                                                                <td height="50" width="132"><i>Разыскивает:</i></td>
                                                                <td height="50" width="267" style="color: #808080; font-style: italic">
<?php
echo ($_SESSION['SurName']." ".$_SESSION['Name']." ".$_SESSION['Father'].",");
echo ('<br>'); ?>
<p style="margin-top: 0; margin-bottom: 0">
Дата подачи объявления: <?php echo (substr($RezArr["date"],0,10)); ?></p>
                                                                </td>
                                                                </tr>
                                                </table>
                                                </div>
                                                <p class="plain" style="text-indent: 0mm; text-align: center; margin-left: 10px; margin-top: 0">
                                                &nbsp;</p>
                                                <p class="plain" style="text-indent: 0mm; text-align: center; margin-left: 10px; margin-top: 0">
                                                <input type="submit" value="Изменить" name="B1" onclick="this.disabled=1; this.form.submit()"></p>
                                                <input type="hidden" value='<?php echo $RezArr["id_note"]; ?>' name="id">
                                                <input type="hidden" value='<?php echo $RezArr["type"]; ?>' name="type">
                                        </form>
                                        </p>
                </td>
                                </tr>
                        </table>
<?php

        } elseif($RezArr['type'] == "r"){ // => relatives
?>
<table align="center" border="1" width="531" height="295" bordercolorlight="#FFCB71" style="border-collapse: collapse; border: 1px solid #FFCB71" bordercolordark="#FFCB71">
                                <tr>
                                        <td>
                                        <p style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                                        <p style="margin-top: 0; margin-bottom: 0" align="center">
                                        </p>
                                        <p style="margin-top: 0; margin-bottom: 0" align="center">
                                        &nbsp;</p>
                                        <form method="POST" action="rev_search.php">
                                                <div align="center">
                                                <table width="426" height="20" style="font-family: Arial; color: #800000; font-size: 10pt">
                                                        <tr>
                                                                <td colspan="3" height="12">
                                                                <p align="left"><i>Кто разыскивается:</i></td>
                                                        </tr>
                                                        <tr>
                                                                <td height="18" width="136">
                                                                </td>
                                                                <td height="18" width="120">
                                                                <font color="#AAAAAA">из списка:</font></td>
                                                                <td height="18" width="157">
                                                                <p align="left">
                                                                <font color="#AAAAAA"><span lang="ru">свой текст
                                                                <font size="1">(0 - 27)</font></span>:</font></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136"><font color="#800000">Ищу*</font>:</td>
                                                                <td width="120" align="left">
                                                                <select name="kto_1" class="formbut">
<option value=0>
<option value=родственников>родственников
<option value=друзей>друзей

</select></td>
                                                                <td width="157" align="left">
                                                                <font color="#AAAAAA">
                                                                <input name="kto_2" size="19" style="float: left" value='<?php echo $RezArr["looking"]; ?>' maxlength="27"></font></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136">&nbsp;</td>
                                                                <td width="280" align="left" colspan="2">
                                                                &nbsp;</td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136">&nbsp;</td>
                                                                <td width="280" align="left" colspan="2">
                                                                <font face="Arial" size="1"><span lang="ru">0</span>
                                                                - 27 символов :</font></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136"><font color="#800000">Если
                                                                известна фами-лия родственников, семьи:</font></td>
                                                                <td width="280" align="left" colspan="2">
                                                                <input type="text" name="rod_f" size="40" value='<?php echo $RezArr["fam_relatives"]; ?>' maxlength="27"></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136">&nbsp;</td>
                                                                <td width="280" align="left" colspan="2"><input type="hidden" name="forma" value="relatives" >
                                                                &nbsp;</td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136">&nbsp;</td>
                                                                <td width="280" align="left" colspan="2">&nbsp;</td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136">&nbsp;</td>
                                                                <td width="280" align="left" colspan="2">
                                                                <font face="Arial" size="1">1 - <span lang="ru">
                                                                120</span><span lang="en-us"> символов :</span></font></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136"><font color="#800000">Дополнительная
                                                                информация*:</font></td>
                                                                <td width="280" align="left" colspan="2">
                                                                <textarea rows="3" name="D_info" cols="30"><?php echo $RezArr["more_info"]; ?></textarea></td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136">&nbsp;</td>
                                                                <td width="280" align="left" colspan="2">
                                                                </td>
                                                        </tr>
                                                        <tr>
                                                                <td width="136" height="50"><i>Разыскивает:</i></td>
                                                                <td width="280" align="left" colspan="2" height="50" style="color: #808080; font-style: italic">
                                                                <?php
echo ($_SESSION['SurName']." ".$_SESSION['Name']." ".$_SESSION['Father'].",");
echo ('<br>'); ?>
<p style="margin-top: 0; margin-bottom: 0">
Дата подачи объявления: <?php echo (substr($RezArr["date"],0,10)); ?></p></td>
                                                        </tr>
                                                </table>
                                                </div>
                                                <p class="plain" style="text-indent: 0mm; text-align: center; margin-left: 10px; margin-top: 0">
                                                &nbsp;</p>
                                                <p class="plain" style="text-indent: 0mm; text-align: center; margin-left: 10px; margin-top: 0">
                                                <input type="submit" value="Изменить" name="B1" onclick="this.disabled=1; this.form.submit()"></p>
                                                <input type="hidden" value='<?php echo $RezArr["id_note"]; ?>' name="id">
                                                <input type="hidden" value='<?php echo $RezArr["type"]; ?>' name="type">
                                        </form>
                                        </p>
                </td>
                                </tr>
                        </table>
<?php
        }else{
                echo "Тип объявления не определен";
        }
}// $control==true
?>