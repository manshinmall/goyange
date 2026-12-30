<?php include_once "header.php"; ?>
<?php include_once "lib/ip_block.php"; ?>

<?php 
  $member_id_e = mysql_real_escape_string($member_id);
  $query = "select * from Go_member where member_id='$member_id_e'";
  $result = mysql_query($query, $connect);
  $data = mysql_fetch_array($result);
?>

<div class="m-shop-head">
  <div>
    <h1>회원가입 완료</h1>
    <p>고양이인쇄소 회원가입이 정상적으로 완료되었습니다.</p>
  </div>
  <div class="m-crumb"><a href="main.htm<?=$c?>">HOME</a> &gt; 회원가입</div>
</div>

<div class="m-panel-box" style="max-width:640px; margin:0 auto;">
  <h3>가입 정보</h3>
  <table style="width:100%; border-collapse:collapse;">
    <tr><td style="padding:10px 0; color:var(--muted); width:140px;">아이디</td><td style="padding:10px 0; font-weight:700;"><?=$data['member_id']?></td></tr>
    <tr><td style="padding:10px 0; color:var(--muted);">이름</td><td style="padding:10px 0;"><?=$data['name']?></td></tr>
    <tr><td style="padding:10px 0; color:var(--muted);">이메일</td><td style="padding:10px 0;"><?=$data['email']?></td></tr>
    <tr><td style="padding:10px 0; color:var(--muted);">핸드폰</td><td style="padding:10px 0;"><?=$data['hp']?></td></tr>
    <tr><td style="padding:10px 0; color:var(--muted);">주소</td><td style="padding:10px 0;"><?=$data['addr']?> <?=$data['addr2']?></td></tr>
    <tr><td style="padding:10px 0; color:var(--muted);">가입포인트</td><td style="padding:10px 0;">500 포인트</td></tr>
  </table>
  <p style="margin:18px 0 0; color:var(--muted); font-size:13px;">비밀번호는 보안을 위해 표시되지 않습니다. 분실 시 이메일 인증으로 재설정할 수 있습니다.</p>
  <div style="margin-top:20px; text-align:center;">
    <a class="m-btn-dark" href="login.php<?=$c?>" style="display:inline-block; padding:12px 28px; border-radius:10px; text-decoration:none;">로그인 하러 가기</a>
    <a class="m-btn-outline" href="main.htm<?=$c?>" style="display:inline-block; padding:12px 28px; border-radius:10px; text-decoration:none; margin-left:8px;">메인으로</a>
  </div>
</div>

<br><br>

<?php mysql_close($connect); ?>
<?php include_once "footer.php"; ?>
