<?php
// 전체메뉴(메가메뉴) 및 상단 메뉴 데이터
$m_groups = array(
  array(
    'title' => '명함 · 인쇄',
    'items' => array(
      array('명함', 'namecard.php?cata=namecard'),
      array('일반명함', 'namecard_ilban.php'),
      array('고품격명함', 'namecard_gopum.php'),
      array('휘라레명함', 'namecard_huilale.php'),
      array('누보지명함', 'namecard_nubo.php'),
      array('스타드림명함', 'namecard_stardream.php'),
      array('카드명함', 'namecard_card.php'),
      array('에폭시명함', 'namecard_epoxy.php'),
      array('중국어명함', 'namecard_chinese.php?cata=namecard_chinese'),
      array('전단지', 'jundan.php?cata=jundan'),
      array('포스터', 'poster.php'),
      array('리플렛', 'leaflet.php'),
      array('카다록', 'pamphlet.php'),
    ),
  ),
  array(
    'title' => '스티커 · 봉투 · 양식지',
    'items' => array(
      array('스티커', 'sticker.php?cata=sticker'),
      array('매직스티커', 'magic_sticker.php'),
      array('자석스티커', 'magnet.php?cata=magnet'),
      array('소봉투', 'bongtoo_small.php'),
      array('대봉투', 'bongtoo_big.php'),
      array('양식지 / NCR', 'ncr.php?cata=ncr'),
      array('떡메모지', 'memoji.php?cata=memoji'),
      array('상품권 / 쿠폰', 'coupon.php'),
      array('책갈피', 'bookclip.php?cata=bookclip'),
    ),
  ),
  array(
    'title' => '노트 · 수첩 · 달력',
    'items' => array(
      array('학원 홍보노트', 'note.php?cata=note'),
      array('홍보용 수첩', 'shouce.php?cata=shouce'),
      array('회원수첩', 'shouce_member.php?cata=shouce_member'),
      array('원아수첩', 'childrennote.php?cata=childrennote'),
      array('스프링노트', 'springnote.php?cata=springnote'),
      array('스케치북', 'sketchbook.php?cata=sketchbook'),
      array('홀더화일', 'holder.php'),
      array('달력', 'gift.php?cata=calendar'),
      array('포스트잇', 'gift.php?cata=postit'),
    ),
  ),
  array(
    'title' => '판촉물 · 현수막',
    'items' => array(
      array('현수막', 'hyunsoo.php'),
      array('불교/무속 탱화', 'thangka.php'),
      array('전봇대 현수지', 'hyunsooji.php'),
      array('어깨띠', 'shoulder.php'),
      array('배너 거치대', 'gift.php?cata=banner'),
      array('부채', 'gift.php?cata=buchae'),
      array('홍보용 물티슈', 'gift.php?cata=tissue'),
      array('홍보용 각티슈', 'gift.php?cata=tissue_gak'),
      array('홍보용 자 / 줄자', 'gift.php?cata=ja'),
      array('종이쇼핑백', 'shoppingbag.php'),
    ),
  ),
);

$m_gnb = array(
  array('name' => '명함', 'href' => 'namecard.php?cata=namecard', 'sub' => array(
    array('일반명함', 'namecard_ilban.php'),
    array('고품격명함', 'namecard_gopum.php'),
    array('휘라레명함', 'namecard_huilale.php'),
    array('누보지명함', 'namecard_nubo.php'),
    array('스타드림명함', 'namecard_stardream.php'),
    array('메탈릭명함', 'namecard_metalic.php'),
    array('카드명함', 'namecard_card.php'),
    array('에폭시명함', 'namecard_epoxy.php'),
    array('중국어명함', 'namecard_chinese.php?cata=namecard_chinese'),
  )),
  array('name' => '전단지', 'href' => 'jundan.php?cata=jundan', 'sub' => array(
    array('전단지 주문', 'jundan.php?cata=jundan'),
    array('샘플과 함께 주문', 'jundan_withsample.php'),
  )),
  array('name' => '포스터', 'href' => 'poster.php', 'sub' => array(
    array('포스터 주문', 'poster.php'),
  )),
  array('name' => '스티커', 'href' => 'sticker.php?cata=sticker', 'sub' => array(
    array('스티커', 'sticker.php?cata=sticker'),
    array('매직스티커', 'magic_sticker.php'),
    array('자석스티커', 'magnet.php?cata=magnet'),
  )),
  array('name' => '봉투', 'href' => 'bongtoo_small.php', 'sub' => array(
    array('소봉투', 'bongtoo_small.php'),
    array('대봉투', 'bongtoo_big.php'),
  )),
  array('name' => '양식지 / NCR', 'href' => 'ncr.php?cata=ncr', 'sub' => array(
    array('양식지 / NCR', 'ncr.php?cata=ncr'),
    array('떡메모지', 'memoji.php?cata=memoji'),
  )),
  array('name' => '노트', 'href' => 'note.php?cata=note', 'sub' => array(
    array('학원 홍보노트', 'note.php?cata=note'),
    array('스프링노트', 'springnote.php?cata=springnote'),
    array('스케치북', 'sketchbook.php?cata=sketchbook'),
    array('원아수첩', 'childrennote.php?cata=childrennote'),
  )),
  array('name' => '수첩', 'href' => 'shouce.php?cata=shouce', 'sub' => array(
    array('홍보용 수첩', 'shouce.php?cata=shouce'),
    array('회원수첩', 'shouce_member.php?cata=shouce_member'),
    array('홀더화일', 'holder.php'),
  )),
  array('name' => '리플렛', 'href' => 'leaflet.php', 'sub' => array(
    array('리플렛', 'leaflet.php'),
    array('카다록', 'pamphlet.php'),
  )),
  array('name' => '상품권 / 쿠폰', 'href' => 'coupon.php', 'sub' => array(
    array('상품권 / 쿠폰', 'coupon.php'),
    array('책갈피', 'bookclip.php?cata=bookclip'),
  )),
  array('name' => '현수막', 'href' => 'hyunsoo.php', 'sub' => array(
    array('현수막', 'hyunsoo.php'),
    array('불교/무속 탱화', 'thangka.php'),
    array('전봇대 현수지', 'hyunsooji.php'),
    array('어깨띠', 'shoulder.php'),
  )),
  array('name' => '불교/무속 탱화', 'href' => 'thangka.php', 'sub' => array(
    array('불교/무속 탱화', 'thangka.php'),
  )),
  array('name' => '판촉물', 'href' => 'gift.php?cata=calendar', 'sub' => array(
    array('달력', 'gift.php?cata=calendar'),
    array('포스트잇', 'gift.php?cata=postit'),
    array('부채', 'gift.php?cata=buchae'),
    array('홍보용 물티슈', 'gift.php?cata=tissue'),
    array('홍보용 각티슈', 'gift.php?cata=tissue_gak'),
    array('배너 거치대', 'gift.php?cata=banner'),
    array('종이쇼핑백', 'shoppingbag.php'),
  )),
);
