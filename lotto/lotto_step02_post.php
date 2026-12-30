<?php
   header("Content-Type: text/html; charset=utf-8");

   include "lib/func.php";
   $connect = dbconn();

  $q1 = "select * from Go_lotto where (code = '$code' and hp1 = '$hp1' and hp2 = '$hp2' and hp3 = '$hp3' and cata = '0') or (code = '$code' and email = '$email'  and cata = '0') "; 
  $r1 = mysql_query($q1, $connect); 
  $d1 = mysql_fetch_array($r1);

  if($d1['code']) {
?>
  <script>
     alert ("이미 응모하셨군요. 한 광고에 한번만 응모하실 수 있습니다.");
     location.replace("javascript:history.go(-1)");
  </script>
<?php
  exit; }

  if(!$no3 && !$no2) {
    $lottoed = "$no1";
   } else if(!$no3 && $no2){
    $lottoed = "$no1/$no2";
   } else {
    $lottoed = "$no1/$no2/$no3";
   }

  $regdate = date("Y-m-d H:i:s");
  $query = "insert into Go_lotto(code, guke, hp1, hp2, hp3, email, memo, cishu, lottoed, regdate)
            values('$code','$guke','$hp1','$hp2','$hp3','$email','$memo','$cishu','$lottoed','$regdate') ";

   mysql_query($query, $connect); 



?>
  <script>
    alert("정상적으로 접수되었습니다. 로또대박을 기원합니다~!!");
//    location.replace("lotto.php");
    location.replace("lotto_check_list.php?email=<?=$email?>&code=<?=$code?>");
  </script>
