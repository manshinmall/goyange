<?php
//  session_start();
  include "lib.php"; 
  $connect = dbconn(); 

 if($mimi != 'ut7478') {
?>
   who are you!!

<?php   } else { 


   $regdate = date("Y-m-d H:i:s");
   $query = "select * from Go_member where member_id = '$idd' "; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);


/**************** 주문자 자신에게 입력 부분 삭제
  $before = $data['dapoint'] ;
  $dapoint = $before + $addpointt ;
  $query = "update Go_member set
            before='$before',
            addpoint='$addpointt',
            dapoint='$dapoint'
            where member_id='$idd' ";
	mysql_query($query, $connect); 
***********************************************/

   echo "자신 {$data['member_id']}" ;
   echo "<br>";

      if($data['chu1000']) { $kim = 0 ; }
   echo "1단계(추천인) {$data['chu1000']}" ;
   echo "<br>";

   // 1단계 상위
 if($data['chu1000']) {
   $q1 = "select * from Go_member where member_id = '{$data['chu1000']}' ";
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
      if($d1['member_id'] = $data['chu1000']) { $kim = 1 ; }
   echo "2단계상위 {$d1['chu1000']}" ;
   echo "<br>";
  }

   // 2단계 상위
 if($d1['chu1000']) {
   $q2 = "select * from Go_member where member_id = '{$d1['chu1000']}' ";
   $r2 = mysql_query($q2, $connect); 
   $d2 = mysql_fetch_array($r2);
      if($d2['member_id'] = $d1['chu1000']) { $kim = 2 ; }
   echo "3단계상위 {$d2['chu1000']}" ;
   echo "<br>";
  }

   // 3단계 상위
 if($d2['chu1000']) {
   $q3 = "select * from Go_member where member_id = '{$d2['chu1000']}' ";
   $r3 = mysql_query($q3, $connect); 
   $d3 = mysql_fetch_array($r3);
      if($d3['member_id'] = $d2['chu1000']) { $kim = 3 ; }
   echo "4단계상위 {$d3['chu1000']}" ;
   echo "<br>";
  }

   // 4단계 상위
 if($d3['chu1000']) {
   $q4 = "select * from Go_member where member_id = '{$d3['chu1000']}' ";
   $r4 = mysql_query($q4, $connect); 
   $d4 = mysql_fetch_array($r4);
      if($d4['member_id'] = $d3['chu1000']) { $kim = 4 ; }
   echo "5단계상위 {$d4['chu1000']}" ;
   echo "<br>";
  }


   // 5단계 상위
 if($d4['chu1000']) {
   $q5 = "select * from Go_member where member_id = '{$d4['chu1000']}' ";
   $r5 = mysql_query($q5, $connect); 
   $d5 = mysql_fetch_array($r5);
      if($d5['member_id'] = $d4['chu1000']) { $kim = 5 ; }
   echo "5단계상위 {$d5['chu1000']}" ;
   echo "<br>";
  }
//   exit;

// 단계별 수수료지급률
   if($kim == 0) { 
      $rate = 0 ;
     } else if ($kim == 1) {
      $rate1 = 1 ;
     } else if ($kim == 2) {
      $rate1 = 0.7 ;
      $rate2 = 0.3 ;
     } else if ($kim == 3) {
      $rate1 = 0.6 ;
      $rate2 = 0.3 ;
      $rate3 = 0.1 ;
     } else if ($kim == 4) {
      $rate1 = 0.55 ;
      $rate2 = 0.2 ;
      $rate3 = 0.15 ;
      $rate4 = 0.1 ;
     } else if ($kim == 5) {
      $rate1 = 0.5 ;
      $rate2 = 0.2 ;
      $rate3 = 0.15 ;
      $rate4 = 0.1 ;
      $rate5 = 0.05 ;
     } else {
      $rate = 0 ;
     } 


echo "단계수 $kim";
echo "<br>";
echo "rate1 $rate1" ;
echo "<br>";
echo "rate2 $rate2" ;
echo "<br>";
echo "rate3 $rate3" ;
echo "<br>";
echo "rate4 $rate4" ;
echo "<br>";
echo "rate5 $rate5" ;
echo "<br>";
echo "$addpointt 원" ;

echo "<br>";
echo "<br>";

