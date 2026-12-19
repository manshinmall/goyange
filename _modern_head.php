<? Header('P3P: CP="NOI CURa ADMa DEVa TAIa OUR DELa BUS IND PHY ONL UNI COM NAV INT DEM PRE"'); ?>
<?
@session_save_path('/home/bimchi/www/tmp');
@session_cache_limiter('nocache, must_revalidate');
@session_cache_expire('1440');
@session_start();
   include "lib/func.php";
   $connect = dbconn();
 if($chu1000) {
session_register("chu1000");
   }
   $query = "select * from Go_member where member_id = '$member_id' ";
   $result = mysql_query($query, $connect);
   $data = mysql_fetch_array($result);

   $site = isset($_SESSION['chu1000']) ? $_SESSION['chu1000'] : '';
   if($site == "printmong"){
     $site_name = "프린트몽"; $site_email = "printmong@daum.net"; $site_order_email = "printmong@hanmail.net";
     $site_tel = "010-4147-5796"; $fav_url = "http://www.printmong.co.kr";
   } else if($site == "hunminprint"){
     $site_name = "훈민인쇄"; $site_email = "ahn4462@naver.com"; $site_order_email = "ahn4462@naver.com";
     $site_tel = "010-9782-2378"; $fav_url = "http://www.hunminprint.co.kr";
   } else {
     $site = "bimchi";
     $site_name = "고양이인쇄소"; $site_email = "01075881808@daum.net"; $site_order_email = "01075881808@hanmail.net";
     $site_tel = "070-8729-4482 / 010-7588-1808"; $fav_url = "http://www.goyang-e.com";
   }
   $c = "?chu1000=" . urlencode($site);
   include __DIR__ . "/modern_menu.php";
   $mk = function($path) use ($site) {
     return $path . (strpos($path, '?') === false ? '?' : '&') . 'chu1000=' . urlencode($site);
   };
?>
<!DOCTYPE html>
<html lang="ko">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title><?=$site_name?> | 인쇄의 모든것</title>
 <link rel="icon" type="image/png" href="img/modern/logo-cat.png">
 <link rel="stylesheet" href="css.css">
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.css">
 <link rel="stylesheet" href="modern.css?v=20261219-samples2">
 <script src="flash.js"></script>
 <script src="editor/wysiwyg.js"></script>
 <script>
function clean_id(){ if(document.login&&document.login.member_id) document.login.member_id.style.backgroundImage=""; }
function clean_pass(){ if(document.login&&document.login.pw1) document.login.pw1.style.backgroundImage=""; }
function na_preload_img(){}
 </script>
</head>
<body>
<a class="m-skip" href="#m-main">본문 바로가기</a>
<header class="m-header">
  <div class="m-topbar">
    <div class="m-topbar-in">
      <div class="m-topbar-left">
        <strong><?=$site_name?></strong>
        <span class="m-topbar-dot"></span>
        <span>인쇄의 모든 것 · GOYANG PRINT</span>
      </div>
      <div class="m-topbar-right">
        <a href="login.php<?=$c?>">로그인</a>
        <a href="join.php<?=$c?>">회원가입</a>
        <a href="baguni.php<?=$c?>">장바구니</a>
        <a href="myorderlist.php<?=$c?>">주문조회</a>
        <a href="estimate_list.php<?=$c?>">견적문의</a>
        <a href="faq.php<?=$c?>">고객센터</a>
        <a href="sitemap.php<?=$c?>">사이트맵</a>
      </div>
    </div>
  </div>
  <div class="m-head">
    <div class="m-head-in">
      <a class="m-logo" href="main.htm<?=$c?>" onfocus="this.blur()">
