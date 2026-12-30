<?php include_once "header.php"; ?>
<?php include_once "lib/ip_block.php"; ?>

<div class="m-shop-head">
  <div>
    <h1>비밀번호 찾기</h1>
    <p>가입 시 입력한 아이디와 이메일로 본인 확인 후 비밀번호를 재설정합니다.</p>
  </div>
  <div class="m-crumb"><a href="main.htm<?=$c?>">HOME</a> &gt; 비밀번호 찾기</div>
</div>

<div class="m-panel-box" style="max-width:520px; margin:0 auto;">
  <h3>본인 확인</h3>
  <form class="m-est" name="find_info" action="find_info_post.php<?=$c?>" method="post" onsubmit="return validate();">
    <div class="full">
      <label for="fi-id">아이디</label>
      <input id="fi-id" class="input_login" type="text" name="member_id" size="12">
    </div>
    <div class="full">
      <label for="fi-email">이메일</label>
      <input id="fi-email" class="input_login" type="text" name="email" size="20">
    </div>
    <div class="full">
      <label for="fi-hp">핸드폰 (선택)</label>
      <input id="fi-hp" class="input_login" type="text" name="hp" size="20" maxlength="13">
    </div>
    <div class="full m-est-actions">
      <button type="submit" class="m-est-go">확인하기</button>
    </div>
  </form>
</div>

<script>
function validate() {
  if (document.find_info.member_id.value == "") { alert("아이디를 입력해 주세요."); document.find_info.member_id.focus(); return false; }
  if (document.find_info.email.value == "") { alert("이메일을 입력해 주세요."); document.find_info.email.focus(); return false; }
  return true;
}
</script>

<?php mysql_close($connect); ?>
<?php include_once "footer.php"; ?>
