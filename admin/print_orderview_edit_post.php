<?php
  session_start();   // 제일 먼저 들어와야 함

  include "lib.php"; 
  $connect = dbconn(); 

  //  include "../../../auth.inc"; 
  // echo $PHP_AUTH_USER ;

//  echo $order_id;

 // exit;

 // $regdate = date("Y-m-d h:i:s");
 $query = "update Go_order_list set
           kind_code='$kind_code',
           paper_code='$paper_code',
           size_code='$size_code',
           color_code='$color_code',
           name='$name',
           member_id='$member_id',
           chu1000='$chu1000',
           email='$email',
           tel='$tel',
           hp='$hp',
           addr='$addr',
           price='$price',
           qty_code='$qty_code',
           memo='$memo',
           memo2='$memo2'
           where no='$no' ";
  mysql_query($query, $connect); 
?>


<script>
 // alert("정보수정이 정상적으로 처리되었습니다.");
 // location.href="memberview.php?no=$no" ;
 // location.href='javascript:history.go(-1)';
   location.href='print_orderview.php?no=<?=$no?>'; 
</script>

<?php
mysql_close($connect);
?>



