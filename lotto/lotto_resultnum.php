<?php
   header("Content-Type: text/html; charset=utf-8");

   include "lib/func.php";
   $connect = dbconn();

  $num = explode(",", $num);
//  echo $num[0];
//  exit;

  // 같은 차수로또번호 불러오기
  $query = "select * from Go_lotto_num where cishu = '$cishu' "; 
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){

    $sum = 0;
    $sum1 = 0;
    $sum2 = 0;
    $sum3 = 0;
    $sum4 = 0;
    $sum5 = 0;
    $sum6 = 0;

    $dnum = explode(",", $data['lotto_num']);

    if($num[0] == $dnum[0] || $num[0] == $dnum[1] || $num[0] == $dnum[2] || $num[0] == $dnum[3] || $num[0] == $dnum[4] || $num[0] == $dnum[5]) { $sum1 = 1 ;}
    if($num[1] == $dnum[0] || $num[1] == $dnum[1] || $num[1] == $dnum[2] || $num[1] == $dnum[3] || $num[1] == $dnum[4] || $num[1] == $dnum[5]) { $sum2 = 1 ;}
    if($num[2] == $dnum[0] || $num[2] == $dnum[1] || $num[2] == $dnum[2] || $num[2] == $dnum[3] || $num[2] == $dnum[4] || $num[2] == $dnum[5]) { $sum3 = 1 ;}
    if($num[3] == $dnum[0] || $num[3] == $dnum[1] || $num[3] == $dnum[2] || $num[3] == $dnum[3] || $num[3] == $dnum[4] || $num[3] == $dnum[5]) { $sum4 = 1 ;}
    if($num[4] == $dnum[0] || $num[4] == $dnum[1] || $num[4] == $dnum[2] || $num[4] == $dnum[3] || $num[4] == $dnum[4] || $num[4] == $dnum[5]) { $sum5 = 1 ;}
    if($num[5] == $dnum[0] || $num[5] == $dnum[1] || $num[5] == $dnum[2] || $num[5] == $dnum[3] || $num[5] == $dnum[4] || $num[5] == $dnum[5]) { $sum6 = 1 ;}


    $sum = $sum1 + $sum2 + $sum3 + $sum4 + $sum5 + $sum6;
    if($sum == 0) { $deng = '-1'; }
    if($sum == 1) { $deng = '-1'; }
    if($sum == 2) { $deng = '-1'; }
    if($sum == 3) { $deng = '5'; }
    if($sum == 4) { $deng = '4'; }
    if($sum == 5) { $deng = '3'; }
    if($sum == 6) { $deng = '1'; }

  	$q3 = "update Go_lotto_num set
        			result='$deng'
			        where no='{$data['no']} ";
        mysql_query($q3, $connect);

 }
?>
  <script>
//    alert("정상적으로 접수되었습니다. 로또대박을 기원합니다~!!");
    location.replace("lotto_num_input.php");
//    location.replace("lotto_check_list.php?email=<?=$email?>&code=<?=$code?>");
  </script>
