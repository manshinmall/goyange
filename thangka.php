<? include_once "header_note.php"; ?>
<?
  if($_SESSION['chu1000'] == "printmong"){
      $ttel = "010-4147-5796";
      $eemail = "printmong@hanmail.net";
      $bank = "농협 173364-52-057627 김태호";
      $banker_img = "myimg/proa_note_emailbanker_printmong.gif";
   } else if($_SESSION['chu1000'] == "hunminprint"){
      $ttel = "010-9782-2378";
      $eemail = "ahn4462@naver.com";
      $bank = "국민은행 052302-04-098730 안경미";
      $banker_img = "myimg/proa_note_emailbanker_hunminprint.gif";
   }else{
      $ttel = "010-7588-1808";
      $eemail = "01075881808@daum.net";
      $bank = "국민은행 625-21-0410-098 김정호";
      $banker_img = "myimg/proa_note_emailbanker.gif";
   }

  // 완성된 탱화 샘플 (myimg/thangka/ 파일 기준)
  $thangka_samples = array(
    array('file' => 'guanyin_700x1500', 'name' => '관음보살 탱화', 'size' => '700 × 1500mm', 'px' => '8268 × 17717px'),
    array('file' => 'sansin_700x1500', 'name' => '산신대왕 탱화', 'size' => '700 × 1500mm', 'px' => '8268 × 17717px'),
    array('file' => 'danjong_700x1500', 'name' => '단종', 'size' => '700 × 1500mm', 'px' => '8268 × 17717px'),
    array('file' => 'leesunsin_700x1500', 'name' => '이순신장군', 'size' => '700 × 1500mm', 'px' => '8268 × 17717px'),
  );
?>
<!------ 샘플 갤러리(라이트박스) 스크립트 ------>
<script type="text/javascript" src="lightbox/js/prototype.js"></script>
<script type="text/javascript" src="lightbox/js/scriptaculous.js?load=effects"></script>
<script type="text/javascript" src="lightbox/js/lightbox.js"></script>
<link rel="stylesheet" href="lightbox/css/lightbox.css" type="text/css" media="screen" />

<div class="m-note m-thangka">
  <section class="m-note-hero">
    <div class="m-note-hero-copy">
      <p class="m-note-kicker">BUDDHIST THANGKA</p>
      <h1>300dpi 고해상도로 선명하게 찍는<br>불교탱화 인쇄</h1>
      <p class="m-note-lead">700 × 1500mm 대형 크기를 300dpi, CMYK 색상으로 선명하게 인쇄합니다. 걸거나 보관하기 좋은 대형 탱화 인쇄입니다.</p>
      <ul class="m-note-chips">
        <li>대형 700 × 1500mm</li>
        <li>300dpi 고해상도</li>
        <li>CMYK 칼라</li>
        <li>원하는 크기 상담</li>
      </ul>
      <div class="m-note-cta">
        <a class="m-note-btn-main" href="#thangkaorder">주문 문의하기</a>
        <a class="m-note-btn-ghost" href="#thangkasample">탱화 샘플보기</a>
      </div>
    </div>
    <div class="m-thangka-collage" aria-hidden="true">