<? if($site == "printmong"){ ?>
        <img src="img/top_logo_printmong.gif" width="170" height="78" alt="프린트몽">
<? } else if($site == "hunminprint"){ ?>
        <img src="img/top_logo_hunminprint.gif" width="170" height="78" alt="훈민인쇄">
<? } else { ?>
        <img src="img/modern/logo-cat.png" width="52" height="56" alt="고양이인쇄소 고양이 로고">
        <span class="m-logo-txt"><strong>고양이인쇄소</strong><small>인쇄의 모든 것 · GOYANG PRINT</small></span>
<? } ?>
      </a>
      <div class="m-head-info">
        <span class="m-head-badge">당일 출고</span>
        <span class="m-head-info-txt">평일 오전 11:50까지 결제 완료 시 당일 출고</span>
      </div>
      <div class="m-head-right">
        <div class="m-head-tel"><small>고객상담 전화</small><strong><?=$site_tel?></strong></div>
        <a class="m-btn-outline" href="estimate_list.php<?=$c?>">견적 문의</a>
        <a class="m-btn-dark" href="namecard.php?cata=namecard&chu1000=<?=$site?>">명함 주문</a>
      </div>
    </div>
  </div>
  <nav class="m-gnb" aria-label="주메뉴">
    <div class="m-gnb-in">
      <div class="m-allmenu">
        <button type="button" class="m-allmenu-btn" id="mAllBtn" aria-expanded="false" aria-controls="mMega">
          <span class="m-burger" aria-hidden="true"><i></i><i></i><i></i></span>전체메뉴
        </button>
        <div class="m-mega" id="mMega">
          <div class="m-mega-in">
            <div class="m-mega-head">
              <strong>전체상품</strong>
              <span>명함부터 판촉물까지, 필요한 인쇄물을 한곳에서 찾아보세요.</span>
            </div>
            <div class="m-mega-cols">
<? foreach($m_groups as $g){ ?>
              <div class="m-mega-col">
                <h3><?=$g['title']?></h3>
                <ul>
<? foreach($g['items'] as $it){ ?>
                  <li><a href="<?=$mk($it[1])?>"><?=$it[0]?></a></li>
<? } ?>
                </ul>
              </div>
<? } ?>
            </div>
          </div>
        </div>
      </div>
      <ul class="m-gnb-list">
<? foreach($m_gnb as $g){ ?>
        <li>
          <a href="<?=$mk($g['href'])?>"><?=$g['name']?></a>
<? if(!empty($g['sub'])){ ?>
          <div class="m-drop">
            <ul>
<? foreach($g['sub'] as $it){ ?>
              <li><a href="<?=$mk($it[1])?>"><?=$it[0]?></a></li>
<? } ?>
            </ul>
          </div>
<? } ?>
        </li>
<? } ?>
      </ul>
      <div class="m-gnb-side">
        <a href="sample.php<?=$c?>">샘플보기</a>
        <a href="cscenter.php<?=$c?>">고객센터</a>
      </div>
    </div>
  </nav>
