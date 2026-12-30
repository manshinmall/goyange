<?php include_once "header.php"; ?>
<?php include_once "lib/ip_block.php"; ?>

<div class="m-shop-head">
  <div>
    <h1>아이디 찾기</h1>
    <p>가입 시 입력한 이메일로 아이디를 확인합니다.</p>
  </div>
  <div class="m-crumb"><a href="main.htm<?=$c?>">HOME</a> &gt; 아이디 찾기</div>
</div>

<div class="m-panel-box" style="max-width:520px; margin:0 auto;">
  <h3>본인 확인</h3>
  <form class="m-est" name="find_id" action="find_id_post.php<?=$c?>" method="post" onsubmit="return validate();">
    <div class="full">
      <label for="fi-name">이름(회사명)</label>
      <input id="fi-name" class="input_login" type="text" name="name" size="20">
    </div>
    <div class="full">
      <label for="fi-email">이메일</label>
      <input id="fi-email" class="input_login" type="text" name="email" size="20">
    </div>
    <div class="full m-est-actions">
      <button type="submit" class="m-est-go">확인하기</button>
    </div>
  </form>
  <p style="margin-top:12px; font-size:13px; color:var(--muted);"><a href="find_info.php<?=$c?>">비밀번호 찾기</a></p>
</div>

<script>
function validate() {
  if (document.find_id.name.value == "") { alert("이름을 입력해 주세요."); document.find_id.name.focus(); return false; }
  if (document.find_id.email.value == "") { alert("이메일을 입력해 주세요."); document.find_id.email.focus(); return false; }
  return true;
}
</script>

<?php mysql_close($connect); ?>
<?php include_once "footer.php"; ?>
