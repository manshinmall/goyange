<?php 
   include "lib/func.php";
   $connect = dbconn();

  $query = "update Go_lotto_num set result=result+$step where no='$no' "; 
  mysql_query($query, $connect); 
?> 
<script> 
   location.replace('lotto_num_input.php'); 
//		location.replace('javascript:history.go(-1)'); 
</script> 