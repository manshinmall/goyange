<?php
if (!function_exists('sample_namecard_materials')) {
function sample_namecard_materials() {
  return array(
    array('name' => '일반명함 (코팅)', 'img' => 'img/modern-real/namecard_banner_coating.jpg', 'desc' => '가장 기본이 되는 코팅 명함지 · 깔끔하고 선명한 인쇄'),
    array('name' => '고급명함 (스노우화이트 250g)', 'img' => 'img/modern-real/namecard_banner_premium.jpg', 'desc' => '도톰한 스노우화이트지 250g · 차분한 무광 광택'),
    array('name' => '휘라레 216g', 'img' => 'img/modern-real/namecard_banner_huilale.jpg', 'desc' => '잔잔한 십자 격자무늬 · 손끝에 닿는 단단한 촉감'),
    array('name' => '반누보 210g', 'img' => 'img/modern-real/namecard_banner_nubo.jpg', 'desc' => '연한 미색 · 따뜻하고 부드러운 도화지 느낌의 수입지'),
    array('name' => '스타드림 화이트 240g', 'img' => 'img/modern-real/namecard_banner_starwhite.jpg', 'desc' => '순백의 진주빛 펄 · 반짝이는 화이트 광택'),
    array('name' => '스타드림 실버 240g', 'img' => 'img/modern-real/namecard_banner_starsilver.jpg', 'desc' => '세련된 은빛 펄 · 눈부신 메탈릭 광택'),
    array('name' => '스타드림 골드 240g', 'img' => 'img/modern-real/namecard_banner_stargold.jpg', 'desc' => '화려한 금빛 펄 · 눈부신 광택'),
    array('name' => '팝셋 화이트펄 170g', 'img' => 'img/modern-real/namecard_banner_popset.jpg', 'desc' => '순백 표면의 미세한 펄 · 각도에 따라 색이 달라짐'),
    array('name' => '메탈릭 실버', 'img' => 'img/modern-samples/namecard_mat_metalic.jpg', 'desc' => '은은한 은색 펄 · 중후한 금속 느낌'),
    array('name' => '유포지 (합성지)', 'img' => 'img/modern-real/namecard_banner_yupo.jpg', 'desc' => '매끄러운 순백 · 물과 찢김에 강한 재질'),
    array('name' => '그레이스 209g', 'img' => 'img/modern-samples/namecard_mat_grace.jpg', 'desc' => '무늬 없이 매끄러운 연미색 · 차분한 무광'),
    array('name' => '카드명함 (PP 화이트)', 'img' => 'img/modern-samples/namecard_mat_card.jpg', 'desc' => '플라스틱처럼 단단하고 매끄러운 표면'),
    array('name' => '에폭시명함', 'img' => 'img/modern-real/namecard_banner_epoxy.jpg', 'desc' => '누보지 210g + 에폭시 코팅 · 투명한 입체감'),
    array('name' => '투명명함 (PET 200마이크로)', 'img' => 'img/modern-real/namecard_banner_touming.jpg', 'desc' => '뒤가 비치는 투명 재질 · 단면 인쇄 전용'),
  );
}
}

if (!function_exists('sample_namecard_material')) {
function sample_namecard_material($idx = null, $no = 0) {
  $m = sample_namecard_materials();
  $c = count($m);
  $n = ($idx !== null && $idx !== '') ? (int)$idx : ((int)$no - 1);
  $n = (($n % $c) + $c) % $c;
  return $m[$n];
}
}

if (!function_exists('sample_local_src')) {
function sample_local_src($data, $dir = 'upfile', $idx = null) {
  // 명함 샘플: 재질을 설명하는 이미지 14종을 돌아가며 표시
  if ($dir === 'upfile' && isset($data['cata']) && $data['cata'] === 'namecard') {
    $no = isset($data['no']) ? (int)$data['no'] : 0;
    $m = sample_namecard_material($idx, $no);
    if (is_file(__DIR__ . '/' . $m['img'])) {
      return $m['img'] . '?v=' . filemtime(__DIR__ . '/' . $m['img']);
    }
  }
  $up = isset($data['upfile']) ? trim($data['upfile']) : '';
  $lk = isset($data['link']) ? trim($data['link']) : '';
  if ($up !== '' && strpos($up, '/') === false && is_file(__DIR__ . '/' . $dir . '/' . $up)) return $dir . '/' . $up;
  if ($lk !== '' && preg_match('#^(?:https?://)?bimchi\.woweb\.net/goprint/(.+)$#i', $lk, $m)) {
     $rel = trim($m[1]);
     if (is_file(__DIR__ . '/' . $rel)) return $rel;
  }
  return '';
}
}
