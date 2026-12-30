<?php
   header("Content-Type: text/html; charset=utf-8");

   include "lib/func.php";
   $connect = dbconn();

   $q1 = "select * from Go_lotto where code = '$code' and dangchum = '0' and cata = '1' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);

  if($d1[0]) {
?>
  <script>
     location.replace("lotto_step01.php?code=<?=$code?>");
  </script>

<?php } else { ?>

  <script>
     alert ("입력하신 쿠폰코드가 틀렸거나 유효하지 않습니다.");
     location.replace("javascript:history.go(-1)");
  </script>

<?php } ?>
