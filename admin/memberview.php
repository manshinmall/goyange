<?php
  session_start();   // 제일 먼저 들어와야 함
   
  include "lib.php"; 
  $connect = dbconn(); 
?>

<html>
<head>
<title>:::::: 회원정보수정 ::::::</title>
<meta http-equiv="Content-Type" content="text/html; charset=euc-kr">
<link rel='stylesheet' href='../css.css' type='text/css'>

<script>
function validate() {
 if (document.memberForm.pw1.value.length < 4) {
  alert ("비밀번호는 최소4자 이상입니다.");
  document.memberForm.pw1.value = "";
  document.memberForm.pw2.value = "";
  document.memberForm.pw1.focus();
  return false;
 } else if (document.memberForm.pw2.value == "") {
  alert ("비밀번호를 입력해 주세요.");
  document.memberForm.pw2.focus();
  return false;
 } else if (document.memberForm.pw1.value != document.memberForm.pw2.value) {
  alert ("비밀번호가 서로 다릅니다.");
  document.memberForm.pw1.value = "";
  document.memberForm.pw2.value = "";
  document.memberForm.pw1.focus();
  return false;
 } else if (document.memberForm.name.value == "") {
  alert ("이름(또는 상호명)을 입력해 주세요.");
  document.memberForm.name.focus();
  return false;
 } else if (document.memberForm.name.value.length < 2) {
  alert ("이름(또는 상호명)은 최소4자 이상입니다.");
  document.memberForm.name.value = "";
  document.memberForm.name.focus();
  return false;

  } else {
  document.memberForm.submit();
  }
}
</script>
</head>

<body>

<?php

 $query = "select * from Go_member where no='$no' "; 
 $result = mysql_query($query, $connect) ; 
 $data = mysql_fetch_array($result) ; 
?>

<FORM name="memberForm" action="memberview_edit_post.php?no=<?=$no?>" method="post">
  <input type=hidden name=member_id value='<?=$data['member_id']?>'>
<Table border="0" bordercolor="white" width="550" align="center" cellSpacing="0" cellPadding="0" bgcolor=#fefefe>
 <div>
<input type="hidden" name="no" value="<?= $data['no']?>">
 <tr>
    <td colspan="2" height="40" align=center bgcolor=lightgray>
<center><font size="3" color="white"><b>회원정보/수정</b></font></center>
 <tr height="30">
	<td width="100">▨ 아이디</td>
	<td>&nbsp;<b><?=$data['member_id']?></b>&nbsp;&nbsp;&nbsp;&nbsp;(추천한 사람 : <input type=text name=chu2000 size=10 value='<?=$data['chu1000']?>'>)</td>
 </tr>
 <tr height="30">
	<td>▨ 이름
	<td>&nbsp;<input type="text" name="name" size="18" value="<?= $data['name']?>">
 <tr height="30">
	<td>▨ 비밀번호
	<td>&nbsp;<input type="text" name="pw1" size="12" value="<?= $data['pw1']?>">
 <tr height="30">
	<td>▨ 비번확인
	<td>&nbsp;<input type="text" name="pw2" size="12" value="<?= $data['pw2']?>">
 <tr height="30">
	<td>▨ 이메일
	<td>&nbsp;<input type="text" name="email" size="25" value="<?= $data['email']?>">
 <tr height="30">
	<td>▨ 전화번호 
	<td>&nbsp;<input type="text" name="tel" size="15" maxlength="13" value="<?= $data['tel']?>"><br>
 <tr height="30">
	<td>▨ 핸드폰
	<td>&nbsp;<input type="text" name="hp" size="15" maxlength="13" value="<?= $data['hp']?>"><br> 
 <tr height="50" valign="middle">
	<td valign="middle">▨ 주소
	<td valign="middle">&nbsp;<input type="text" name="addr" size="60" value="<?= $data['addr']?>"><br>
	                    &nbsp;<input type="text" name="addr2" size="40" value="<?= $data['addr2']?>">
 <tr height="35">
	  <td>▨ 메모
	  <td>&nbsp;<textarea name="memo" rows=4 cols=60><?= $data['memo']?></textarea>
 <tr height="30">
	<td>▨ Open
	<td>&nbsp;<input type=hidden name=open value='<?=$data['open']?>'><?=$data['open']?>
	                           <input type=radio name=open value='no'>No
                             <input type=radio name=open value='yes'>Yes
 <tr height="30">
	<td>▨ IP
	<td>&nbsp;<?=$data['ip']?>
 <tr height="30">
	<td>▨ 마지막로그인
	<td>&nbsp;<?=$data['last_login']?>
 <tr height="30">
	<td>▨ 포인트
	<td>&nbsp;<input type="text" name="point" size="10" value="<?= $data['point']?>">
</div>
</Table> 
<p align=center><input type="button" value='수정하기' onclick="validate();">&nbsp;&nbsp;
                <input type="button" value='창닫기' onclick="window.close();"></p>
</form>

  </body>
</html>
<?php
mysql_close($connect);
?>