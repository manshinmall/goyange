<?php header("Content-Type: text/html; charset=utf-8"); ?>

 <link rel='stylesheet' href='css.css' type='text/css'>

<script>
 function chkform() {
 if (document.id.member_id.value.length < 4 || document.id.member_id.value.length > 9) {
  alert ("아이디는 4~8자만 입력하세요.");
  document.id.member_id.focus();
  return false;
  }
 return true;
}
</script>

<p align=center><img src="img/idcheck1_2.gif"></p>
<center><font size="2">원하시는 아이디를 입력해주세요. (※ 영문만 입력가능)</font>
<form name="id" action="idcheck.php"  onsubmit="return chkform();">
<input type="text" name="member_id" size="15" style="ime-mode:disabled">
<input type="submit" value="확인">
</form>
</center>

