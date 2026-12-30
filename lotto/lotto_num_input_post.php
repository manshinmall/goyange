<?php
   header("Content-Type: text/html; charset=utf-8");

   include "lib/func.php";
   $connect = dbconn();

  $regdate = date("Y-m-d H:i:s");
  $query = "insert into Go_lotto_num(email, hp3, cishu, lotto_num, chuchumil, dangchum, code, gongsi, regdate)
            values('$email','$hp3','$cishu','$lotto_num','$chuchumil','$dangchum','$code','$gongsi','$regdate') ";

	    mysql_query($query, $connect); 

?>
  <script>
    location.replace("lotto_num_input.php");
  </script>
