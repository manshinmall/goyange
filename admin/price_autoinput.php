<?php
  session_start();   // 제일 먼저 들어와야 함
  
  include "lib.php"; 
  $connect = dbconn(); 


  $query = "select * from Go_price where size='A4'";
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){

  $paper1 = substr_replace ($data['paper'], '스노우', 3, 10);
  $paper2 = substr_replace ($data['paper2'], '스노우', 3, 10);  

 $query = "insert into Go_price(bunru, size, page, paper, paper2, yangdan, shuliang, coting, price, yuanjia, margin, designprice, memo)
			 	values('{$data['bunru']}, '{$data['size']}, '{$data['page']}, '$paper1', '$paper2', '{$data['yangdan']}, '{$data['shuliang']}, '{$data['coting']}, '', '{$data['yuanjia']}, '{$data['margin']}, '660000', '') ";

  mysql_query($query, $connect); 
  }

  mysql_close($connect);
?> 

<script>
   location.href="price_phamplet.php" ;
   opener.location.reload(); // 부모창 새로고침
</script>

