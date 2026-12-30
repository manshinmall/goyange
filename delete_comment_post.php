<?php 
  session_start(); 

  include "lib/func.php";
  $connect = dbconn();


  $query = "select * from Go_china_comment where no='$no' " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);

  if($data['password'] != $password) Error('비밀번호가 틀립니다.');

  $query = "delete from Go_china_comment where no='$no' "; 
  $result = mysql_query($query, $connect); 

  $query = "update Go_china set comment=comment-1 where no='$parent' " ; 
  $result = mysql_query($query, $connect); 

  movepage("china_view.php?no=$parent");
?>
