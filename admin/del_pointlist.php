<?php 
   session_start(); 

  include "lib.php";
  $connect = dbconn(); 


// 삭제될 데이타 백업
//  $regdate = date("Y-m-d h:i:s");
//  $query = "insert into Go_order_del (no,money,money_1st,date,name,member_id,level,hp1,hp2,hp3,tongxin,yogum,email,zip1,zip2,addr,addr2,bank,bank_no,bank_owner,memo,regdate,sudang,sudang_father,sudang_1st,sudang_father_1st,jumin1,jumin2) 
//          values('{$d['no']},'{$d['money']},'{$d['money_1st']},'{$d['date']},'{$d['name']},'{$d['member_id']},'{$d['level']},'{$d['hp1']},'{$d['hp2']},'{$d['hp3']},'{$d['tongxin']},'{$d['yogum']},'{$d['email']},'{$d['zip1']},'{$d['zip2']},'{$d['addr']},'{$d['addr2']},'{$d['bank']},'{$d['bank_no']},'{$d['bank_owner']},'{$d['memo']},'{$d['regdate']},'{$d['sudang']},'{$d['sudang_father']},'{$d['sudang_1st']},'{$d['sudang_father_1st']},'{$d['jumin1']},'{$d['jumin2']}) ";
//  $result = mysql_query($query) or die(mysql_error());


// Go_member data 불러오기
  $query = "select * from Go_member where member_id='$member' limit 1 " ;
  $r = mysql_query($query, $connect); 
  $d = mysql_fetch_array($r);

// Go_member 기존 포인트에서 포인트 삭제
  $gijonpoint = $d['point'];
  $ppoint = $gijonpoint - $point_add ;
  $qqq = "update Go_member set point = '$ppoint' where member_id='$member' " ;
   mysql_query($qqq, $connect); 

// 삭제하기
  $query = "delete from Go_point where no='$no' "; 
  mysql_query($query, $connect); 


    mysql_close($connect);
?>

<script> 
   location.href='javascript:history.go(-1)'; 
</script>