<? foreach($thangka_samples as $s){ if(!file_exists(__DIR__ . "/myimg/thangka/{$s['file']}_s.jpg")) continue; ?>
      <img src="myimg/thangka/<?=$s['file']?>_s.jpg" alt="" loading="lazy">
<? } ?>
    </div>
  </section>

  <section class="m-note-info" id="thangkainfo">
    <div class="m-note-card">
      <h2>상품 안내</h2>
      <p class="m-thangka-desc">원하는 불교·무속 탱화를 원하는 인물과 크기로 인쇄해 드립니다.</p>
      <p class="m-thangka-desc">원하시는 불교, 무속 인물을 넣어 제작해 드립니다.</p>
      <p class="m-thangka-desc">별도 문의사항은 카톡이나 전화 문의 주시면 친절하게 상담해 드립니다.</p>
      <div class="m-thangka-kakao">
        <span class="m-thangka-kakao-icon"><svg width="26" height="26" viewBox="0 0 24 24" aria-hidden="true"><path fill="#3C1E1E" d="M12 3C6.9 3 2.8 6.2 2.8 10.1c0 2.5 1.6 4.7 4.1 6l-1 3.7c-.1.4.3.7.7.5l4.3-2.9c.4.05.8.08 1.1.08 5.1 0 9.2-3.2 9.2-7.1S17.1 3 12 3z"/></svg></span>
        <span>카카오톡 ID : <span class="m-thangka-kakao-id">bimchi</span>로 친구 추가하신 후 문의/주문하시면 더 빠른 상담/주문 진행 가능합니다.</span>
      </div>
    </div>
    <aside class="m-note-side">
      <div class="m-note-contact" id="thangkaorder">
        <p class="m-note-contact-k">주문 접수 · 문의</p>
        <p class="m-note-contact-row"><span>이메일</span><a href="mailto:<?=$eemail?>"><?=$eemail?></a></p>
        <p class="m-note-contact-row"><span>전화</span><strong><?=$ttel?></strong></p>
        <p class="m-note-contact-help">원하는 탱화 이미지와 크기·수량을 이메일로 보내주시면 견적과 작업 일정을 안내해 드립니다. 카카오톡 ID bimchi 친구 추가 후 문의하셔도 됩니다.</p>
      </div>
      <div class="m-note-card-pay">
        <img src="img/shinyongcard.jpg" alt="카드결제 가능" loading="lazy">
      </div>
      <div class="m-note-banker">
        <img src="<?=$banker_img?>" alt="이메일 · 계좌 안내" loading="lazy">
      </div>
    </aside>
  </section>

  <section class="m-note-price">
    <div class="m-note-sec-head">
      <div>
        <p class="m-sec-kicker">SPEC</p>
        <h2>탱화 인쇄 사양</h2>
        <p class="m-sec-sub">가격은 이미지 크기·수량·후가공에 따라 달라집니다. 문의 주시면 바로 견적내어 드립니다.</p>
      </div>
    </div>
    <div class="m-note-price-card">
      <div class="m-note-table-wrap">
        <table class="m-note-table">
          <thead>
            <tr><th>항목</th><th>내용</th></tr>
          </thead>
          <tbody>
            <tr><th scope="row">완성 크기</th><td>700 × 1500mm</td></tr>
            <tr><th scope="row">픽셀 크기</th><td>8268 × 17717px</td></tr>
            <tr><th scope="row">해상도</th><td>300dpi</td></tr>
            <tr><th scope="row">색상 모드</th><td>CMYK</td></tr>
            <tr><th scope="row">파일 형식</th><td>JPG</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <section class="m-note-banner" aria-label="불교탱화 인쇄 안내">
    <div class="m-note-banner-copy">
      <p class="m-note-banner-kicker">THANGKA PRINT</p>
      <p class="m-note-banner-title">300dpi <i>·</i> CMYK 칼라<br><span>대형 탱화 인쇄</span></p>
    </div>
    <div class="m-note-banner-list">
      <p class="m-note-banner-items"><span>관음보살</span><span>부처님</span><span>보살</span><span>사찰</span> 등 원하는 탱화 이미지로 제작 가능</p>
      <p class="m-note-banner-note">기타 재질 및 사이즈는 문의 주시면 바로 견적내어 드립니다.</p>
    </div>
  </section>

  <section class="m-note-price" id="thangkasample">
    <div class="m-note-sec-head">
      <div>
        <p class="m-sec-kicker">SAMPLE</p>
        <h2>탱화 샘플</h2>
        <p class="m-sec-sub">제작한 탱화를 웹용으로 줄여 소개합니다. 이미지를 누르면 크게 볼 수 있습니다.</p>
      </div>
    </div>
    <div class="m-thangka-gallery">
<? foreach($thangka_samples as $s){ if(!file_exists(__DIR__ . "/myimg/thangka/{$s['file']}_s.jpg")) continue; ?>
      <a class="m-thangka-item" href="myimg/thangka/<?=$s['file']?>.jpg" rel="lightbox[thangka]" title="<?=$s['name']?> · <?=$s['size']?> · <?=$s['px']?> · 300dpi · CMYK · JPG">
        <img src="myimg/thangka/<?=$s['file']?>_s.jpg" alt="<?=$s['name']?> <?=$s['size']?> 인쇄" loading="lazy">
        <span>
          <strong><?=$s['name']?></strong>
          <small><?=$s['size']?> · <?=$s['px']?><br>300dpi · CMYK · JPG</small>
        </span>
      </a>
<? } ?>
    </div>
  </section>
</div>

<? include_once "footer.php";?>
