<?php include_once "header.php"; ?>

<script>
  function kim() {
    if (frm.name.value == ""){
      alert("이름을 입력하세요.");
      frm.name.focus();
      return false;
    }
    if (frm.hp.value == ""){
      alert("핸드폰번호를 입력하세요.");
      frm.hp.focus();
      return false;
    }
    if (frm.email.value == ""){
      alert("이메일을 입력하세요.");
      frm.email.focus();
      return false;
    }
    if (frm.memo.value == ""){
      alert("문의내용을 입력하세요.");
      frm.memo.focus();
      return false;
    }
  }
</script>

<div class="m-shop-head">
  <div>
    <h1>견적문의</h1>
    <p>원하시는 인쇄물의 규격과 수량을 알려주시면 빠르게 답변드립니다.</p>
  </div>
  <div class="m-crumb"><a href="main.htm<?=$c?>">HOME</a> &gt; 견적문의</div>
</div>

<div class="m-est-hero">
  <div class="m-est-hero-copy">
    <p class="m-est-kicker">견적 · 상담 안내</p>
    <h2>필요한 인쇄물, 편하게 문의하세요</h2>
    <p>명함, 전단지, 봉투, 스티커, 수첩, 현수막 등 어떤 인쇄물이든 문의 가능합니다. 아래 연락처로 바로 문의하시거나, 견적 문의 양식을 남겨주세요.</p>
  </div>
  <div class="m-est-channels">
<?php if($_SESSION['chu1000'] == "printmong"){ ?>
    <div class="m-est-ch"><span class="m-est-ch-label">문자 문의</span><strong>010-4147-5796</strong></div>
    <div class="m-est-ch"><span class="m-est-ch-label">이메일</span><strong>printmong@daum.net</strong></div>
<?php } else if($_SESSION['chu1000'] == "hunminprint"){ ?>
    <div class="m-est-ch"><span class="m-est-ch-label">문자 문의</span><strong>010-9782-2378</strong><small>안경미 / 010-9979-6624(표용주)</small></div>
    <div class="m-est-ch"><span class="m-est-ch-label">이메일</span><strong>ahn4462@naver.com</strong></div>
<?php } else { ?>
    <div class="m-est-ch"><span class="m-est-ch-label">전화 · 문자</span><strong>010-7588-1808</strong></div>
    <div class="m-est-ch"><span class="m-est-ch-label">카카오톡</span><strong>010-7588-1808</strong><small>아이디 bimchi 친구추가</small></div>
    <div class="m-est-ch"><span class="m-est-ch-label">이메일</span><strong>01075881808@daum.net</strong></div>
<?php } ?>
  </div>
</div>

<div class="m-panel-box m-est-panel">
  <div class="m-est-panel-head">
    <div>
      <h3>간편 견적 문의</h3>
      <p>내용을 남겨주시면 입력하신 이메일 또는 문자로 견적을 보내드립니다.</p>
    </div>
    <span class="m-est-badge">빠른 답변</span>
  </div>

  <?php include __DIR__ . "/kakao_notice.php"; ?>

<form class="m-est" name="frm" action="estimate_post.php?cata=kim" method="post" onsubmit="return kim();">
    <div>
      <label for="est-name">성함 (또는 업체명)</label>
      <input id="est-name" class="input_login" type="text" name="name" placeholder="예: 홍길동 / 고양이학원">
    </div>
    <div>
      <label for="est-hp">핸드폰</label>
      <input id="est-hp" class="input_login" type="text" name="hp" placeholder="예: 010-0000-0000">
    </div>
    <div class="full">
      <label for="est-email">이메일</label>
      <input id="est-email" class="input_login" type="text" name="email" placeholder="답변 받을 이메일 주소">
    </div>
    <div class="full">
      <label for="est-memo">문의내용</label>
      <textarea id="est-memo" class="input_login" name="memo" rows="8" placeholder="품목, 규격, 수량, 재질, 납기 등 알고 있는 정보를 적어주세요."></textarea>
    </div>
    <div class="full m-est-actions">
      <p class="m-est-note">접수 후 확인하여 순서대로 안내드립니다.</p>
      <button type="submit" class="m-est-go">견적 문의 보내기</button>
    </div>
  </form>
</div>

<?php include "ad_banner.php";?>

<?php include_once "footer.php"; ?>
