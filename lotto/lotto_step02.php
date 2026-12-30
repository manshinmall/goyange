<?php
   include "lotto_header.php";
   include "lib/func.php";
   $connect = dbconn();
?>


 <title>고양이로또쿠폰</title>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
 <link rel='stylesheet' type='text/css' href='css.css'>

<script language="JavaScript1.2">
//아이디 입력창 비우기
function clean_id(){
	document.login.member_id.style.backgroundImage="";	
}

//비밀번호 입력창 비우기
function clean_pass(){
	document.login.pw1.style.backgroundImage="";	
}

</script>

<TABLE border=0 width=500 cellpadding=0 cellspacing=0 align=center background="img/lotto_006.png" width="500" height="360">
 <TR>
   <TD>

<br><br><br><br><br>
<form name=lotto action="lotto_step02_post.php" method=post>
 <input type=hidden name=code value='<?=$code?>'>
 <input type=hidden name=cishu value='<?=$cishu?>'>
 <input type=hidden name=no1 value='<?=$no1?>'>
 <input type=hidden name=no2 value='<?=$no2?>'>
 <input type=hidden name=no3 value='<?=$no3?>'>

<table border=0 width=450 cellpadding=0 cellspacing=0 align=center>
  <tr>
     <td height=20>응모자성함</td>
     <td><input type=text name=guke size=24 class="input_white"></td>
  </tr>
  <tr>
     <td height=50>핸드폰</td>
     <td>
        <input type=text name=hp1 size=4 class="input_white" maxlength=3> -
        <input type=text name=hp2 size=5 class="input_white" maxlength=4> -
        <input type=text name=hp3 size=5 class="input_white" maxlength=4><br>
        ※ [중요] 당첨금 지급시 본인확인용입니다.
     </td>
  </tr>
  <tr>
     <td height=50>이메일</td>
     <td>
        <input type=text name=email size=35 class="input_white"><br>
        ※ [중요] 당첨통보용이니 정확히 입력바랍니다.
     </td>

  </tr>
  <tr>
     <td height=30 width=100>제품(서비스)의견</td>
     <td>
        <textarea name=memo cols=53 rows=6 class="input_white"></textarea>
     </td>
  </tr>
  <tr>
     <td colspan=2 align=center height=30><input type=submit value=' 확인 '></td>
  </tr>
</table>

</form>

   </TD>
  </TR>
</TABLE>

<table border=0 width=400 cellpadding=0 cellspacing=0 align=center>
  <tr><td height=25><b>※ 개인정보 이용안내</b></td>
  <tr><td height=25><font color=gray>[1] 입력하신 개인정보는 개인정보보호법에 근거해 철저히 보호됩니다.<br>
  <tr><td height=25><font color=gray>[2] 로또당첨통보 / 로또신규등록 / 업체 자체의 특별한 행사가 있을<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;경우 핸드폰문자 & 이메일로 행사내용을 발송해드립니다.</font>
</table>

<?php include "lotto_footer1.php"; ?>