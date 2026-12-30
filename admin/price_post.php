<?php
  session_start();   // 제일 먼저 들어와야 함
  
  include "lib.php"; 
  $connect = dbconn(); 

 $query = "insert into Go_price(bunru, size, page, paper, paper2, yangdan, shuliang, coting, price, yuanjia, margin, designprice, memo)
			 	values('$bunru', '$size', '$page', '$paper', '$paper2', '$yangdan', '$shuliang', '$coting', '$price', '$yuanjia', '$margin', '$designprice', '$memo') ";

  mysql_query($query, $connect); 

  mysql_close($connect);
?> 

<script>
   location.href="price_phamplet.php?start=<?=$start?>" ;
   opener.location.reload(); // 부모창 새로고침
</script>

