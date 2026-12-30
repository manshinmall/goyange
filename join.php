<?php include_once "header.php"; ?>

<?php include_once "lib/ip_block.php"; ?>

<?php if ($_SESSION['member_id']) { ?>
  <script>
    alert ("이미 가입된 회원입니다.");
    location.href='javascript:history.go(-1)';
  </script>
<?php } else { ?>

<?php if ($_POST['isPostBack'] == true) {

 $regdate = date("Y-m-d H:i:s");
 $member_id_e = mysql_real_escape_string($member_id);
 $name_e = mysql_real_escape_string($name);
 $tel_e = mysql_real_escape_string($tel);
 $hp_e = mysql_real_escape_string($hp);
 $email_e = mysql_real_escape_string($email);
 $addr_e = mysql_real_escape_string($addr);
 $addr2_e = mysql_real_escape_string($addr2);
 $chu1000_e = mysql_real_escape_string($chu1000);
 $pw_hash = mysql_real_escape_string(password_hash($pw1, PASSWORD_DEFAULT));
 $last_login = '';
 $agreed_at = date("Y-m-d H:i:s");
 $terms = isset($_POST['terms_agreed']) ? 1 : 0;
 $privacy = isset($_POST['privacy_agreed']) ? 1 : 0;
 $query = "insert into Go_member(addr, addr2, tel, hp, member_id, pw1, pw2, name, email, quiz, point, last_login, chu1000, regdate, ip, terms_agreed, privacy_agreed, agreed_at, email_verified) 
           values('$addr_e','$addr2_e','$tel_e','$hp_e','$member_id_e','$pw_hash','','$name_e','$email_e','','$point','$last_login','$chu1000_e','$regdate','$REMOTE_ADDR','$terms','$privacy','$agreed_at',0 ) ";
 $result = mysql_query($query) or die(mysql_error());

$_to = "smoney@paran.com,bimchi@nate.com";
$title = " $member_id Membership_Joining ";

$message = "name : $name \r\n";
$message .= "hp : $hp \r\n";
$message .= "email : $email \r\n";
$message .= "chu1000 : $chu1000 \r\n";
$message .= "IP : $REMOTE_ADDR";

$from = "$email";
$mailheader = "From:$member_id <$from>\r\n";
$mailheader .= "Content-type: text/html;charset=utf-8";
mail($_to,$title,$message,$mailheader);

?>
<script type="text/javascript">
 alert ("가입이 완료되었습니다.");
 location.href = "join_ok.php?member_id=<?=$member_id?>";
</script>

<?php } else { ?>

<script type="text/javascript">
function validate() {
 if (document.memberForm.member_id.value == "") {
  alert ("아이디를 입력해 주세요.");
  document.memberForm.member_id.focus();
  return false;
 } else if (document.memberForm.pw1.value == "") {
  alert ("비밀번호를 입력해 주세요.");
  document.memberForm.pw1.focus();
  return false;
 } else if (document.memberForm.pw1.value.length < 4) {
  alert ("비밀번호는 최소4자 이상입니다.");
  document.memberForm.pw1.value = "";
  document.memberForm.pw2.value = "";
  document.memberForm.pw1.focus();
  return false;
 } else if (document.memberForm.pw2.value == "") {
  alert ("비밀번호를 입력해 주세요.");
  document.memberForm.pw2.focus();
  return false;
 } else if (document.memberForm.pw1.value != document.memberForm.pw2.value) {
  alert ("비밀번호가 서로 다릅니다.");
  document.memberForm.pw1.value = "";
  document.memberForm.pw2.value = "";
  document.memberForm.pw1.focus();
  return false;
 } else if (document.memberForm.name.value == "") {
  alert ("이름(또는 상호명)을 입력해 주세요.");
  document.memberForm.name.focus();
  return false;
 } else if (document.memberForm.name.value.length < 2) {
  alert ("이름(또는 상호명)은 최소2자 이상입니다.");
  document.memberForm.name.value = "";
  document.memberForm.name.focus();
  return false;
 } else if (document.memberForm.hp.value == "") {
  alert ("문자발송용 핸드폰번호를 반드시 입력해 주세요.");
  document.memberForm.hp.focus();
  return false;
 } else if (document.memberForm.hp.value.length < 10) {
  alert ("핸드폰번호가 틀립니다.");
  document.memberForm.hp.value = "";
  document.memberForm.hp.focus();
  return false;
 } else if (document.memberForm.email.value == "") {
  alert ("시안받을 이메일 주소를 꼭 입력해 주세요.");
  document.memberForm.email.focus();
  return false;
 } else if (document.memberForm.email.value.length <= 6 || document.memberForm.email.value.indexOf ('@',0) == -1 || document.memberForm.email.value.indexOf ('.',0) == -1) {
  alert ("이메일형식이 올바르지 않습니다.");
  document.memberForm.email.focus();
  return false;
 } else if (document.memberForm.addr.value == "" ) {
  alert ("주소를 입력해 주세요.");
  document.memberForm.addr.focus();
  return false;
 } else if (document.memberForm.addr2.value == "" ) {
  alert ("상세주소를 입력해 주세요.");
  document.memberForm.addr2.focus();
  return false;
 } else if (document.memberForm.addr.value.length < 8) {
  alert ("주소가 너무 짧네요~");
  document.memberForm.addr.value = "";
  document.memberForm.addr.focus();
  return false;
 } else if (!document.memberForm.terms_agreed.checked) {
  alert ("이용약관에 동의해 주세요.");
  document.memberForm.terms_agreed.focus();
  return false;
 } else if (!document.memberForm.privacy_agreed.checked) {
  alert ("개인정보 수집·이용에 동의해 주세요.");
  document.memberForm.privacy_agreed.focus();
  return false;
 } else {

  document.memberForm.submit();
 }
}

function idCheckClick() {
  var ChkURL='idcheck.php<?=$c?>';
  window.open(ChkURL,'idChk','width=460,height=360');
}
function togglePw(id, btn) {
  var el = document.getElementById(id);
  if (!el) return;
  if (el.type === 'password') { el.type = 'text'; btn.textContent = '숨김'; }
  else { el.type = 'password'; btn.textContent = '보기'; }
}
</script>

<div class="m-shop-head">
  <div>
    <h1>회원가입</h1>
    <p>고양이인쇄소 회원이 되시면 더 빠르고 편리하게 주문하실 수 있습니다.</p>
  </div>
  <div class="m-crumb"><a href="main.htm<?=$c?>">HOME</a> &gt; 회원가입</div>
</div>

<div class="m-join">
<div class="m-panel-box">
  <h3>회원정보 입력</h3>
  <form class="m-est" name="memberForm" action="" method="post" onsubmit="return validate();">
    <input type="hidden" name="isPostBack" value="false">

    <div class="full">
      <label for="join-id">아이디</label>
      <div style="display:flex; gap:8px;">
        <input id="join-id" class="input_login" type="text" name="member_id" size="12" readonly onclick="idCheckClick();" style="flex:1;">
        <button type="button" onclick="idCheckClick();" style="white-space:nowrap; padding:0 16px; height:44px; border:1px solid var(--line); border-radius:8px; background:#fff; cursor:pointer;">아이디 확인</button>
      </div>
    </div>

    <div class="full">
      <label for="join-pw1">비밀번호</label>
      <div class="m-pw-wrap">
        <input id="join-pw1" class="input_login" type="password" name="pw1" size="12" style="padding-right:46px;">
        <button type="button" class="m-pw-toggle" onclick="togglePw('join-pw1',this)">보기</button>
      </div>
    </div>
    <div class="full">
      <label for="join-pw2">비밀번호 재입력</label>
      <input id="join-pw2" class="input_login" type="password" name="pw2" size="12">
    </div>

    <div class="full">
      <label for="join-name">이름(회사명)</label>
      <input id="join-name" class="input_login" type="text" name="name" size="20">
    </div>

    <div>
      <label for="join-tel">전화번호</label>
      <input id="join-tel" class="input_login" type="text" name="tel" size="20" maxlength="13">
    </div>
    <div>
      <label for="join-hp">핸드폰</label>
      <input id="join-hp" class="input_login" type="text" name="hp" size="20" maxlength="13">
    </div>

    <div class="full">
      <label for="join-email">이메일</label>
      <input id="join-email" class="input_login" type="text" name="email" size="30">
    </div>

    <div class="full">
      <label for="join-addr">주소</label>
      <div style="display:flex; gap:8px; margin-bottom:6px;">
        <input id="join-addr" class="input_login" type="text" name="addr" size="50" style="flex:1;">
        <a href="#" onclick="window.open('findzip.php','주소검색','width=520, height=500, scrollbars=yes'); return false;" style="white-space:nowrap; padding:0 16px; height:44px; line-height:44px; border:1px solid var(--line); border-radius:8px; background:#fff; text-decoration:none; color:var(--ink);">주소검색</a>
      </div>
      <input class="input_login" type="text" name="addr2" size="40" placeholder="상세주소">
    </div>

    <div>
      <label for="join-chu">추천아이디</label>
      <input id="join-chu" class="input_login" type="text" name="chu1000" size="15" value="<?=$chu1000?>" readonly>
    </div>
    <div>
      <label>가입포인트</label>
      <p style="margin:0; height:44px; line-height:44px; color:var(--ink); font-weight:700;">500 포인트 <span style="font-weight:400; color:var(--muted); font-size:12px;">(배송비 등에 현금처럼 사용 가능 / 1만포인트 단위 사용 가능)</span></p>
      <input type="hidden" name="point" value="500">
    </div>

    <div class="full m-consent">
      <input type="checkbox" id="terms_agreed" name="terms_agreed" value="1">
      <label for="terms_agreed" style="margin:0; font-weight:400;">[필수] 이용약관에 동의합니다.</label>
    </div>
    <div class="full m-consent">
      <input type="checkbox" id="privacy_agreed" name="privacy_agreed" value="1">
      <label for="privacy_agreed" style="margin:0; font-weight:400;">[필수] 개인정보 수집·이용에 동의합니다.</label>
    </div>
    <div class="full m-est-actions" style="justify-content:center;">
      <button type="submit" class="m-est-go">가입하기</button>
    </div>
  </form>
</div>
</div>

<div class="m-panel-box">
  <h3>고양이인쇄 홈페이지 이용약관</h3>
  <ul style="margin:0; padding-left:18px; line-height:1.9; color:var(--muted); font-size:12.5px; max-height:180px; overflow:auto;">
    <li>본 홈페이지에 게시된 모든 이미지의 저작권은 본사 또는 본사가 사용권을 득한 것이므로 무단 사용을 금함.</li>
    <li>위 회원가입란에 기입하신 정보는 개인정보보호정책 규정에 따라 철저히 보호됨.</li>
    <li>디자인선수금에 대한 환불은 디자인작업에 들어간 경우 실비인 관계로 환불이 불가능함.</li>
    <li>최종시안확인 책임은 고객에게 있으며 최종시안 확인 후 발생한 오타에러 등에 대해서는 책임지지 않음.</li>
    <li>인쇄 및 제품출고는 100%완불 확인 후 진행됨을 원칙으로 함.</li>
    <li>적립된 포인트는 10,000원 이상 시 사용이 가능함.</li>
    <li>본사에 디자인의뢰 시 직접 제공된 이미지 및 내용에 대한 법적책임은 제공자인 고객에게 있음.</li>
    <li>고객의 의뢰 및 제안으로 제작된 디자인시안의 경우 디자인 및 그 내용에 대한 저작권은 모두 본사가 가지며 향후 재주문의 편의를 위해 시안이미지 원본을 홈페이지에 게시함을 원칙으로 함.</li>
    <li>게시에 동의하지 않으실 경우 미리 통보를 주시거나 기게시된 시안물에 대해서는 삭제요청주시면 삭제됨.</li>
    <li>배송비는 별도의 표기 또는 확인이 없을 경우 착불원칙임. (선불을 원할 시 배송비 선입금 요망)</li>
    <li>주문접수 후 주문당일 인쇄공정(판제작포함)에 들어가기 전의 취소는 가능하지만 그 이후 취소는 불가함.</li>
    <li>인쇄기계오작동, 작업물량증가, 천재지변에 의한 합리적인 출고지연으로 인한 주문취소/환불은 불가능함.</li>
    <li>마감시간(오후 6시)이후 입금분에 대해서는 당일인쇄공정에서 누락될 수 있음.</li>
    <li>인쇄공정의 특성상 출고수량이 5~10%정도 많고 적을 수 있음.</li>
    <li>인쇄의 특성상 주문회별로 인쇄색상의 오차가 발생할 수 있음.</li>
    <li>합판의 경우 인쇄물량에 따라 출고가 1~2일 정도 밀릴 수 있음.</li>
    <li>모든 재단공정이 수작업으로 이루어지는 까닭에 약간씩 밀림현상이 발생할 수 있음.</li>
    <li>수취인 불명으로 반송된 제품의 경우 반송비용은 고객께서 추후 납품해야 함.</li>
    <li>미완납 물품, 반송된 물품, 수령거부 및 방문수령 물품의 경우 보관 1주일 초과 후 분실 및 오염에 대한 책임은 본사가 지지 않음.</li>
    <li>방문 이외 택배,퀵 등의 배송과정에서 발생하는 문제에 대해서는 본사가 책임지지 못하며, 귀책사유가 있는 배송사와 합의해야 함.</li>
    <li>업체에서 보내주신 사진 및 데이터는 저작권,초상권,라이센스 등에 있어 당사와는 무관합니다.</li>
  </ul>
</div>

<?php } ?>

<?php mysql_close($connect); ?>

<?php include_once "footer.php"; ?>

<?php } ?>
