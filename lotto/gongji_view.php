<?php
   header("Content-Type: text/html; charset=utf-8");

   include "lib/func.php";
   $connect = dbconn();
?>

 <link rel='stylesheet' type='text/css' href='css.css'>

<?php
   $q1 = "select * from Go_gongji where no = '$no' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
?>

<table border=1 width=450 height=40 bordercolor=lightgrey cellpadding=3 cellspacing=3 align=center bgcolor=#f9f9f9>
  <tr>
    <td align=center><b>공지글 내용보기</b></td>
  </tr>
</table>
<table border=0 width=450 bordercolor=lightgrey cellpadding=3 cellspacing=3 align=center>
  <tr><td height=10></td></tr>
  <tr>
    <td height=25>
       <?php $d['memo'] = str_replace(" ", "&nbsp;", $d1['memo']); ?>
       <?=nl2br($d['memo'])?>
    </td>
  </tr>
</table>
  
<?php
   mysql_close($connect);  
?>