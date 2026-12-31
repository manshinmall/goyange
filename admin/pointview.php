<?php
if (is_dir('/home/bimchi/www/tmp') && is_writable('/home/bimchi/www/tmp')) @session_save_path('/home/bimchi/www/tmp');
session_cache_limiter('nocache, must_revalidate');
session_cache_expire('180');

  session_start();   // 제일 먼저 들어와야 함
   
  include "lib.php"; 
  $connect = dbconn(); 
?>

<link rel='stylesheet' href='../css.css' type='text/css'>

<?php
  $query = "select * from Go_member where no='$no'  " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
?>

<script>
  function kkk() {
    if (document.ppp.point1.value == "") {
       alert ("포인트를 입력해 주세요.");
       document.ppp.point1.focus();
       return false;
    }
    if (document.ppp.memo.value == "") {
       alert ("이유를 입력해 주세요.");
       document.ppp.memo.focus();
       return false;
    }
  }
</script>

<font size=2>※ 포인트 충전하기</font>
  <TABLE align="center" cellSpacing=1 cellPadding=5 width="95%" border="1" bordercolor="gray">
     <tr>
	<td width="100"><b>아이디</b>        <td><?= $data['member_id']?>
     <tr>
	<td width=""><b>상호명</b>		<td><?= $data['name']?>
     <tr>
	<td width=""><b>포인트</b>		<td> <?=number_format((float)$data['point'])?>
  </TABLE>

<strong>
   	 <form name=ppp action="pointview_post.php?no='<?= $data['no']?>'">
  <TABLE align="center" cellSpacing=1 cellPadding=5 width="95%" border="1" bordercolor="gray">
    <tr><td>
		<input type="hidden" name="no" value="<?= $data['no']?>">
	   	 ▶ 포인트충전 : <input type="text" name="point1" size="10">원 &nbsp;&nbsp;&nbsp;&nbsp;
			이유 : <input type="text" name="memo" size="30">
		   	 <input type="submit" value="확인" onclick="return kkk();">
   </td></tr>
  </TABLE>
	 </form>
</strong>  

<br>

<form name=dadan action=tree_write_post.php>
  <input type=hidden name=idd value='<?=$data['member_id']?>'>
  <input type=hidden name=no value='<?=$data['no']?>'>
  <TABLE align="center" cellSpacing=1 cellPadding=5 width="95%" border="1" bordercolor="gray">
  <tr>
    <td width=100><li>추천포인트지급
    <td> <input type=password name=mimi size=12> &nbsp;&nbsp; <input type=text name='addpointt' value=> <input type=submit value='확인'>
  </table>
</form>

<?php
    mysql_close($connect);  
?>