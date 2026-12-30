<?php 
   session_start(); 

  include "lib.php";
  $connect = dbconn(); 


// 삭제하기
  $query = "delete from Go_lotto where no='$no' "; 
  mysql_query($query, $connect); 


    mysql_close($connect);
?>

<script> 
   location.href='javascript:history.go(-1)'; 
</script>