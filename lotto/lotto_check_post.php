<?php
   include "lib/func.php";
   $connect = dbconn();

   $q1 = "select * from Go_lotto where email = '$email' and hp3 = '$hp3' and cata = '0' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);

   echo $d1[0];

   if(!$d1[0]) {
?>
   <script>
     alert("입력내용이 틀렸거나, 입력하신 정보로 응모된 내역이 없습니다.");
     location.replace("javascript:history.go(-1)");
   </script>
<?php
  exit; } else {
?>
 <script>
    location.href="lotto_check_list.php?email=<?=$email?>&code=<?= $d1['code']?>";
 </script>
<?php } ?>