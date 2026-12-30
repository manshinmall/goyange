<?php
  session_start();   // 제일 먼저 들어와야 함
  
  include "lib.php"; 
  $connect = dbconn(); 

 $query = "select * from Go_member where no='$no' ";
 $result = mysql_query($query, $connect);
 $data = mysql_fetch_array($result);

 $point = $point1 +  $data['point'];
 $q = "update Go_member set point='$point' where no='$no' " ;
  mysql_query($q, $connect); 


// 포인트내역 db에 입력
 $regdate = date("Y-m-d h:i:s");
 $point_add = $point1;
 $point_af = $point;
 $point_bf = $point - $point1;
 $query = "insert into Go_point(member_id, name, point_bf, point_add, point_af, memo, regdate)
			 	values('{$data['member_id']}, '{$data['name']}, '$point_bf', '$point_add', '$point_af', '$memo', '$regdate') ";

  mysql_query($query, $connect); 

  mysql_close($connect);
?> 

<script>
   location.href="pointview.php?no=<?= $data['no']?> " ;
   opener.location.reload(); // 부모창 새로고침
</script>

