<?php
   header("Content-Type: text/html; charset=utf-8");

   include "lib/func.php";
   $connect = dbconn();

  $regdate = date("Y-m-d H:i:s");
  $query = "insert into Go_lotto(cata, code, gongsi, email, ask1, daan1, answer11, answer12, answer13, answer14,
            ask2, daan2, answer21, answer22, answer23, answer24, ask3, daan3, hp1, hp2, hp3, regdate)
            values('$cata','$code','$gongsi','$email','$ask1','$daan1','$answer11','$answer12','$answer13','$answer14',
            '$ask2','$daan2','$answer21','$answer22','$answer23','$answer24','$ask3','$daan3','$hp1','$hp2','$hp3','$regdate') ";

	    mysql_query($query, $connect); 

?>
  <script>
    alert("정상적으로 등록되었습니다.");
    location.replace("lotto_input.php");
  </script>
