<?php
   include "lib/func.php";
   $connect = dbconn();

  $query = "select * from Go_gift where no=$no " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
?>

<title>제품이미지보기</title>

<table border=0 bordercolor=lightgrey cellpadding=5 cellspacing=5 align="center" width="90%">
 <tr>
   <td align=center><img src="upfile_gift/<?= $data['upfile']?>">
</table>
