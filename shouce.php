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

  // 권수 => 표지300g(속지50매) 인쇄없음, 흑백인쇄, 속지10매 추가 인쇄없음, 흑백인쇄
  $shouce_price = array(
    '100권'  => array(150000, 180000, 10000, 20000),
    '200권'  => array(220000, 260000, 15000, 25000),
    '300권'  => array(315000, 360000, 20000, 30000),
    '400권'  => array(400000, 460000, 25000, 35000),
    '500권'  => array(460000, 525000, 30000, 40000),
    '600권'  => array(510000, 570000, 35000, 45000),
    '700권'  => array(574000, 644000, 40000, 50000),
    '800권'  => array(624000, 704000, 45000, 55000),
    '900권'  => array(657000, 747000, 50000, 60000),
    '1000권' => array(690000, 800000, 55000, 65000),
  );

  function shouce_price_cell($price, $per_unit = false){
    echo '<td>' . number_format($price);
    if($per_unit){
      $qty = (int)preg_replace('/[^0-9]/', '', $GLOBALS['shouce_qty']);
      if($qty > 0) echo '<small class="m-shouce-unit">권당 ' . number_format(round($price / $qty)) . '원</small>';
    }
    echo '</td>';
  }
?>
<!------ 샘플 갤러리(라이트박스) 스크립트 ------>
<script type="text/javascript" src="lightbox/js/prototype.js"></script>
<script type="text/javascript" src="lightbox/js/scriptaculous.js?load=effects"></script>
<script type="text/javascript" src="lightbox/js/lightbox.js"></script>
<link rel="stylesheet" href="lightbox/css/lightbox.css" type="text/css" media="screen" />

<div class="m-note">
  <section class="m-note-hero">
    <div class="m-note-hero-copy">
      <p class="m-note-kicker">PROMO NOTEBOOK</p>
      <h1>브랜드를 오래 들고 다니게 하는<br>주문제작 홍보용 수첩</h1>
      <p class="m-note-lead">표지와 속지 디자인을 무료로 맞춰드립니다. 100권부터 주문할 수 있고, 표지디자인비와 배송비가 무료입니다.</p>
      <ul class="m-note-chips">
        <li>표지 디자인비 무료</li>
        <li>속지 무료 디자인</li>
        <li>표지 단면코팅 포함</li>
        <li>배송비 무료</li>
      </ul>
      <div class="m-note-cta">
        <a class="m-note-btn-main" href="#shouceprice">수첩 가격표 보기</a>
        <a class="m-note-btn-ghost" href="#shoucesample">수첩 샘플보기</a>
      </div>
    </div>
    <div class="m-note-hero-shot">
      <img src="myimg/springshouce/spring_020.jpg" alt="트윈와이어링 홍보용 수첩">
    </div>
  </section>

  <section class="m-note-gallery" aria-label="홍보용 수첩 제작 사례">
