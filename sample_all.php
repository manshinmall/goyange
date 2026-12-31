<?php require_once __DIR__ . '/sample_grid.php'; ?>
<?php include_once "header.php"; ?>
<?php
  if(!isset($start) || !$start) $start = 1;
  $search = isset($Search_Text) ? trim($Search_Text) : '';
  $site_chu = isset($chu1000) ? $chu1000 : '';

  // 전체 개수 구하기
  $query = "select count(*) from Go_sample where 1 ";
  if($search !== ''){
     $search_s = addslashes($search);
     $query .= " and (pum like '%$search_s%' or subject like '%$search_s%') ";
  }
  $result = mysql_query($query, $connect);
  $data = mysql_fetch_array($result);
  $total = $data[0];

  $pagenum = 16;
  $pages = ($total > 0) ? ceil($total / $pagenum) : 0;
  $s = $pagenum * ($start - 1);

  $query = "select * from Go_sample where 1 ";
  if($search !== ''){
     $query .= " and (pum like '%$search_s%' or subject like '%$search_s%') ";
  }
  $query .= " order by no desc";
  $query .= " limit $s, $pagenum";
  $result = mysql_query($query, $connect);
?>
<div class="m-shop-head">
  <div>
    <h1>전체 샘플보기</h1>
    <p>고양이인쇄소에서 제작한 다양한 인쇄물 사례를 모았습니다.</p>
  </div>
  <div class="m-crumb"><a href="main.htm?chu1000=<?=$site_chu?>">HOME</a> &gt; 샘플보기</div>
</div>

<section class="m-sample-sec" id="sample">
  <div class="m-sample-head">
    <div>
      <p class="m-sec-kicker">SAMPLE GALLERY</p>
      <h2 class="m-sample-title">샘플 갤러리 <small>전체 <?=number_format((float)$total)?>건</small></h2>
    </div>
    <div class="m-sample-tools">
<?php if (isset($_SESSION['member_id']) && ($_SESSION['member_id'] == "bimchi" || $_SESSION['member_id'] == "chandjs")) { ?>
      <a class="m-sample-admin" href="sample_write.php">상품 입력</a>
<?php } ?>
      <?php sample_search_form('', $search, array('chu1000' => $site_chu)); ?>
    </div>
  </div>
  <?php sample_gallery_render($result, array()); ?>
  <?php sample_pager($start, $pages, array('Search_Text' => $search, 'chu1000' => $site_chu)); ?>
</section>
<?php include_once "footer.php"; ?>
