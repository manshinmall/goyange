<?php include_once "header.php"; ?>
<?php require_once __DIR__ . '/sample_grid.php'; ?>
<?php
  $no = isset($no) ? $no : (isset($_GET['no']) ? $_GET['no'] : '');
  $no_s = addslashes($no);
  $query = "select * from Go_sample where no='$no_s' ";
  $result = mysql_query($query, $connect);
  $data = mysql_fetch_array($result);
  // 명함 재질 샘플(mat=1~14): DB 기록과 상관없이 재질 목록에서 표시
  $matNo = isset($_GET['mat']) ? (int)$_GET['mat'] : 0;
  if ($matNo > 0) {
    $__mats = sample_namecard_materials();
    if ($matNo <= count($__mats)) {
      $data = array('no' => $matNo, 'cata' => 'namecard', 'pum' => $__mats[$matNo - 1]['name'], 'memo' => $__mats[$matNo - 1]['desc']);
    }
  }
  // 명함 재질 샘플(no 1~14): DB 기록 없이 재질 목록에서 바로 표시
  if (!$data && $matNo === 0 && isset($no) && $no !== '' && is_numeric($no)) {
    $__mats = sample_namecard_materials();
    $__n = (int)$no;
    if ($__n >= 1 && $__n <= count($__mats)) {
      $data = array('no' => $__n, 'cata' => 'namecard', 'pum' => $__mats[$__n - 1]['name'], 'memo' => $__mats[$__n - 1]['desc']);
    }
  }
  $local = $data ? sample_local_src($data) : '';
  $pum_view = $data ? trim($data['pum']) : '';
  $memo_view = $data ? trim($data['memo']) : '';
  if ($data && $data['cata'] === 'namecard') {
    $mat_view = sample_namecard_material(null, (int)$data['no']);
    $pum_view = $mat_view['name'];
    $memo_view = $mat_view['desc'];
  }
  $site_chu = isset($chu1000) ? $chu1000 : '';
?>
<section class="m-sample-sec m-sample-view-sec">
  <div class="m-sample-head">
    <div>
      <p class="m-sec-kicker">SAMPLE VIEW</p>
      <h2 class="m-sample-title"><?=$data ? htmlspecialchars(sample_cata_label($data['cata']), ENT_QUOTES, 'UTF-8') : '샘플'?> 샘플보기</h2>
    </div>
    <a class="m-sec-more" href="javascript:history.back();">← 목록으로</a>
  </div>
<?php if($data){ ?>
  <div class="m-sample-view">
    <div class="m-sample-view-img">
<?php if($local !== ''){ ?>
      <img src="<?=htmlspecialchars($local, ENT_QUOTES, 'UTF-8')?>" alt="<?=htmlspecialchars($pum_view, ENT_QUOTES, 'UTF-8')?>">
<?php } else { ?>
      <div class="m-sample-empty m-sample-empty-lg">샘플 이미지 준비중</div>
<?php } ?>
    </div>
    <div class="m-sample-view-info">
      <span class="m-sample-view-cat"><?=htmlspecialchars(sample_cata_label($data['cata']), ENT_QUOTES, 'UTF-8')?></span>
      <h3><?=htmlspecialchars($pum_view, ENT_QUOTES, 'UTF-8')?></h3>
<?php if($memo_view !== ''){ ?>
      <p class="m-sample-view-memo"><?=nl2br(htmlspecialchars($memo_view, ENT_QUOTES, 'UTF-8'))?></p>
<?php } ?>
      <div class="m-sample-view-actions">
        <a class="m-btn-dark" href="javascript:history.back();">목록으로</a>
<?php if (isset($_SESSION['member_id']) && $_SESSION['member_id'] == "bimchi") { ?>
        <a class="m-btn-outline" href="sample_edit.php?no=<?=(int)$data['no']?>">샘플 수정</a>
        <a class="m-sample-del" href="sample_delete.php?no=<?=(int)$data['no']?>&member_id=<?=htmlspecialchars(isset($member_id) ? $member_id : '', ENT_QUOTES, 'UTF-8')?>" onclick="return confirm('삭제하시겠습니까?');">삭제하기</a>
<?php } ?>
      </div>
    </div>
  </div>
<?php } else { ?>
  <p class="m-empty">샘플을 찾을 수 없습니다.</p>
<?php } ?>
</section>
<?php include_once "footer.php"; ?>
