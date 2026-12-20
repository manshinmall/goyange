<?php
/* 상품 상단 안내 배너 — 옛 GIF 배너를 현대적인 HTML/CSS 배너로 대체
   product_banner('키') 형태로 사용. 기존 스크립트 호환을 위해 숨은 <img name="img"> 유지 */
if (!function_exists('product_banner_data')) {
function product_banner_data() {
  static $d = null;
  if ($d !== null) return $d;
  $d = array(
    'proa_main_poster.gif' => array(
      'en' => 'POSTER', 'title' => '포스터',
      'lead' => '100g~300g 종이와 스노우지·아트지로 선명하게 인쇄하는 포스터',
      'points' => array('100g~300g 다양한 두께', '스노우지 · 아트지 재질', '빠른 출고', '저렴한 디자인 편집 비용'),
      'mono' => '포스터',
    ),
    'main_namecard_ilban.gif' => array(
      'en' => 'NAMECARD', 'title' => '일반명함',
      'lead' => '스노우화이트지에 인쇄 후 무광택 처리한 기본 명함',
      'points' => array('크기 86mm × 52mm', '스노우화이트지 + 무광택 처리', '코팅지: 구김·찢어짐·때가 적어 홍보용으로 인기', '비코팅지: 글씨와 인장을 찍을 수 있는 재질'),
      'img' => 'img/modern-real/namecard_banner_coating.jpg', 'big' => true,
    ),
    'namecard_chinese' => array(
      'en' => 'CHINESE NAMECARD', 'title' => '중국어명함',
      'lead' => '중국어 표기로 제작하는 명함',
      'points' => array('중국어로 상호 · 이름 · 직함 표기', '일반코팅 · 휘라레 · 누보 · 스타드림 · 팝셋 등 다양한 재질', '단면 · 양면 인쇄 선택'),
      'img' => 'img/modern-real/namecard_chinese_banner.png', 'big' => true, 'compat' => 'img/main_namecard_ilban.gif',
    ),
    'main_namecard_gopum.gif' => array(
      'en' => 'PREMIUM NAMECARD', 'title' => '고품격명함',
      'lead' => '일반명함보다 가로가 긴 고품격형 명함',
      'points' => array('고품격명함 90mm × 50mm', '코팅지: 구김·찢어짐·때가 적어 홍보용으로 인기', '비코팅지: 글씨와 인장을 찍을 수 있는 재질'),
      'img' => 'img/modern-real/namecard_banner_premium.jpg?v=4', 'big' => true, 'theme' => 'red',
      'mat' => array('name' => '스노우화이트지 250g · 코팅 / 비코팅', 'desc' => '차분한 무광 광택으로 잘 찢어지지 않으며, 도장과 필기를 원할 경우 비코팅으로 주문하시면 됩니다.'),
    ),
    'main_namecard_huilale.gif' => array(
      'en' => 'HUILALE NAMECARD', 'title' => '휘라레명함',
      'lead' => '미세한 격자 엠보싱이 있는 고급 수입지 명함',
      'points' => array('크기 90mm × 50mm', '미세한 격자무늬 엠보싱', '견고하고 고급스러움', '개인용 명함으로 가장 많이 사용'),
      'img' => 'img/modern-real/mat_linen.jpg',
      'matcls' => 'is-linen',
      'mat' => array('name' => '휘라레 (린넨커버) 216g', 'desc' => '잔잔한 십자 격자무늬 · 손끝에 닿는 단단한 촉감'),
    ),
    'main_namecard_nubo.gif' => array(
      'en' => 'NUBO NAMECARD', 'title' => '반누보명함',
      'lead' => '은은한 연미색 물결무늬의 고급 수입지',
      'points' => array('크기 90mm × 50mm', '연미색 표면에 잔잔한 물결무늬', '인쇄 시 색감이 좋음', '개인용 명함으로 가장 많이 사용'),
      'img' => 'img/modern-real/mat_cream.jpg',
      'matcls' => 'is-cream',
      'mat' => array('name' => '반누보 (누보지) 약 210g', 'desc' => '연한 미색 · 따뜻하고 부드러운 도화지 느낌의 종이 결이 특징이며 가장 많이 사용되는 수입지 명함 재질입니다.'),
    ),
    'main_namecard_starsilver.gif' => array(
      'en' => 'STAR DREAM NAMECARD', 'title' => '스타드림실버',
      'lead' => '진한 실버색에 펄을 더한 화려한 명함지',
      'points' => array('크기 90mm × 50mm', '진한 실버색에 펄 느낌', '빛을 받으면 화려하게 반짝임', '잔잔한 엠보싱과 조화'),
      'img' => 'img/modern-real/mat_silver.jpg',
      'matcls' => 'is-silver',
      'mat' => array('name' => '스타드림 실버 240g', 'desc' => '진한 은색 펄 · 빛을 받으면 은은하게 반짝임'),
    ),
    'main_namecard_popset.gif' => array(
      'en' => 'POPSET NAMECARD', 'title' => '팝셋화이트펄',
      'lead' => '보는 각도에 따라 색이 달라지는 사이버칼라 명함지',
      'points' => array('크기 90mm × 50mm', '평량 170g', '순백색 표면에 펄이 있어 빛에 반짝임', '금속 펄 처리된 세련되고 현대적인 용지', '보는 각도에 따라 색상이 다르게 보임'),
      'img' => 'img/modern-real/mat_pearl.jpg',
      'mat' => array('name' => '팝셋 화이트펄 170g', 'desc' => '순백 표면의 미세한 펄 · 각도에 따라 색이 달라짐'),
    ),
    'main_namecard_metalicsilver.gif' => array(
      'en' => 'METALLIC NAMECARD', 'title' => '메탈릭실버',
      'lead' => '은은한 은색 펄이 들어간 입체감 있는 용지',
      'points' => array('크기 90mm × 50mm', '은은한 은색에 펄이 들어 부드러운 느낌', '약간의 입체감', '고급스러움과 중후함'),
      'img' => 'img/modern-real/mat_silver.jpg',
      'matcls' => 'is-silver',
      'mat' => array('name' => '메탈릭 실버', 'desc' => '은은한 은색 펄 · 중후한 금속 느낌'),
    ),
    'main_namecard_yupo.gif' => array(
      'en' => 'YUPO NAMECARD', 'title' => '유포지명함',
      'lead' => '내구성과 내수성이 강한 얇은 명함',
      'points' => array('크기 90mm × 50mm', '순백색의 매끄러운 표면', '내구성 · 내수성이 강해 찢어지지 않음', '얇은 느낌의 제품'),
      'img' => 'img/modern-real/mat_yupo.jpg',
      'mat' => array('name' => '유포지 (합성지)', 'desc' => '매끄러운 순백 · 물과 찢김에 강한 재질'),
    ),
    'main_namecard_grace.gif' => array(
      'en' => 'GRACE NAMECARD', 'title' => '그레이스명함',
      'lead' => '무늬 없이 매끄러운 연미색 고급 수입지',
      'points' => array('크기 90mm × 50mm', '무늬 없고 매끄러운 표면', '우아하고 고상한 연미색', '선명하고 고급스러운 인쇄물에 적합'),
      'img' => 'img/modern-real/mat_cream.jpg',
      'matcls' => 'is-cream',
      'mat' => array('name' => '그레이스 209g', 'desc' => '무늬 없이 매끄러운 연미색 · 차분한 무광'),
    ),
    'main_namecard_cardwhite.gif' => array(
      'en' => 'CARD NAMECARD', 'title' => '카드명함 PP화이트',
      'lead' => '인쇄 원단에 인쇄하는 기본 카드명함',
      'points' => array('크기 86mm × 54mm', '인쇄 원단에 인쇄하는 기본 카드명함', '바탕이 흰색이라 다양한 인쇄 가능', '깨끗하고 단정한 느낌', '제작기간 2~3일'),
      'img' => 'img/modern-real/mat_white.jpg',
      'mat' => array('name' => 'PP 화이트 카드', 'desc' => '플라스틱처럼 단단하고 매끄러운 표면'),
    ),
    'main_namecard_epoxy.gif' => array(
      'en' => 'EPOXY NAMECARD', 'title' => '에폭시명함',
      'lead' => '엠보싱으로 투명한 입체감을 살린 명함',
      'points' => array('에폭엠보명함', '원하는 부분을 엠보싱 처리해 투명한 입체감', '재질 누보지 · 랑데뷰 210g', '출고일 매주 화요일'),
      'img' => 'img/modern-real/mat_cream.jpg',
      'matcls' => 'is-cream',
      'mat' => array('name' => '누보지 210g + 에폭시 코팅', 'desc' => '종이 결 위로 올라오는 투명한 입체감'),
    ),
    'main_namecard_touming.gif' => array(
      'en' => 'CLEAR NAMECARD', 'title' => '투명명함',
      'lead' => '뒷면이 비치는 특별한 느낌의 누드명함',
      'points' => array('재질이 투명해 단면 인쇄만 가능', '특별한 재질을 원할 때 추천', '재질 투명 PET 200마이크로', '출고 평균 4~5일 소요'),
      'img' => 'img/modern-real/mat_clear.jpg',
      'mat' => array('name' => '투명 PET 200마이크로', 'desc' => '뒤가 비치는 투명 재질 · 단면 인쇄 전용'),
    ),
    'jundan_100.gif' => array(
      'en' => 'FLYER', 'title' => '합판전단지',
      'lead' => '100g 아트지로 만드는 가장 기본적인 전단지',
      'points' => array('가장 많이 사용되는 전단지 재질', '100g 아트지', '표면에 광택 느낌'),
      'img' => 'img/modern-real/jundan.jpg',
    ),
    'jundan_dokpan.gif' => array(
      'en' => 'FLYER', 'title' => '독판전단지',
      'lead' => '합판전단지 외 다양한 재질로 단독 제작하는 전단지',
      'points' => array('100g 아트지 외 기타 재질', '종이 두께 마음대로 선택', '합판보다 높은 퀄리티', '단독 제작으로 가격은 조금 높음'),
      'img' => 'img/modern-real/jundan.jpg',
    ),
    'jundan_door.gif' => array(
      'en' => 'DOOR HANGER', 'title' => '문고리전단지',
      'lead' => '문고리에 걸어 홍보하는 전단지',
      'points' => array('다양한 칼선', '깔끔한 디자인', '빠른 배송', '시안 확인 후 입금'),
      'img' => 'img/modern-real/jundan.jpg',
    ),
    'jundan_moonebal.gif' => array(
      'en' => 'FLYER', 'title' => '문어발전단지',
      'lead' => '한 장에서 여러 갈래로 나뉘는 문어발전단지',
      'points' => array('다양한 칼선', '깔끔한 디자인', '빠른 배송', '시안 확인 후 입금'),
      'img' => 'img/modern-real/jundan.jpg',
    ),
    'leaflet.gif' => array(
      'en' => 'LEAFLET', 'title' => '리플렛',
      'lead' => '3단으로 접어 정보를 담는 리플렛',
      'points' => array('3단 접지 전단지', '각종 재질 인쇄 가능', '2단 · 4단 등 기타 사이즈는 견적문의', '납기 3박 4일'),
      'img' => 'img/modern-real/leaflet.jpg',
    ),
    'phamplet.gif' => array(
      'en' => 'CATALOG', 'title' => '팜플렛 (카다록)',
      'lead' => '최고급 종이로 만드는 고품격 카다록',
      'points' => array('최고급 종이를 사용한 고품격 디자인', '각종 사이즈 · 재질 인쇄 가능', '납기 3~4일'),
      'img' => 'img/modern-real/pamphlet.jpg',
    ),
    'bongtoo_small.gif' => array(
      'en' => 'ENVELOPE', 'title' => '소봉투',
      'lead' => '용도에 맞게 고르는 일반형 · 자켓형 소봉투',
      'points' => array('소봉투 (일반형)', '소봉투 (자켓형)'),
      'img' => 'img/modern-real/bongtoo_small.jpg',
    ),
    'bongtoo_big.gif' => array(
      'en' => 'ENVELOPE', 'title' => '대봉투',
      'lead' => '330 × 245mm 크기로 제작하는 대봉투',
      'points' => array('크기 330mm × 245mm', '디자인비 무료'),
      'img' => 'img/modern-real/bongtoo_big.jpg',
    ),
    'bongtoo_hakwon.gif' => array(
      'en' => 'SCHOOL ENVELOPE', 'title' => '학원용 회비봉투',
      'lead' => '학원 회비 납부에 맞춘 전용 봉투',
      'points' => array('크기 110mm × 205mm', '디자인비 무료'),
      'img' => 'img/modern-real/bongtoo_hakwon.jpg',
    ),
    'proa_main_coupon.gif' => array(
      'en' => 'COUPON', 'title' => '상품권 · 초대권 · 입장권',
      'lead' => '원하는 사이즈와 재질로 제작하는 상품권',
      'points' => array('사이즈 148 × 65mm (원하는 사이즈 제작 가능)', '코팅지 · 비코팅지 · 고급수입지 등 다양한 재질', '빠른 출고 1~2일'),
      'img' => 'img/modern-real/coupon.jpg', 'big' => true,
    ),
    'proa_main_holder.gif' => array(
      'en' => 'HOLDER FILE', 'title' => 'L자형 홀더화일 (A4)',
      'lead' => 'A4 서류를 담는 PP 홀더화일',
      'points' => array('재질 PP', '색상 투명 · 파랑 · 녹색 · 분홍 · 노랑', '디자인 편집비 무료', '5만원 이상 주문 시 택배비 무료'),
      'img' => 'img/modern-real/holder.jpg',
    ),
    'proa_main_memoji.gif' => array(
      'en' => 'MEMO PAD', 'title' => '메모지 (떡제본 메모지)',
      'lead' => '판촉물 · 사은품으로 인기 있는 떡메모지',
      'points' => array('재질 80g~120g 모조지', '출고 단위 100~200매 / 권'),
      'mono' => '메모지',
    ),
    'proa_main_magnet_car.gif' => array(
      'en' => 'CAR MAGNET', 'title' => '차량자석',
      'lead' => '차량에 붙였다 떼어 홍보하는 자석',
      'points' => array('차량에 탈부착 가능한 홍보용 자석', '저렴한 가격에 높은 광고 효과', '무료 디자인 편집', '빠른 출고'),
      'img' => 'img/modern-real/magnet.jpg',
    ),
    'main_hyunsoo.gif' => array(
      'en' => 'BANNER', 'title' => '현수막',
      'lead' => '저렴한 가격과 빠른 배송으로 제작하는 현수막',
      'points' => array('저렴한 가격', '빠른 배송', '다양한 현수막 제품', '시안 확인 후 입금'),
      'img' => 'img/modern-real/hyunsoo.jpg',
    ),
    'hyunsooji.gif' => array(
      'en' => 'POLE BANNER', 'title' => '전봇대 현수지',
      'lead' => '전봇대에 간편하게 설치하는 현수지',
      'points' => array('크기 53cm × 77cm', '재질 200g 아트지', '사다리 없이 간편 설치', '양면 코팅으로 비·눈에도 오래감', '1회 설치로 장시간 광고 효과', '디자인 · 배송료 무료'),
      'img' => 'img/modern-real/hyunsooji.jpg',
    ),
    'main_shoulder.gif' => array(
      'en' => 'SASH', 'title' => '어깨띠',
      'lead' => '행사 · 홍보에 두르는 어깨띠',
      'points' => array('현수막 재질 · 부직포 재질 중 선택', '최고급 재질 사용', '디자인 비용 무료', '산뜻한 디자인'),
      'mono' => '어깨띠',
    ),
    'proa_main_bookclip.jpg' => array(
      'en' => 'BOOKMARK', 'title' => '책갈피',
      'lead' => '저렴한 가격과 다양한 모양의 PP 책갈피',
      'points' => array('재질 PP 600마이크로', '제작수량 500개부터 가능', '출고기간 약 2~4일', '디자인 편집 무료'),
      'mono' => '책갈피',
    ),
    'proa_main_childrennote.gif' => array(
      'en' => 'KIDS NOTE', 'title' => '원아수첩',
      'lead' => '주문제작형 원아수첩',
      'points' => array('원하는 크기 · 사양으로 제작', '표지 및 속지에 상호 인쇄', '표지 · 속지 디자인 편집 무료'),
      'mono' => '원아수첩',
    ),
    'shouce.gif' => array(
      'en' => 'BROCHURE NOTE', 'title' => '홍보용 수첩',
      'lead' => '주문제작형 홍보용 수첩',
      'points' => array('표지 300아트 (단면코팅 포함)', '내지 80g 모조지 (흑백 인쇄)', '48절 외 다양한 크기 제작 가능', '상호 및 전화번호 인쇄', '산뜻한 표지 디자인 무료', '배송비 무료'),
      'img' => 'img/modern-real/shouce.jpg',
    ),
    'shouce_member.gif' => array(
      'en' => 'MEMBER NOTE', 'title' => '회원수첩',
      'lead' => '주문제작형 회원수첩',
      'points' => array('표지 200아트 (단면코팅 포함) 또는 인조가죽 (금박·먹박·불박)', '내지 70~80g 모조지 (흑백 인쇄)', '48절 외 다양한 크기 제작 가능', '원하는 속지 내용으로 제작', '배송비 무료'),
      'img' => 'img/modern-real/shouce_member.jpg',
    ),
    'springnote.gif' => array(
      'en' => 'SPRING NOTE', 'title' => '스프링 노트',
      'lead' => '주문제작형 스프링 노트',
      'points' => array('표지 300아트 (단면코팅 포함)', '내지 80g 모조지 (흑백 인쇄)', '16절 외 다양한 크기 제작 가능', '상호 및 전화번호 인쇄', '산뜻한 표지 디자인 무료', '배송비 무료'),
      'img' => 'img/modern-real/springnote.jpg',
    ),
    'sketchbook.gif' => array(
      'en' => 'SKETCHBOOK', 'title' => '스케치북',
      'lead' => '주문제작형 스케치북',
      'points' => array('표지 250/300아트 (단면코팅)', '내지 130g 도화지 13매 또는 170g 도화지 10매', '소량 제작 가능', '산뜻한 표지 디자인 무료', '배송비 무료'),
      'img' => 'img/modern-real/sketchbook.jpg',
    ),
    'magnet.gif' => array(
      'en' => 'PAPER MAGNET', 'title' => '종이자석',
      'lead' => '뒷면에 작은 자석을 붙인 홍보용 자석',
      'points' => array('뒷면에 작은 자석 부착', '코팅 처리로 내구성 뛰어남', '다양한 모양 · 사이즈 제작 가능', '빠른 납기'),
      'img' => 'img/modern-real/magnet.jpg',
    ),
    'magic_sticker.gif' => array(
      'en' => 'MAGIC STICKER', 'title' => '매직스티커',
      'lead' => '어디에나 붙고 흔적이 남지 않는 특수 스티커',
      'points' => array('스테인리스 · 나무 · 대리석 · 고무 · 유리 · 벽면 등 부착', '종이자석 · 자석스티커 · 칼라스티커 · 포스트잇 기능을 합친 제품', '환경에 무해해 법적 제한 없음', '흔적이 남지 않아 반복 사용 가능'),
      'img' => 'img/modern-real/magic_sticker.jpg',
    ),
    'ganyi.gif' => array(
      'en' => 'RECEIPT', 'title' => '간이영수증',
      'lead' => '업종에 맞게 제작하는 간이영수증',
      'points' => array('각 업종별 간이영수증 제작', '다양한 재질 · 색상 인쇄', '납기 2~3일'),
      'img' => 'img/modern-real/ncr.jpg',
    ),
    'sticker_banyuan.gif' => array(
      'en' => 'STICKER', 'title' => '반원스티커',
      'lead' => '반원 모양으로 재단된 스티커',
      'points' => array('반원 모양으로 재단', '라벨용 · 사무용 · 상품 패키지용으로 활용', '코팅 시 잘 구겨지지 않고 때가 묻지 않음'),
      'img' => 'img/sticker_banyuan_sticker.png', 'big' => true, 'wide' => true, 'compat' => 'img/sticker_banyuan.gif',
    ),
    'sticker_flower.gif' => array(
      'en' => 'STICKER', 'title' => '꽃모양스티커',
      'lead' => '꽃잎 모양으로 재단된 스티커',
      'points' => array('꽃잎 모양으로 재단', '라벨용 · 사무용 · 상품 패키지용으로 활용', '코팅 시 잘 구겨지지 않고 때가 묻지 않음'),
      'img' => 'img/sticker_flower_sticker.png', 'big' => true, 'wide' => true, 'compat' => 'img/sticker_flower.gif',
    ),
    'sticker_heart.gif' => array(
      'en' => 'STICKER', 'title' => '하트형스티커',
      'lead' => '하트 모양으로 재단된 스티커',
      'points' => array('하트 모양으로 재단', '라벨용 · 사무용 · 상품 패키지용으로 활용', '코팅 시 잘 구겨지지 않고 때가 묻지 않음'),
      'img' => 'img/sticker_heart_sticker.png', 'big' => true, 'wide' => true, 'compat' => 'img/sticker_heart.gif',
    ),
    'sticker_round.gif' => array(
      'en' => 'STICKER', 'title' => '귀돌이스티커',
      'lead' => '귀퉁이 부분이 둥글게 재단된 스티커',
      'points' => array('귀퉁이 부분이 둥글게 재단', '라벨용 · 사무용 · 상품 패키지용으로 활용', '코팅 시 잘 구겨지지 않고 때가 묻지 않음'),
      'img' => 'img/sticker_round_sticker.png', 'big' => true, 'wide' => true, 'compat' => 'img/sticker_round.gif',
    ),
    'sticker_star.gif' => array(
      'en' => 'STICKER', 'title' => '별모양스티커',
      'lead' => '별 모양으로 재단된 스티커',
      'points' => array('별 모양으로 재단', '라벨용 · 사무용 · 상품 패키지용으로 활용', '코팅 시 잘 구겨지지 않고 때가 묻지 않음'),
      'img' => 'img/sticker_star_sticker.png', 'big' => true, 'wide' => true, 'compat' => 'img/sticker_star.gif',
    ),
    'sticker_sagak.gif' => array(
      'en' => 'STICKER', 'title' => '사각형스티커',
      'lead' => '다양한 크기의 사각형 스티커',
      'points' => array('다양한 크기로 제작'),
      'img' => 'img/sticker_sagak_sticker.png', 'big' => true, 'wide' => true, 'compat' => 'img/sticker_sagak.gif',
    ),
    'sticker_tayuan.gif' => array(
      'en' => 'STICKER', 'title' => '타원형스티커',
      'lead' => '다양한 크기의 타원형 스티커',
      'points' => array('다양한 크기로 제작'),
      'img' => 'img/sticker_tayuan_sticker.png', 'big' => true, 'wide' => true, 'compat' => 'img/sticker_tayuan.gif',
    ),
    'sticker_yuan.gif' => array(
      'en' => 'STICKER', 'title' => '원형스티커',
      'lead' => '다양한 크기의 원형 스티커',
      'points' => array('다양한 크기로 제작'),
      'img' => 'img/sticker_yuan_sticker.png', 'big' => true, 'wide' => true, 'compat' => 'img/sticker_yuan.gif',
    ),
    'sticker_parking.gif' => array(
      'en' => 'PARKING STICKER', 'title' => '주차스티커',
      'lead' => '차량 주차 안내에 쓰는 투명 스티커',
      'points' => array('모양 사각형 · 원형 · 타원형', '앞면 투명 데드롱 · 뒷면 백색 후지', '접수 마감 월요일 / 출고일 수요일'),
      'img' => 'img/sticker_parking_sticker.png', 'big' => true, 'wide' => true, 'compat' => 'img/sticker_parking.gif',
    ),
    'sticker_touming.gif' => array(
      'en' => 'CLEAR STICKER', 'title' => '투명스티커',
      'lead' => '내부가 비쳐 보이는 투명 데드롱 스티커',
      'points' => array('내부가 보이는 투명 재질', '생활용품 · 모니터 등에 주로 사용', '광고용품 · 사은품 부착용으로 적합', '접착력이 뛰어난 데드롱지 사용'),
      'img' => 'img/sticker_touming_sticker.png', 'big' => true, 'wide' => true, 'compat' => 'img/sticker_touming.gif',
    ),
    'gift_calendar' => array(
      'en' => 'CALENDAR', 'title' => '달력 (캘린더)',
      'lead' => '다양한 사이즈와 원하는 디자인으로 제작하는 캘린더',
      'points' => array('다양한 사이즈 제작', '원하는 디자인으로 제작'),
      'img' => 'img/modern-real/calendar.jpg', 'compat' => 'img/calendar_2014.jpg',
    ),
    'gift_postit' => array(
      'en' => 'POST-IT', 'title' => '포스트잇',
      'lead' => '디자인 무료로 제작하는 홍보용 포스트잇',
      'points' => array('디자인 무료', '배송비 무료', '빠른 출고'),
      'img' => 'img/modern-real/postit.jpg', 'compat' => 'myimg/proa_banner_postit.gif',
    ),
    'gift_diary' => array(
      'en' => 'DIARY', 'title' => '다이어리',
      'lead' => '다양한 제품과 무료 배송으로 만나는 다이어리',
      'points' => array('다양한 제품', '배송비 무료', '빠른 출고'),
      'mono' => '다이어리', 'compat' => 'myimg/proa_banner_diary.gif',
    ),
    'gift_tissue' => array(
      'en' => 'WET TISSUE', 'title' => '홍보용 물티슈',
      'lead' => '디자인 무료로 제작하는 홍보용 물티슈',
      'points' => array('디자인 무료', '배송비 무료', '빠른 출고'),
      'img' => 'img/modern-real/tissue.jpg', 'compat' => 'myimg/proa_banner_tissue.gif',
    ),
    'gift_tissue_gak' => array(
      'en' => 'TISSUE BOX', 'title' => '홍보용 각티슈',
      'lead' => '디자인 무료로 제작하는 홍보용 각티슈',
      'points' => array('디자인 무료', '배송비 무료', '빠른 출고'),
      'img' => 'img/modern-real/tissue.jpg',
    ),
    'gift_buchae' => array(
      'en' => 'FAN', 'title' => '홍보용 부채',
      'lead' => '디자인 무료로 제작하는 홍보용 부채',
      'points' => array('디자인 무료', '배송비 무료', '빠른 출고'),
      'mono' => '부채', 'compat' => 'myimg/proa_banner_buchae.gif',
    ),
    'gift_banner' => array(
      'en' => 'BANNER', 'title' => '배너 (거치대)',
      'lead' => '행사 · 매장 홍보에 쓰는 거치대형 배너',
      'points' => array(),
      'img' => 'img/modern-real/banner.jpg',
    ),
    'gift_ja' => array(
      'en' => 'RULER · MEASURE', 'title' => '홍보용 자 / 줄자',
      'lead' => '판촉용 홍보 자와 줄자',
      'points' => array(),
      'mono' => '자 · 줄자',
    ),
    'gift_invitation' => array(
      'en' => 'INVITATION', 'title' => '청첩장',
      'lead' => '초대의 마음을 전하는 청첩장',
      'points' => array('디자인 무료', '배송비 무료', '빠른 출고'),
      'mono' => '청첩장',
    ),
  );
  return $d;
}
}

