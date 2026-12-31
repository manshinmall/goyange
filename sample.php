<?php require_once __DIR__ . '/lib/compat.php'; require_once __DIR__ . '/sample_grid.php'; ?>
<?php
  if(!isset($start) || !$start) $start = 1;
  $cata = isset($cata) ? $cata : '';
  $cata_s = addslashes($cata);
  $search = isset($Search_Text) ? trim($Search_Text) : '';
  $site_chu = isset($chu1000) ? $chu1000 : '';

  // 명함은 재질 안내 이미지 14종을 한 페이지에 모두 표시 (페이지 나눔 없음)
  if ($cata === 'namecard') {
    $mats = sample_namecard_materials();
?>
<section class="m-sample-sec" id="sample">
  <div class="m-sample-head">
    <div>
      <p class="m-sec-kicker">NAMECARD MATERIAL</p>
      <h2 class="m-sample-title">명함 재질 샘플 <small>재질 안내 <?=count($mats)?>종</small></h2>
    </div>
    <div class="m-sample-tools">
<?php if (isset($_SESSION['member_id']) && $_SESSION['member_id'] == "bimchi") { ?>
      <a class="m-sample-admin" href="sample_write.php?cata=<?=htmlspecialchars($cata, ENT_QUOTES, 'UTF-8')?>">상품 입력</a>
<?php } ?>
    </div>
  </div>
  <div class="m-samples">
<?php
    foreach ($mats as $i => $m) {
      sample_card(array('no' => $i + 1, 'cata' => 'namecard', 'pum' => $m['name']), array('idx' => $i, 'href' => 'sample_view.php?mat=' . ($i + 1) . ($site_chu !== '' ? '&chu1000=' . urlencode($site_chu) : '')));
    }
?>
  </div>
</section>
<?php
    return;
  }

  // 전체 개수 구하기
  $query = "select count(*) from Go_sample where cata='$cata_s' ";
  if($search !== ''){
     $search_s = addslashes($search);
     $query .= " and (pum like '%$search_s%' or subject like '%$search_s%') ";
  }
  $result = mysql_query($query, $connect);
  $data = mysql_fetch_array($result);
  $total = $data[0];

  $pagenum = 12;
  $pages = ($total > 0) ? ceil($total / $pagenum) : 0;
  $s = $pagenum * ($start - 1);

  $query = "select * from Go_sample where cata='$cata_s' ";
  if($search !== ''){
     $query .= " and (pum like '%$search_s%' or subject like '%$search_s%') ";
  }
  $query .= " order by no desc";
  $query .= " limit $s, $pagenum";
  $result = mysql_query($query, $connect);
?>
<section class="m-sample-sec" id="sample">
  <div class="m-sample-head">
    <div>
      <p class="m-sec-kicker">SAMPLE GALLERY</p>
      <h2 class="m-sample-title">샘플보기 <small>실제 제작 사례 <?=number_format((float)$total)?>건</small></h2>
    </div>
    <div class="m-sample-tools">
<?php if (isset($_SESSION['member_id']) && $_SESSION['member_id'] == "bimchi") { ?>
      <a class="m-sample-admin" href="sample_write.php?cata=<?=htmlspecialchars($cata, ENT_QUOTES, 'UTF-8')?>">상품 입력</a>
<?php } ?>
      <?php sample_search_form($cata, $search, array('chu1000' => $site_chu)); ?>
    </div>
  </div>
  <?php sample_gallery_render($result, array()); ?>
  <?php sample_pager($start, $pages, array('cata' => $cata, 'Search_Text' => $search, 'chu1000' => $site_chu)); ?>
</section>