// 주문자 자신은 0%로 계산 (포인트 별도지급)
// k수는 자신을 뺀수를 나타냄
// $kim=5 이면 아래순으로 5 : 2 : 1.5 : 1 : 0.5  ==> 
// $kim=4 이면 아래순으로 5.5 : 2 : 1.5 : 1
// $kim=3 이면 아래순으로 6 : 3 : 1
// $kim=2 이면 아래순으로 7 : 3
// $kim=1 이면 아래순으로 100%

$r1 = $addpointt * $rate1 ;
$r2 = $addpointt * $rate2 ;
$r3 = $addpointt * $rate3 ;
$r4 = $addpointt * $rate4 ;
$r5 = $addpointt * $rate5 ;

echo "자신 {$data['member_id']}";  // 333-1-3
echo "<br>";
echo "1단계 {$data['chu1000']} $r1 원";  // 333-1-2 
echo "<br>";
echo "2단계 {$d1['chu1000']} $r2 원";  // 333-1-1 
echo "<br>";
echo "3단계 {$d2['chu1000']} $r3 원";  // 333-1
echo "<br>";
echo "4단계 {$d3['chu1000']} $r4 원";  // 333 
echo "<br>";
echo "5단계 {$d4['chu1000']} $r5 원";  // bimchi 
//exit;




// $kim=5 일때
 if($kim == 5) {

   // rate1 입력
  $point_add = $addpointt * $rate1 ;
  $point_bf = $d1['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d1['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$data['chu1000']},'{$data['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());


   // rate2 입력
  $point_add = $addpointt * $rate2 ;
  $point_bf = $d2['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d2['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$d1['chu1000']},'{$d1['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());



   // rate3 입력
  $point_add = $addpointt * $rate3 ;
  $point_bf = $d3['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d3['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$d2['chu1000']},'{$d2['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());



   // rate4 입력
  $point_add = $addpointt * $rate4 ;
  $point_bf = $d4['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d4['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$d3['chu1000']},'{$d3['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());



   // rate5 입력
  $point_add = $addpointt * $rate5 ;
  $point_bf = $d5['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d5['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$d4['chu1000']},'{$d4['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());
  
 } // $kim=5일때




// $kim=4 일때
 if($kim == 4) {

   // rate1 입력
  $point_add = $addpointt * $rate1 ;
  $point_bf = $d1['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d1['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$data['chu1000']},'{$data['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());


   // rate2 입력
  $point_add = $addpointt * $rate2 ;
  $point_bf = $d2['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d2['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$d1['chu1000']},'{$d1['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());


   // rate3 입력
  $point_add = $addpointt * $rate3 ;
  $point_bf = $d3['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d3['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$d2['chu1000']},'{$d2['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());



   // rate4 입력
  $point_add = $addpointt * $rate4 ;
  $point_bf = $d4['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d4['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$d3['chu1000']},'{$d3['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());

 } // $kim=4일때




// $kim=3 일때
 if($kim == 3) {

   // rate1 입력
  $point_add = $addpointt * $rate1 ;
  $point_bf = $d1['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d1['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$data['chu1000']},'{$data['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());


   // rate2 입력
  $point_add = $addpointt * $rate2 ;
  $point_bf = $d2['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d2['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$d1['chu1000']},'{$d1['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());


   // rate3 입력
  $point_add = $addpointt * $rate3 ;
  $point_bf = $d3['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d3['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$d2['chu1000']},'{$d2['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());

 } // $kim=3 일때




// $kim=2 일때
 if($kim == 2) {

   // rate1 입력
  $point_add = $addpointt * $rate1 ;
  $point_bf = $d1['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d1['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$data['chu1000']},'{$data['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());



   // rate2 입력
  $point_add = $addpointt * $rate2 ;
  $point_bf = $d2['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d2['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$d1['chu1000']},'{$d1['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());

 } // $kim=2 일때
 
 
 

// $kim=1 일때
 if($kim == 1) {

   // rate1 입력
  $point_add = $addpointt * $rate1 ;
  $point_bf = $d1['point'] ;
  $point_af = $point_bf + $point_add ;
  $query = "update Go_member set
            point='$point_af'
            where member_id='{$d1['member_id']} ";
	mysql_query($query, $connect); 

  $query = "insert into Go_point(member_id,name,point_bf,point_add,point_af,memo,regdate) 
            values('{$data['chu1000']},'{$data['name']},'$point_bf','$point_add','$point_af','추천인($idd) 주문포인트','$regdate') ";
  $result = mysql_query($query) or die(mysql_error());

 } // $kim=1 일때 


  mysql_close($connect);
?>

<script>
 //   location.href='pointview.php?no=<?=$no?>' ;
</script>
<?php } ?>