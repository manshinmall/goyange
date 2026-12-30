<?php
   include "lib/func.php";
   $connect = dbconn();

   $q1 = "select * from Go_lotto_num where email = '$email' and hp3 = '$hp3'"; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);

   echo $d1[0];

   if(!$d1[0]) {
?>
   <script>
     alert("입력내용이 틀렸거나, 등록된 정보가 없습니다.");
     location.replace("javascript:history.go(-1)");
   </script>
<?php
  exit; } else {

?>
 <script>
    location.replace("lotto_admin_list.php?code=<?= $d1['code']?>&email=<?= $d1['email']?>");
 </script>

<?php } ?>