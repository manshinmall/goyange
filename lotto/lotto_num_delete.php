<?php
   include "lib/func.php";
   $connect = dbconn();


// 삭제하기
  $query = "delete from Go_lotto_num where no='$no' "; 
  mysql_query($query, $connect); 

  mysql_close($connect);

?>

<script> 
  location.replace('lotto_num_input.php'); 
//	location.href='javascript:history.go(-1)'; 
</script>