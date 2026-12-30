<?php header("Content-Type: text/html; charset=utf-8"); ?>
<?php include "lib/func.php"; $connect = dbconn(); mysql_select_db("bimchi",$connect); ?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>아이디 확인</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.css">
<link rel="stylesheet" href="modern.css?v=20261220-green">
<style>
body { padding:24px; background:#fff; font-family:Pretendard,sans-serif; }
h2 { margin:0 0 8px; font-size:20px; font-weight:800; }
p { color:#666; margin:0 0 16px; font-size:14px; }
.m-row { display:flex; gap:8px; }
.m-row input[type=text]{ flex:1; height:44px; padding:0 12px; border:1px solid #d8dbe2; border-radius:8px; font-size:14px; }
.m-row button,.m-row input[type=submit],.m-act { height:44px; padding:0 16px; border:0; border-radius:8px; background:#0a3a8a; color:#fff; font-weight:700; cursor:pointer; }
.m-act.sub { background:#fff; color:#222; border:1px solid #d8dbe2; }
.msg { margin-top:14px; font-size:14px; line-height:1.7; }
.ok { color:#0a7a3a; font-weight:700; }
.no { color:#c0263d; font-weight:700; }
</style>
<script>
function chkform() {
  var v = document.id.member_id.value.trim();
  if (v.length < 4 || v.length > 12) { alert("아이디는 4~12자로 입력해 주세요."); document.id.member_id.focus(); return false; }
  if (!/^[a-zA-Z0-9_]+$/.test(v)) { alert("아이디는 영문, 숫자, 밑줄(_)만 사용할 수 있습니다."); document.id.member_id.focus(); return false; }
  return true;
}
function UpdateId(v) {
  if (opener && opener.document.memberForm && opener.document.memberForm.member_id) {
    opener.document.memberForm.member_id.value = v;
    if (opener.document.memberForm.pw1) opener.document.memberForm.pw1.focus();
  }
  window.close();
}
</script>
</head>
<body>
<h2>아이디 확인</h2>
<p>사용하실 아이디를 입력해 주세요. (영문/숫자 4~12자)</p>

<?php 
$checked = false; $available = false; $member_id = '';
if (isset($_POST['member_id'])) { $member_id = trim($_POST['member_id']); $checked = true; }
if ($checked) {
  $member_id_e = mysql_real_escape_string($member_id);
  $record = mysql_fetch_row(mysql_query("select count(no) from Go_member where member_id='$member_id_e'", $connect));
  $okformat = (strlen($member_id) >= 4 && strlen($member_id) <= 12 && preg_match('/^[a-zA-Z0-9_]+$/', $member_id));
  $available = ($okformat && !$record[0]);
}
?>

<form name="id" method="post" action="idcheck.php<?=$c?>" onsubmit="return chkform();">
  <div class="m-row">
    <input type="text" name="member_id" maxlength="12" value="<?=htmlspecialchars($member_id, ENT_QUOTES, 'UTF-8')?>" autocomplete="off">
    <input type="submit" value="중복확인">
  </div>
</form>

<?php if ($checked) { ?>
  <div class="msg">
  <?php if ($available) { ?>
    <p class="ok">사용 가능한 아이디입니다: <b><?=htmlspecialchars($member_id, ENT_QUOTES, 'UTF-8')?></b></p>
    <button type="button" class="m-act" onclick="UpdateId('<?=htmlspecialchars($member_id, ENT_QUOTES, 'UTF-8')?>')">이 아이디 사용하기</button>
  <?php } else { ?>
    <p class="no">이미 사용 중이거나 사용할 수 없는 아이디입니다.</p>
  <?php } ?>
  </div>
<?php } ?>

</body>
</html>
<?php mysql_close($connect); ?>
