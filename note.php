<?php include_once "header_note.php"; ?>
<?php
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
      $eemail = "01075881808@hanmail.net";
      $bank = "국민은행 625-21-0410-098 김정호";
      $banker_img = "myimg/proa_note_emailbanker.gif";
   }

  $note_price_32 = array(
    '200권'  => array(210000, 240000, 228000, 252000, 240000, 264000),
    '300권'  => array(276000, 312000, 300000, 336000, 312000, 348000),
    '500권'  => array(360000, 396000, 372000, 420000, 384000, 444000),
    '1000권' => array(444000, 504000, 468000, 540000, 492000, 576000),
    '2000권' => array(648000, 756000, 708000, 852000, 756000, 912000),
    '3000권' => array(888000, 1044000, 972000, 1152000, 1044000, 1272000),
    '4000권' => array(1140000, 1344000, 1248000, 1524000, 1356000, 1644000),
    '5000권' => array(1340500, 1680000, 1560000, 1908000, 1716000, 2124000),
  );
  $note_price_32_pm = array(
    '200권'  => array(246000, 276000, 264000, 288000, 276000, 300000),
    '300권'  => array(324000, 360000, 342000, 396000, 360000, 408000),
    '500권'  => array(408000, 468000, 420000, 504000, 444000, 528000),
    '1000권' => array(492000, 564000, 516000, 624000, 552000, 660000),
    '2000권' => array(708000, 840000, 780000, 924000, 840000, 1020000),
    '3000권' => array(936000, 1152000, 1032000, 1272000, 1128000, 1380000),
    '4000권' => array(1152000, 1392000, 1284000, 1560000, 1404000, 1740000),
    '5000권' => array(1376500, 1716000, 1596000, 1944000, 1752000, 2160000),
  );
  $note_price_64 = array(
    '200권'  => array(252000, 282000, 270000, 306000, 283000, 324000),
    '300권'  => array(336000, 372000, 360000, 408000, 396000, 480000),
    '500권'  => array(420000, 480000, 444000, 528000, 528000, 648000),
    '1000권' => array(576000, 684000, 636000, 768000, 720000, 888000),
    '2000권' => array(924000, 1128000, 1032000, 1284000, 1308000, 1668000),
    '3000권' => array(1296000, 1584000, 1452000, 1824000, 1848000, 2352000),
    '4000권' => array(1680000, 2076000, 1896000, 2328000, 2376000, 3060000),
    '5000권' => array(2184000, 2712000, 2496000, 3180000, 2976000, 3804000),
  );
  $note_price_64_pm = array(
    '200권'  => array(288000, 330000, 306000, 342000, 307000, 360000),
    '300권'  => array(396000, 456000, 420000, 492000, 450000, 540000),
    '500권'  => array(504000, 588000, 540000, 648000, 600000, 732000),
    '1000권' => array(648000, 780000, 720000, 900000, 816000, 1020000),
    '2000권' => array(1032000, 1260000, 1152000, 1464000, 1344000, 1704000),
    '3000권' => array(1404000, 1740000, 1596000, 2028000, 1884000, 2388000),
    '4000권' => array(1788000, 2220000, 1920000, 2604000, 2412000, 3096000),
    '5000권' => array(2220000, 2748000, 2532000, 3216000, 3012000, 3840000),
  );

  function note_price_table($rows, $groups){
?>
  <div class="m-note-table-wrap">
    <table class="m-note-table">
      <thead>
        <tr>
          <th rowspan="2">수량</th>
<?php foreach($groups as $g){ ?>
          <th colspan="2">속지 <?=$g?></th>
<?php } ?>
        </tr>
        <tr>
<?php foreach($groups as $g){ ?>
          <th>무지노트</th>
          <th>속지흑백인쇄</th>
<?php } ?>
        </tr>
      </thead>
      <tbody>
<?php foreach($rows as $qty => $prices){ ?>
        <tr>
          <th scope="row"><?=$qty?></th>
<?php foreach($prices as $p){ ?>
          <td><?=number_format((float)$p)?></td>
<?php } ?>
        </tr>
<?php } ?>
      </tbody>
    </table>
  </div>
<?php } ?>

<div class="m-note">
  <section class="m-note-hero">
    <div class="m-note-hero-copy">
      <p class="m-note-kicker">SCHOOL NOTE</p>
      <h1>학생 손에 오래 남는<br>학원 홍보용 노트</h1>
      <p class="m-note-lead">표지와 속지 디자인을 무료로 맞춰드립니다. 200권부터 주문할 수 있고, 평균 4~7일이면 출고됩니다.</p>
      <ul class="m-note-chips">
        <li>디자인비 무료</li>
        <li>속지 무료 디자인</li>
        <li>표지 양면 무광코팅 무료</li>
        <li>출고 4~7일</li>
      </ul>
      <div class="m-note-cta">
        <a class="m-note-btn-main" href="#noteprice">노트 가격표 보기</a>
        <a class="m-note-btn-ghost" href="#notesample">표지 샘플보기</a>
        <a class="m-note-btn-ghost" href="#sokji">속지 샘플보기</a>
      </div>
    </div>
    <div class="m-note-hero-shot">
      <img src="img/proa_note2_01.gif" alt="홍보용 노트 안내">
    </div>
  </section>

  <section class="m-note-gallery" aria-label="홍보용 노트 제작 사례">