</header>
<script>
(function(){
  var btn = document.getElementById('mAllBtn');
  var mega = document.getElementById('mMega');
  if(!btn || !mega) return;
  function setOpen(open){
    mega.classList.toggle('open', open);
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.classList.toggle('m-mega-open', open);
  }
  btn.addEventListener('click', function(e){
    e.stopPropagation();
    setOpen(!mega.classList.contains('open'));
  });
  document.addEventListener('click', function(e){
    if(mega.classList.contains('open') && !mega.contains(e.target) && e.target !== btn) setOpen(false);
  });
  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape') setOpen(false);
  });
})();
</script>
<? if($modern_main){ ?>
<section class="m-hero">
  <div class="m-hero-in">
    <div class="m-hero-copy">
      <p class="m-hero-kicker"><span>명함</span><span>전단지</span><span>스티커</span><span>노트 · 수첩</span><span>현수막</span></p>
      <h1>오늘 주문, 오늘 출고<br>인쇄의 모든 것을 한곳에서</h1>
      <p class="m-hero-sub">명함부터 전단지, 봉투, 노트, 판촉물까지. 고양이인쇄소가 디자인 상담부터 출고까지 빠르고 정확하게 도와드립니다.</p>
      <div class="m-hero-cta">
        <a class="m-btn-white" href="namecard.php?cata=namecard&chu1000=<?=$site?>">명함 주문하기</a>
        <a class="m-btn-ghost" href="sample.php<?=$c?>">샘플 보기</a>
      </div>
      <ul class="m-hero-stats">
        <li><strong>당일 출고</strong><span>평일 오전 11:50까지 결제</span></li>
        <li><strong>30+ 품목</strong><span>명함 · 전단 · 노트 · 판촉물</span></li>
        <li><strong>1:1 상담</strong><span><?=$site_tel?></span></li>
      </ul>
    </div>
    <div class="m-hero-visual" aria-hidden="true">
      <span class="m-hero-ring"></span>
      <div class="m-hero-card m-hero-card-a"><img src="img/modern-real/namecard.jpg" alt=""></div>
      <div class="m-hero-card m-hero-card-b"><img src="img/modern-real/note.jpg" alt=""></div>
      <div class="m-hero-card m-hero-card-c"><img src="img/modern-real/jundan.jpg" alt=""></div>
    </div>
  </div>
</section>
<? } ?>
<main class="m-wrap" id="m-main">
<? if($modern_main){ ?>
  <div class="m-content m-home">
<? } else { ?>
  <aside class="m-side">
    <div class="m-card m-notice">
      <p>저희 인쇄소는 개인정보보호법에 의거하여 어떠한 개인정보도 웹상에서 제공받지 않으며, 필요한 개인정보는 대표이메일로 제공받습니다.</p>
    </div>
    <nav class="m-card m-cat">
      <h2>인쇄주문관련<br>자주묻는질문</h2>
      <a href="faq.php<?=$c?>">자주묻는질문</a>
      <a href="namecard.php?cata=namecard&chu1000=<?=$site?>">명함</a>
      <a href="namecard_chinese.php?cata=namecard_chinese&chu1000=<?=$site?>">중국어명함</a>
      <a href="jundan.php?cata=jundan&chu1000=<?=$site?>">전단지</a>
      <a href="poster.php?chu1000=<?=$site?>">포스터</a>
      <a href="bongtoo_small.php?chu1000=<?=$site?>">소봉투</a>
      <a href="bongtoo_big.php?chu1000=<?=$site?>">대봉투</a>
      <a href="bongtoo_hakwon.php?chu1000=<?=$site?>">(학원)회비봉투</a>
      <a href="sticker.php?cata=sticker&chu1000=<?=$site?>">스티커</a>
      <a href="ncr.php?cata=ncr&chu1000=<?=$site?>">영수증(NCR)</a>
      <a href="memoji.php?cata=memoji&chu1000=<?=$site?>">떡메모지</a>
      <a href="pamphlet.php?chu1000=<?=$site?>">카다록</a>
      <a href="leaflet.php?chu1000=<?=$site?>">리플렛</a>
      <a href="magnet.php?cata=magnet&chu1000=<?=$site?>">자석스티커</a>
      <a href="magic_sticker.php?chu1000=<?=$site?>">매직스티커</a>
      <a href="hyunsoo.php?chu1000=<?=$site?>">현수막</a>
      <a href="note.php?cata=note&chu1000=<?=$site?>">학원노트</a>
      <a href="shouce.php?cata=shouce&chu1000=<?=$site?>">홍보용수첩</a>
      <a href="shouce_member.php?cata=shouce_member&chu1000=<?=$site?>">회원수첩</a>
      <a href="childrennote.php?cata=childrennote&chu1000=<?=$site?>">원아수첩</a>
      <a href="springnote.php?cata=springnote&chu1000=<?=$site?>">스프링노트</a>
      <a href="sketchbook.php?cata=sketchbook&chu1000=<?=$site?>">스케치북</a>
      <a href="gift.php?cata=calendar&chu1000=<?=$site?>">달력(캘린더)</a>
      <a href="holder.php?chu1000=<?=$site?>">홀더화일</a>
      <a href="gift.php?cata=buchae&chu1000=<?=$site?>">부채</a>
      <a href="hyunsooji.php?chu1000=<?=$site?>">전봇대현수지</a>
      <a href="shoulder.php?chu1000=<?=$site?>">어깨띠</a>
      <a href="gift.php?cata=postit&chu1000=<?=$site?>">포스트잇</a>
      <a href="bookclip.php?cata=bookclip&chu1000=<?=$site?>">책갈피</a>
      <a href="gift.php?cata=ja&chu1000=<?=$site?>">홍보용자/줄자</a>
      <a href="gift.php?cata=tissue&chu1000=<?=$site?>">홍보용 물티슈</a>
      <a href="gift.php?cata=tissue_gak&chu1000=<?=$site?>">홍보용 각티슈</a>
      <a href="shoppingbag.php?chu1000=<?=$site?>">종이쇼핑백</a>
    </nav>
    <div class="m-card m-cs">
<? if($site == "printmong"){ ?>
      <img src="img/left_cscenter_01_printmong.gif" alt="고객센터">
<? } else if($site == "hunminprint"){ ?>
      <img src="img/left_cscenter_01_hunminprint.gif" alt="고객센터">
<? } else { ?>
      <img src="img/left_cscenter_01.gif" alt="고객센터">
<? } ?>
      <p><img src="img/proa_header_shinyongcard.gif" alt="신용카드 결제 가능"></p>
    </div>
  </aside>
  <section class="m-content">
<? } ?>
