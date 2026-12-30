<?php
   header("Content-Type: text/html; charset=utf-8");

   include "lib/func.php";
   $connect = dbconn();

	$query = "update Go_lotto set
			      lottoed='$kim'   
			 where lottoed='none' ";

        mysql_query($query, $connect); 

?>
  <script>
//    alert("정상적으로 접수되었습니다. 로또대박을 기원합니다~!!");
      location.replace("lotto_num_input.php");
//    location.replace("lotto_check_list.php?email=<?=$email?>&code=<?=$code?>");
  </script>
