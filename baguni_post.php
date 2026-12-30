<?php 
   session_start();
   $session_id = session_id(); 

   include "lib/func.php";
   $connect = dbconn();
?>

<html>
<head>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
</head>


<body>

<?php 
//  move_uploaded_file($upfile,"./upfile/".$upfile_name);

//  $upfile = $upfile_name;

  $query = "select * from Go_order_temp where session_id='$session_id' "; 
  $result = mysql_query($query, $connect); 
  while($d = mysql_fetch_array($result)){

    $regdate = date("Y-m-d H:i:s");
    $order_id = date("YmdHis");
    $sum = $hap;

  if (!$member_id) {$member_id = '비회원';}
  $addr = "$addr $addr2";

    $q = "insert into Go_order_list(order_id,kind_code,paper_code,size_code,color_code,product_num,qty_code,design,price,upfile,upfile2,name,member_id,tel,hp,email,addr,memo,memo2,chu1000,regdate) 
          values('$order_id','{$d['kind_code']},'{$d['paper_code']},'{$d['size_code']},'{$d['color_code']},'{$d['product_num']},'{$d['qty_code']},'{$d['design']},'{$d['price']},'{$d['upfile']},'{$d['upfile2']},'$name','$member_id','$tel','$hp','$email','$addr','{$d['memo']},'$memo2','$chu1000','$regdate') ";
    $r = mysql_query($q, $connect);


$_to = "smoney@paran.com,printmong@hanmail.net";
$title = " $member_id Order Received ";

$message = "{$d['kind_code']} \r\n";
$message .= "{$d['paper_code']} \r\n";
$message .= "{$d['size_code']} \r\n";
$message .= "{$d['color_code']} \r\n";
$message .= "{$d['qty_code']} \r\n";
$message .= "{$d['price']} \r\n";
$message .= "{$d['memo']} \r\n";
$message .= "$name \r\n";
$message .= "$memo2 \r\n";
$message .= "{$d['upfile']} \r\n";
$message .= "$member_id \r\n";
$message .= "$hp \r\n";
$message .= "$regdate \r\n";

$from = "$email";
$mailheader = "From:$member_id <$from>\r\n";
$mailheader .= "Content-type: text/html;charset=utf-8";
mail($_to,$title,$message,$mailheader);


 } // while


   // temp 삭제
   $query = "delete from Go_order_temp where session_id='$session_id' ";
   $result = mysql_query($query, $connect);

    mysql_close($connect); 	
?> 

<script> 
    alert ("주문이 접수되었습니다. 감사합니다.");
    location.replace("baguni_orderok.php?order_id=<?=$order_id?>"); 
</script> 

</body>
</html>

