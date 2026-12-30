<?php
   include "lotto_header.php";
?>

 <title>고양이로또쿠폰</title>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
 <link rel='stylesheet' type='text/css' href='css.css'>
<style>
  p,div{font-size:10pt}
</style>

<script language="JavaScript1.2">
function kim(){
	if(document.lotto.email.value==""){
	  alert("이메일을 입력해주세요.");
	  document.lotto.email.focus();
    return false;
	}
	else if(document.lotto.hp3.value==""){
	  alert("핸드폰번호 뒷4자리수를 입력해주세요.");
	  document.lotto.hp3.focus();
    return false;
	}
  return;
}
</script>




<div align=center style="font-size:10pt">
<form name=lotto action="lotto_admin_login_post.php" method=post style="margin:0px" onsubmit="return kim();">
<table border=0 cellpadding=0 cellspacing=0 align=center background="img/lotto_002.png" width=400 height=130>
  <tr>
    <TD>

<br><br><br>
 <table border=0 cellpadding=0 cellspacing=0 width=300 align=center>
   <tr>
     <TD>

  <table border=0 cellpadding=0 cellspacing=0 width=200 align=center>
    <tr>
      <td height=25>이메일 : <input type=text name=email size=20 class="input_login">
    <tr>
      <td height=25>핸드폰 뒷4자리 : <input type=password name=hp3 size=12 maxlength=4 class="input_login">
  </table>
  
    </TD>
    <td align=center height=50>
        <input type=image src="img/btn_login.gif">
   </td></tr>
 </table>

    </TD>
  </tr>
</table>
</form>
</div>

<?php
   include "lotto_footer.php";
?>