<?
  $preview = array(1, 5, 10, 15, 20);
  foreach($preview as $i){ $n = sprintf('%03d', $i);
?>
    <a class="m-note-shot" href="myimg/springshouce/spring_<?=$n?>.jpg" rel="lightbox[shouce]"><img src="myimg/springshouce/spring_<?=$n?>_s.jpg" alt="홍보용 수첩 제작 사례 <?=$i?>" loading="lazy"></a>
<? } ?>
  </section>

  <section class="m-note-info">
    <div class="m-note-card">
      <h2>상품 안내</h2>
      <ul class="m-note-specs">
        <li><strong>규격</strong><span>48절 수첩 (다른 크기는 문의 시 견적 안내)</span></li>
        <li><strong>표지</strong><span>300g 아트지 (단면코팅 포함)</span></li>
        <li><strong>속지</strong><span>80g 모조지 50매 (10매 단위 추가 가능)</span></li>
        <li><strong>제본</strong><span>트윈와이어링 제본</span></li>
        <li><strong>표지 합지</strong><span>두꺼운 표지(합지)를 원하시면 실비로 제작해드립니다. 별도 문의 바랍니다.</span></li>
        <li><strong>디자인</strong><span>저렴한 가격, 최고의 품질 <b>표지 디자인비 무료!</b> 속지는 원하는 내용대로 무료로 디자인해드립니다.</span></li>
        <li><strong>포장</strong><span>OPP 비닐포장은 무료입니다. 폴리백포장을 원하실 경우 택배비는 착불입니다.</span></li>
        <li><strong>세금</strong><span>세금계산서 발행 시 부가세 별도 / 배송비 지원</span></li>
      </ul>
      <p class="m-note-bank"><strong>입금 안내</strong> 디자인편집은 계약금 30,000원 입금확인 후 진행되며, 시안 확정 후 잔금 완납 후 인쇄작업이 진행됩니다. <b><?=$bank?></b></p>
    </div>
    <aside class="m-note-side">
      <div class="m-note-contact">
        <p class="m-note-contact-k">주문 접수 · 문의</p>
        <p class="m-note-contact-row"><span>이메일</span><a href="mailto:<?=$eemail?>"><?=$eemail?></a></p>
        <p class="m-note-contact-row"><span>전화</span><strong><?=$ttel?></strong></p>
        <p class="m-note-contact-help">이메일로 주문 내용을 보내주시면 더욱 접수가 빠릅니다. 기타 재질 및 사양은 문의 주시면 바로 견적내어 드립니다. 카카오톡 ID bimchi 친구 추가 후 문의하셔도 됩니다.</p>
      </div>
      <div class="m-note-card-pay">
        <img src="img/shinyongcard.jpg" alt="카드결제 가능" loading="lazy">
      </div>
      <div class="m-note-banker">
        <img src="<?=$banker_img?>" alt="이메일 · 계좌 안내" loading="lazy">
      </div>
    </aside>
  </section>

  <section class="m-note-price" id="shouceprice">
    <div class="m-note-sec-head">
      <div>
        <p class="m-sec-kicker">PRICE</p>
        <h2>홍보용 수첩 가격표</h2>
        <p class="m-sec-sub">표지 300g 아트지(단면코팅 포함) · 속지 80g 모조지 50매 기준입니다. 세금계산서 발행 시 부가세 별도, 배송비는 지원됩니다.</p>
      </div>
    </div>
    <div class="m-note-price-grid">
      <div class="m-note-price-card">
        <h3>48절 홍보용 수첩 (속지 50매)</h3>
        <div class="m-note-table-wrap">
          <table class="m-note-table m-shouce-table">
            <thead>
              <tr>
                <th rowspan="2">수량</th>
                <th colspan="2">속지 50매 포함</th>
                <th colspan="2">속지 10매 추가 시</th>
              </tr>
              <tr>
                <th>인쇄없음</th>
                <th>흑백인쇄</th>
                <th>인쇄없음</th>
                <th>흑백인쇄</th>
              </tr>
            </thead>
            <tbody>
<? foreach($shouce_price as $qty => $prices){ $GLOBALS['shouce_qty'] = $qty; ?>
              <tr>
                <th scope="row"><?=$qty?></th>
<? shouce_price_cell($prices[0], true); ?>
<? shouce_price_cell($prices[1], true); ?>
<? shouce_price_cell($prices[2]); ?>
<? shouce_price_cell($prices[3]); ?>
              </tr>
<? } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  <section class="m-note-banner" aria-label="홍보용 수첩 제작 안내">
    <div class="m-note-banner-copy">
      <p class="m-note-banner-kicker">PROMO NOTEBOOK</p>
      <p class="m-note-banner-title">표지 디자인 무료 <i>·</i> 속지 무료 디자인<br><span>배송비 무료</span></p>
    </div>
    <div class="m-note-banner-list">
      <p class="m-note-banner-items"><span>네이버</span><span>기업</span><span>학원</span><span>병원</span> 등 원하는 모든 홍보용 수첩 제작 가능</p>
      <p class="m-note-banner-note">기타 재질 및 사양은 문의 주시면 바로 견적내어 드립니다.</p>
    </div>
  </section>

  <section class="m-note-price" id="shoucesample">
    <div class="m-note-sec-head">
      <div>
        <p class="m-sec-kicker">SAMPLE</p>
        <h2>수첩 샘플</h2>
        <p class="m-sec-sub">실제 제작된 홍보용 수첩입니다. 이미지를 누르면 크게 볼 수 있습니다.</p>
      </div>
    </div>
    <div class="m-shouce-gallery">
<? for($i = 1; $i <= 21; $i++){ $n = sprintf('%03d', $i); if(!file_exists(__DIR__ . "/myimg/springshouce/spring_{$n}_s.jpg")) continue; ?>
      <a class="m-shouce-shot" href="myimg/springshouce/spring_<?=$n?>.jpg" rel="lightbox[shouce]"><img src="myimg/springshouce/spring_<?=$n?>_s.jpg" alt="홍보용 수첩 샘플 <?=$i?>" loading="lazy"></a>
<? } ?>
    </div>
  </section>
</div>

<? include_once "footer.php";?>
