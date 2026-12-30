<?php include_once "header.php"; ?>
<?php include_once "lib/ip_block.php"; ?>

<?php 
  $member_id_e = mysql_real_escape_string($member_id);
  $email_e = mysql_real_escape_string($email);
  $hp_e = mysql_real_escape_string($hp);
  $sql = "select * from Go_member where member_id='$member_id_e' and email='$email_e'";
  if ($hp_e != '') { $sql .= " and hp='$hp_e'"; }
  $sql .= " limit 1";
  $result = mysql_query($sql, $connect);
  $data = mysql_fetch_array($result);

  if(!$data || !$data['member_id']) {
    $notfound = true;
  } else {
    // generate temporary password
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
    $tmp = '';
    for ($i=0; $i<10; $i++) { $tmp .= $chars[random_int(0, strlen($chars)-1)]; }
    $hash = password_hash($tmp, PASSWORD_DEFAULT);
    $hash_e = mysql_real_escape_string($hash);
    mysql_query("update Go_member set pw1='$hash_e', pw2='' where member_id='$member_id_e'", $connect);
  }
?>

<div class="m-shop-head">
  <div>
    <h1>비밀번호 재설정</h1>
    <p>입력하신 정보로 본인 확인 후 임시 비밀번호를 발급합니다.</p>
  </div>
  <div class="m-crumb"><a href="main.htm<?=$c?>">HOME</a> &gt; 비밀번호 찾기</div>
</div>

<div class="m-panel-box" style="max-width:520px; margin:0 auto;">
<?php if(!empty($notfound)) { ?>
  <h3>확인 실패</h3>
  <p style="color:var(--muted);">입력하신 정보에 해당하는 회원이 없거나, 입력이 올바르지 않습니다. 다시 확인하여 주시기 바랍니다.</p>
  <div style="margin-top:20px; text-align:center;">
    <a class="m-btn-outline" href="find_info.php<?=$c?>" style="display:inline-block; padding:12px 28px; border-radius:10px; text-decoration:none;">뒤로가기</a>
  </div>
<?php } else { ?>
  <h3>임시 비밀번호 발급</h3>
  <p style="color:var(--muted);"><b><?=$data['name']?></b> 님의 임시 비밀번호가 발급되었습니다. 아래 비밀번호로 로그인 후 반드시 비밀번호를 변경해 주세요.</p>
  <div style="margin:20px 0; padding:16px; border-radius:10px; background:var(--soft); text-align:center; font-size:22px; font-weight:800; letter-spacing:2px;"><?=$tmp?></div>
  <p style="color:var(--muted); font-size:12px;">보안을 위해 이 화면을 벗어나면 임시 비밀번호를 다시 확인할 수 없습니다.</p>
  <div style="margin-top:20px; text-align:center;">
    <a class="m-btn-dark" href="login.php<?=$c?>" style="display:inline-block; padding:12px 28px; border-radius:10px; text-decoration:none;">로그인 하러 가기</a>
  </div>
<?php } ?>
</div>

<?php mysql_close($connect); ?>
<?php include_once "footer.php"; ?>