if (!function_exists('product_banner')) {
function product_banner($key, $compat = '') {
  $all = product_banner_data();
  if (isset($all[$key])) {
    $b = $all[$key];
  } else {
    $b = array('en' => 'PRINT', 'title' => $key, 'lead' => '', 'points' => array(), 'mono' => '인쇄');
  }
  $en = htmlspecialchars($b['en'], ENT_QUOTES, 'UTF-8');
  $title = htmlspecialchars($b['title'], ENT_QUOTES, 'UTF-8');
  $lead = isset($b['lead']) ? $b['lead'] : '';
  $points = isset($b['points']) ? $b['points'] : array();
  $img = isset($b['img']) ? $b['img'] : '';
  if ($compat === '' && isset($b['compat'])) $compat = $b['compat'];
  if ($compat === '' && preg_match('/\.(gif|jpe?g|png)$/i', $key)) $compat = 'img/' . $key;

  $mat = isset($b['mat']) ? $b['mat'] : null;
  $matcls = isset($b['matcls']) ? ' ' . $b['matcls'] : '';
  $theme = isset($b['theme']) ? $b['theme'] : '';
  $wide = !empty($b['wide']);
  $cls = 'm-pb' . (($mat !== null || !empty($b['big'])) ? ' m-pb-photo' : '') . ($wide ? ' m-pb-wide' : '') . ($theme !== '' ? ' m-pb-' . $theme : '');
  $out  = '<section class="' . $cls . '" aria-label="' . $title . ' 안내">';
  $out .= '<div class="m-pb-copy">';
  $out .= '<p class="m-pb-en">' . $en . '</p>';
  $out .= '<h2 class="m-pb-title">' . $title . '</h2>';
  if ($lead !== '') $out .= '<p class="m-pb-lead">' . htmlspecialchars($lead, ENT_QUOTES, 'UTF-8') . '</p>';
  if (!empty($points)) {
    $out .= '<ul class="m-pb-points">';
    foreach ($points as $p) $out .= '<li>' . htmlspecialchars($p, ENT_QUOTES, 'UTF-8') . '</li>';
    $out .= '</ul>';
  }
  $out .= '</div>';
  $out .= '<div class="m-pb-art" aria-hidden="true"><span class="m-pb-ring"></span>';
  if ($img !== '') {
    $out .= '<span class="m-pb-shot' . $matcls . '"><img src="' . htmlspecialchars($img, ENT_QUOTES, 'UTF-8') . '" alt=""></span>';
    if ($mat !== null) {
      $out .= '<span class="m-pb-mat"><span class="m-pb-mat-k">재질</span><strong>' . htmlspecialchars($mat['name'], ENT_QUOTES, 'UTF-8') . '</strong><span class="m-pb-mat-d">' . htmlspecialchars($mat['desc'], ENT_QUOTES, 'UTF-8') . '</span></span>';
    }
  } else {
    $mono = isset($b['mono']) ? $b['mono'] : $b['title'];
    $out .= '<span class="m-pb-shot m-pb-shot-mono"><strong>' . htmlspecialchars($mono, ENT_QUOTES, 'UTF-8') . '</strong><small>' . $en . '</small></span>';
  }
  $out .= '</div>';
  if ($compat !== '') {
    $out .= '<img name="img" src="' . htmlspecialchars($compat, ENT_QUOTES, 'UTF-8') . '" alt="" class="m-pb-compat" aria-hidden="true">';
  }
  $out .= '</section>';
  return $out;
}
}
