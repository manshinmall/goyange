<?php
  session_start(); 
  include "lib.php"; 

//  if($_SESSION['member_id'] != "bimchi") { 
//    echo "비정상적인 접근입니다." ; 
//    exit;
//    }

?>

<form name=dadan action=tree_write_post.php>
  <input type=hidden name=member_id value=''>
 <table border=1 width=500 align=center> 
  <tr>
    <td width=100><li>포인트
    <td><input type=text name='addpointt' value=>
        <input type=submit value='확인'>
 </table>
</form>