<?php
   header("Content-Type: text/html; charset=utf-8");

   include "lib/func.php";
   $connect = dbconn();

  // 4,5등일때만 새로 등록된 로또 자동등록되게 하기
  $query = "select * from Go_lotto_num where no = '$no' "; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);

  if($data['result'] != "4" && $data['result'] != "5") {
?>
  <script>
     alert("지급등수 에러!!");
     location.replace("javascript:history.go(-1)");
  </script>
<?php exit; }


 // lottoed에 당첨 no가 있을 경우 새로 등록된 로또 자동등록
  $q1 = "select * from Go_lotto where cishu = '$cishu' "; 
  $r1 = mysql_query($q1, $connect); 
  while($d1 = mysql_fetch_array($r1)){

  $num = explode("/", $d1['lottoed']);

  // lottoed에 당첨번호가 있을 때
  $cnt1 = substr_count($d1['lottoed'],"/");
  $cnt = $cnt1 + 1;
  for($i=0; $i<$cnt; $i++) {
  if($num[$i] == $no) {

  $regdate = date("Y-m-d H:i:s");
  $lottoed = "none";
  $cishu = $d1['cishu'] + 1 ;
  $dangchum = 1 ;
  $query = "insert into Go_lotto(code, guke, hp1, hp2, hp3, email, memo, cishu, lottoed, dangchum, regdate)
            values('{$d1['code']},'{$d1['guke']},'{$d1['hp1']},'{$d1['hp2']},'{$d1['hp3']},'{$d1['email']},'{$d1['memo']},'$cishu','$lottoed','$dangchum','$regdate') ";

   mysql_query($query, $connect); 


  }  else {

  }

  }
  }

?>
  <script>
//    alert("정상적으로 접수되었습니다. 로또대박을 기원합니다~!!");
    location.replace("lotto_num_input.php");
//    location.replace("lotto_check_list.php?email=<?=$email?>&code=<?=$code?>");
  </script>