<?php for($i = 1; $i <= 5; $i++){ $n = sprintf('%02d', $i); ?>
    <span class="m-note-shot"><img src="myimg/proa_note_samplebanner_<?=$n?>.jpg" alt="홍보용 노트 제작 사례 <?=$i?>" loading="lazy"></span>
<?php } ?>
  </section>

  <section class="m-note-info">
    <div class="m-note-card">
      <h2>상품 안내</h2>
      <ul class="m-note-specs">
        <li><strong>사이즈</strong><span>[16절노트] 속지 32 · 40 · 48 · 64 · 80 · 100페이지</span></li>
        <li><strong>표지</strong><span>200g 아트지</span></li>
        <li><strong>속지</strong><span>80g 모조지</span></li>
        <li><strong>제본</strong><span>최고급 무선제본</span></li>
        <li><strong>표지 인쇄</strong><span>기본으로 바깥면 1/4면만 칼라인쇄됩니다. 표지 안쪽면 3, 4면 인쇄 시 추가비용이 발생합니다.</span></li>
        <li><strong>코팅</strong><span>1천부까지는 표지 양면 무광코팅을 무료로 해드립니다. (코팅 과정에서 몇 십 부 정도 손실이 생길 수 있습니다.)</span></li>
        <li><strong>디자인</strong><span>저렴한 가격, 최고의 품질 <b>디자인비 무료!</b> 속지는 원하는 내용대로 무료로 디자인해드립니다.</span></li>
      </ul>
      <p class="m-note-bank"><strong>입금 안내</strong> 디자인편집은 계약금 30,000원 입금확인 후 진행되며, 시안 확정 후 잔금 완납 후 인쇄작업이 진행됩니다. <b><?=$bank?></b></p>
    </div>
    <aside class="m-note-side">
      <div class="m-note-contact">
        <p class="m-note-contact-k">주문 접수 · 문의</p>
        <p class="m-note-contact-row"><span>이메일</span><a href="mailto:<?=$eemail?>"><?=$eemail?></a></p>
        <p class="m-note-contact-row"><span>전화</span><strong><?=$ttel?></strong></p>
        <p class="m-note-contact-help">이메일로 주문 내용을 보내주시면 더욱 접수가 빠릅니다. 기타 재질 및 사양은 문의 주시면 바로 견적내어 드립니다.</p>
      </div>
      <div class="m-note-card-pay">
        <img src="img/shinyongcard.jpg" alt="카드결제 가능" loading="lazy">
      </div>
      <div class="m-note-banker">
        <img src="<?=$banker_img?>" alt="이메일 · 계좌 안내" loading="lazy">
      </div>
    </aside>
  </section>

  <section class="m-note-price" id="noteprice">
    <div class="m-note-sec-head">
      <div>
        <p class="m-sec-kicker">PRICE</p>
        <h2>16절 노트 가격표</h2>
        <p class="m-sec-sub">수량은 권 단위입니다. 세금계산서 발행 시 부가세 별도, 배송비 별도입니다.</p>
      </div>
    </div>
    <div class="m-note-price-grid">
      <div class="m-note-price-card">
        <h3>속지 32 · 40 · 48페이지</h3>
<?php if($_SESSION['chu1000'] == "printmong" || $_SESSION['chu1000'] == "hunminprint"){
        note_price_table($note_price_32_pm, array('32페이지', '40페이지', '48페이지'));
      } else {
        note_price_table($note_price_32, array('32페이지', '40페이지', '48페이지'));
      } ?>
      </div>
      <div class="m-note-price-card">
        <h3>속지 64 · 80 · 100페이지</h3>
<?php if($_SESSION['chu1000'] == "printmong" || $_SESSION['chu1000'] == "hunminprint"){
        note_price_table($note_price_64_pm, array('64페이지', '80페이지', '100페이지'));
      } else {
        note_price_table($note_price_64, array('64페이지', '80페이지', '100페이지'));
      } ?>
      </div>
    </div>
  </section>

  <section class="m-note-banner" aria-label="빠른 출고, 산뜻한 디자인, 하자 시 100% 책임">
    <div class="m-note-banner-copy">
      <p class="m-note-banner-kicker">NOTE PRINTING</p>
      <p class="m-note-banner-title">빠른 출고 <i>·</i> 산뜻한 디자인<br><span>하자 시 100% 책임</span></p>
    </div>
    <div class="m-note-banner-list">
      <p class="m-note-banner-items"><span>알림장</span><span>줄노트</span><span>오답노트</span><span>무지노트</span> 등 원하는 모든 노트제작 가능</p>
      <p class="m-note-banner-note">출고일 최대한 맞춰드립니다.</p>
    </div>
  </section>

<?php include "sample_note.php"; ?>
<?php include "sample_note_sokji.php"; ?>
</div>

<?php include_once "footer.php"; ?>
