<?php require_once __DIR__ . '/lib/compat.php'; require_once __DIR__ . '/sample_grid.php'; ?>
<?php
  if(!isset($start) || !$start) $start = 1;
  $scata = 'hyunsoo';
  $search = isset($Search_Text) ? trim($Search_Text) : '';
  $site_chu = isset($chu1000) ? $chu1000 : '';

  // 전체 개수 구하기
  $query = "select count(*) from Go_sample where cata='$scata' ";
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

  $query = "select * from Go_sample where cata='$scata' ";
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
      <h2 class="m-sample-title">현수막 샘플보기 <small>실제 제작 사례 <?=number_format((float)$total)?>건</small></h2>
    </div>
    <div class="m-sample-tools">
<?php if (isset($_SESSION['member_id']) && ($_SESSION['member_id'] == "bimchi" || $_SESSION['member_id'] == "chandjs")) { ?>
      <a class="m-sample-admin" href="sample_write.php?cata=hyunsoo">현수막 샘플 입력</a>
<?php } ?>
      <?php sample_search_form('hyunsoo', $search, array('chu1000' => $site_chu)); ?>
    </div>
  </div>
  <?php sample_gallery_render($result, array('more' => '크게 보기 →')); ?>
  <?php sample_pager($start, $pages, array('cata' => 'hyunsoo', 'Search_Text' => $search, 'chu1000' => $site_chu)); ?>
</section>
