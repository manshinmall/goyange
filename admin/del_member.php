<?php 
   session_start(); 

  include "lib.php";
  $connect = dbconn(); 

// data 불러오기
  $query = "select * from Go_member where no='$no' limit 1 " ;
  $r = mysql_query($query, $connect); 
  $d = mysql_fetch_array($r);

// 삭제될 데이타 백업
 // $regdate = time();
 // $pw1 = md5($pw1);
//  $regdate = date("Y-m-d h:i:s");
//  $query = "insert into Go_member_del (bank, bank_no, bank_owner, jumin1, jumin2, addr, addr2, zip1, zip2, tel, hp, member_id, pw1, pw2, name, email, regdate, level, memo, father)
//           values('{$d['bank']}, '{$d['bank_no']}, '{$d['bank_owner']}, '{$d['jumin1']}, '{$d['jumin2']}, '{$d['addr']},'{$d['addr2']},'{$d['zip1']},'{$d['zip2']},'{$d['tel']},'{$d['hp']},'{$d['member_id']},'{$d['pw1']},'{$d['pw2']},'{$d['name']},'{$d['email']},'$regdate','{$d['level']},'{$d['memo']},'{$d['father']}) ";
//  $result = mysql_query($query) or die(mysql_error());

  
// 삭제하기
  $query = "delete from Go_member where no='$no' "; 
  mysql_query($query, $connect);

  mysql_close($connect);
?>

<script> 
//  location.href='memberlist.php'; 
		location.href='javascript:history.go(-1)'; 
    opener.document.location.reload();
</script>