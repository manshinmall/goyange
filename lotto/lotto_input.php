<?php
if (is_dir('/home/bimchi/www/tmp') && is_writable('/home/bimchi/www/tmp')) @session_save_path('/home/bimchi/www/tmp');
@session_cache_limiter('nocache, must_revalidate');
@session_cache_expire('180');

@session_start();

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




<form name=lotto action="lotto_input_post.php" method=post>
  <input type=hidden name=cata value='1'>

<table border=0 width=470 cellpadding=0 cellspacing=0 align=right>
  <tr>
     <td>쿠폰코드번호</td>
     <td><input type=text name=code size=25 class="input_login"></td>
  </tr>
  <tr>
     <td>광고주</td>
     <td><input type=text name=gongsi size=25 class="input_login"></td>
  </tr>
  <tr>
     <td>이메일</td>
     <td><input type=text name=email size=30 class="input_login"></td>
  </tr>
  <tr>
     <td>광고주핸드폰</td>
     <td>
        <input type=text name=hp1 size=3 class="input_login" maxlength=3> -
        <input type=text name=hp2 size=4 class="input_login" maxlength=4> -
        <input type=text name=hp3 size=4 class="input_login" maxlength=4>
     </td>
  </tr>
  <tr><td height=10></td></tr>
  <tr>
     <td>질문1</td>
     <td><textarea name=ask3 cols=49 rows=2 class="input_login"></textarea></td>
  </tr>
  <tr>
     <td>정답:</td>
     <td><input type=text name=daan3 size=30 class="input_login"></td>
  </tr>
  <tr><td height=10></td></tr>
  <tr>
     <td>질문2</td>
     <td><textarea name=ask1 cols=49 rows=2 class="input_login"></textarea></td>
  </tr>
  <tr>
     <td>정답</td>
     <td><input type=text name=daan1 size=5 class="input_login"> 번</td>
  </tr>
  <tr>
     <td>1)</td>
     <td><input type=text name=answer11 size=50 class="input_login"></td>
  </tr>
  <tr>
     <td>2)</td>
     <td><input type=text name=answer12 size=50 class="input_login"></td>
  </tr>
  <tr>
     <td>3)</td>
     <td><input type=text name=answer13 size=50 class="input_login"></td>
  </tr>
  <tr>
     <td>4)</td>
     <td><input type=text name=answer14 size=50 class="input_login"></td>
  </tr>
  <tr><td height=10></td></tr>
  <tr>
     <td>질문3</td>
     <td><textarea name=ask2 cols=49 rows=2 class="input_login"></textarea></td>
  </tr>
  <tr>
     <td>정답</td>
     <td><input type=text name=daan2 size=5 class="input_login"> 번</td>
  </tr>
  <tr>
     <td>1)</td>
     <td><input type=text name=answer21 size=50 class="input_login"></td>
  </tr>
  <tr>
     <td>2)</td>
     <td><input type=text name=answer22 size=50 class="input_login"></td>
  </tr>
  <tr>
     <td>3)</td>
     <td><input type=text name=answer23 size=50 class="input_login"></td>
  </tr>
  <tr>
     <td>4)</td>
     <td><input type=text name=answer24 size=50 class="input_login"></td>
  </tr>
  <tr><td height=10></td></tr>
  <tr>
     <td colspan=2 align=center height=30><input type=submit value=' 확인 '></td>
  </tr>
</table>

</form>

<?php include "lotto_footer.php"; ?>