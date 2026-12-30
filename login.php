<?php include_once "header.php"; ?>
<?php include_once "lib/ip_block.php"; ?>
<script>
  function login_check() {
	if (form_login.member_id.value == ""){ 
	  alert ("아이디를 입력하세요.") ;
	  form_login.member_id.focus () ;
	  return false;
  }
	if (form_login.pw1.value == ""){ 
	  alert ("비밀번호를 입력하세요.") ;
	  form_login.pw1.focus () ;
	  return false;
  }
 }
</script>

<div class="m-auth">
  <h1>로그인</h1>
  <p class="m-auth-sub">고양이인쇄소 회원으로 주문을 더 편하게 이용하세요.</p>
  <form method="post" name="form_login" action="login_post.php" onsubmit="return login_check();">
    <label for="login-id">아이디</label>
    <input type="text" id="login-id" name="member_id" maxlength="12" class="input_login" autocomplete="username">
    <label for="login-pw">비밀번호</label>
    <input type="password" id="login-pw" name="pw1" maxlength="12" class="input_login" autocomplete="current-password">
    <input type="submit" class="m-auth-go" value="로그인">
  </form>
  <div class="m-auth-links">
    <a href="join.php">회원가입</a>
    <a href="find_info.php">아이디·비밀번호 찾기</a>
  </div>
</div>

<?php include_once "footer.php";?>
