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
?>
<!DOCTYPE html>
<html lang="ko">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title><?=$site_name?> | 인쇄의 모든것</title>
 <link rel="stylesheet" href="css.css">
 <link rel="stylesheet" href="modern.css?v=20261212-subpage2">
 <script src="flash.js"></script>
 <script src="editor/wysiwyg.js"></script>
 <script>
function clean_id(){ if(document.login&&document.login.member_id) document.login.member_id.style.backgroundImage=""; }
function clean_pass(){ if(document.login&&document.login.pw1) document.login.pw1.style.backgroundImage=""; }
function na_preload_img(){}
 </script>
</head>
<body>
<header class="m-header">
  <div class="m-header-in">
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
    <div class="m-header-side">
      <span class="m-email">대표이메일: <?=$site_email?></span>
      <span class="m-utils">
        <a href="javascript:window.external.addFavorite('<?=$fav_url?>','<?=$site_name?>')">즐겨찾기</a>
        <a href="yakguan.php<?=$c?>">이용약관</a>
        <a href="cscenter.php<?=$c?>">고객센터</a>
        <a href="sitemap.php<?=$c?>">사이트맵</a>
      </span>
    </div>
  </div>
  <nav class="m-nav">
    <div class="m-nav-in">
      <a href="namecard.php?cata=namecard&chu1000=<?=$site?>">명함</a>
      <a href="jundan.php?cata=jundan&chu1000=<?=$site?>">전단지</a>
      <a href="poster.php?chu1000=<?=$site?>">포스터</a>
      <a href="sticker.php?cata=sticker&chu1000=<?=$site?>">스티커</a>
      <a href="bongtoo_small.php?chu1000=<?=$site?>">봉투</a>
      <a href="ncr.php?cata=ncr&chu1000=<?=$site?>">영수증(NCR)</a>
      <a href="note.php?cata=note&chu1000=<?=$site?>">학원노트</a>
      <a href="shouce.php?cata=shouce&chu1000=<?=$site?>">홍보용수첩</a>
      <a href="leaflet.php?chu1000=<?=$site?>">리플렛</a>
      <a href="coupon.php?chu1000=<?=$site?>">상품권/쿠폰</a>
      <a href="hyunsoo.php?chu1000=<?=$site?>">현수막</a>
    </div>
  </nav>
</header>
<? if($modern_main){ ?>
<div class="m-hero"><div class="m-hero-in">
  <p class="m-hero-kicker">믿고 맡길 수 있는 인쇄소</p>
  <h1>산뜻한 디자인, 빠른 출고, 저렴한 가격</h1>
  <p class="m-hero-sub">명함부터 전단지, 노트와 판촉물까지 한곳에서 주문하세요.</p>
  <div class="m-hero-cta">
    <a class="m-btn-solid" href="namecard.php?cata=namecard&chu1000=<?=$site?>">명함 주문하기</a>
    <a class="m-btn-ghost" href="cscenter.php<?=$c?>">고객센터</a>
  </div>
</div></div>
<? } ?>
<main class="m-wrap">
<? if($modern_main){ ?>
  <section class="m-content m-home">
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
