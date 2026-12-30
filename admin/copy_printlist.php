<?php
  session_start();   // 제일 먼저 들어와야 함
  
  include "lib.php"; 
  $connect = dbconn(); 

    $regdate = date("Y-m-d H:i:s");
    $order_id = date("YmdHis");
    $addr = 11;

  $query = "select * from Go_order_list where no='$no' "; 
  $result = mysql_query($query, $connect); 
  $d = mysql_fetch_array($result);

    $q = "insert into Go_order_list(order_id,kind_code,paper_code,size_code,color_code,product_num,qty_code,design,price,upfile,upfile2,name,member_id,tel,hp,email,addr,memo,memo2,chu1000,regdate) 
          values('$order_id','{$d['kind_code']},'{$d['paper_code']},'{$d['size_code']},'{$d['color_code']},'{$d['product_num']},'{$d['qty_code']},'{$d['design']},'{$d['price']},'{$d['upfile']},'{$d['upfile2']},'$name','$member_id','$tel','$hp','$email','$addr','{$d['memo']},'$memo2','$chu1000','$regdate') ";
    $r = mysql_query($q, $connect);


  mysql_close($connect);
?> 

<script>
   location.href="print_orderlist.php?start=<?=$start?>" ;
   opener.location.reload(); // 부모창 새로고침
</script>

