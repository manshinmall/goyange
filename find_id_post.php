<?php include_once "header.php"; ?>
<?php include_once "lib/ip_block.php"; ?>

<?php 
  $name_e = mysql_real_escape_string($name);
  $email_e = mysql_real_escape_string($email);
  $result = mysql_query("select member_id, regdate from Go_member where name='$name_e' and email='$email_e' limit 1", $connect);
  $data = mysql_fetch_array($result);
  $notfound = (!$data || !$data['member_id']);
?>

<div class="m-shop-head">
  <div>
    <h1>아이디 찾기 결과</h1>
    <p>입력하신 정보로 조회한 결과입니다.</p>
  </div>
  <div class="m-crumb"><a href="main.htm<?=$c?>">HOME</a> &gt; 아이디 찾기</div>
</div>

<div class="m-panel-box" style="max-width:520px; margin:0 auto;">
<?php if ($notfound) { ?>
  <h3>확인 실패</h3>
  <p style="color:var(--muted);">입력하신 정보에 해당하는 회원이 없습니다. 다시 확인하여 주시기 바랍니다.</p>
  <div style="margin-top:20px; text-align:center;">
    <a class="m-btn-outline" href="find_id.php<?=$c?>" style="display:inline-block; padding:12px 28px; border-radius:10px; text-decoration:none;">뒤로가기</a>
  </div>
<?php } else { ?>
  <h3>아이디 확인</h3>
  <p style="color:var(--muted);"><b><?=$data['name']?></b> 님의 아이디는 다음과 같습니다.</p>
  <div style="margin:20px 0; padding:16px; border-radius:10px; background:var(--soft); text-align:center; font-size:20px; font-weight:800;"><?=$data['member_id']?></div>
  <div style="margin-top:20px; text-align:center;">
    <a class="m-btn-dark" href="login.php<?=$c?>" style="display:inline-block; padding:12px 28px; border-radius:10px; text-decoration:none;">로그인 하러 가기</a>
    <a class="m-btn-outline" href="find_info.php<?=$c?>" style="display:inline-block; padding:12px 28px; border-radius:10px; text-decoration:none; margin-left:8px;">비밀번호 찾기</a>
  </div>
<?php } ?>
</div>

<?php mysql_close($connect); ?>
<?php include_once "footer.php"; ?>
