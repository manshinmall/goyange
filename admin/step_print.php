<?php 
  include "lib.php"; 
  $connect = dbconn(); 

  $query = "update Go_order_list set chuli=chuli+$step where no='$no' "; 
  mysql_query($query, $connect); 
?> 
<script> 
//   location.href='orderlist.php'; 
		location.href='javascript:history.go(-1)'; 
</script> 