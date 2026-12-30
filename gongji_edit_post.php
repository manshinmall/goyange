<?php
  session_start();   // 제일 먼저 들어와야 함

  header("Content-Type: text/html; charset=euc-kr");

   include "lib/func.php";
   $connect = dbconn();

//  $regdate = time(); 
//  $regdate = date("Y-m-d h:i:s");


  $query = "update Go_gongji set
            cata='$cata',
            subject='$subject',
            memo='$memo'
            where no='$no' ";

	mysql_query($query, $connect); 
?>


<?php
    mysql_close($connect);
?>

<script>
//   alert(" 변경사항이 수정되었습니다. ");
    location.href='gongji_list.php' ;
 //    location.href='history.go(-1)';
</script>

