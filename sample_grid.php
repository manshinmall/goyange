<?php
require_once __DIR__ . '/lib/compat.php';
require_once __DIR__ . '/sample_img.php';
if (!function_exists('sample_cata_label')) {
function sample_cata_label($cata) {
  $map = array(
    'namecard' => '명함', 'namecard_chinese' => '중국어명함', 'jundan' => '전단지',
    'note' => '노트', 'hyunsoo' => '현수막', 'sticker' => '스티커', 'ncr' => 'NCR',
    'magnet' => '자석스티커', 'springnote' => '스프링노트',
  );
  return isset($map[$cata]) ? $map[$cata] : $cata;
}

function sample_card($data, $opts = array()) {
  $local = sample_local_src($data, 'upfile', isset($opts['idx']) ? $opts['idx'] : null);
  $no = isset($data['no']) ? (int)$data['no'] : 0;
  $cata = isset($data['cata']) ? $data['cata'] : '';
  $pum_raw = isset($data['pum']) ? trim($data['pum']) : '';
  if ($cata === 'namecard') {
    $mi = isset($opts['idx']) ? $opts['idx'] : (isset($data['no']) ? (int)$data['no'] : 0);
    $mat = sample_namecard_material($mi, 0);
    $pum_raw = $mat['name'];
  }
  $pum = htmlspecialchars($pum_raw, ENT_QUOTES, 'UTF-8');
  $href = isset($opts['href']) ? $opts['href'] : ('sample_view.php?no=' . $no);
  $label = sample_cata_label($cata);
  $more = isset($opts['more']) ? $opts['more'] : '자세히 보기 →';
  echo '<a class="m-sample" href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">';
  echo '<span class="m-sample-thumb">';
  if ($local !== '') {
    echo '<img src="' . htmlspecialchars($local, ENT_QUOTES, 'UTF-8') . '" alt="' . $pum . '" loading="lazy">';
  } else {
    echo '<span class="m-sample-empty">샘플 준비중</span>';
  }
  if ($label !== '') {
    echo '<span class="m-sample-cat">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</span>';
  }
  echo '</span>';
  echo '<span class="m-sample-body"><strong class="m-sample-name">' . ($pum !== '' ? $pum : '샘플') . '</strong>';
  if ($more !== '') echo '<span class="m-sample-more">' . $more . '</span>';
  echo '</span></a>';
}

function sample_gallery_render($result, $opts = array()) {
  $rows = array();
  if ($result) {
    while ($row = mysql_fetch_array($result)) {
      if (isset($row[0]) && !isset($row['no'])) {
        // numeric-only row: skip
      }
      $rows[] = $row;
    }
  }
  if (count($rows) === 0) {
    echo '<p class="m-empty">등록된 샘플이 없습니다.</p>';
    return;
  }
  $cls = 'm-samples';
  if (!empty($opts['class'])) $cls .= ' ' . $opts['class'];
  echo '<div class="' . $cls . '">';
  $i = 0;
  foreach ($rows as $row) {
    $op = $opts;
    $op['idx'] = $i;
    sample_card($row, $op);
    $i++;
  }
  echo '</div>';
}

function sample_search_form($cata = '', $search = '', $extra = array()) {
  $base = isset($_SERVER['PHP_SELF']) ? htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') : '';
  echo '<form class="m-sample-search" method="get" action="' . $base . '">';
  if ($cata !== '') {
    echo '<input type="hidden" name="cata" value="' . htmlspecialchars($cata, ENT_QUOTES, 'UTF-8') . '">';
  }
  foreach ($extra as $k => $v) {
    if ($v !== '' && $v !== null) {
      echo '<input type="hidden" name="' . htmlspecialchars($k, ENT_QUOTES, 'UTF-8') . '" value="' . htmlspecialchars($v, ENT_QUOTES, 'UTF-8') . '">';
    }
  }
  echo '<input type="text" name="Search_Text" value="' . htmlspecialchars($search, ENT_QUOTES, 'UTF-8') . '" placeholder="샘플 이름 검색">';
  echo '<input type="submit" value="검색">';
  echo '</form>';
}

function sample_pager($start, $pages, $extra = array()) {
  if ($pages <= 1) return;
  $base = isset($_SERVER['PHP_SELF']) ? $_SERVER['PHP_SELF'] : '';
  $build = function($p) use ($base, $extra) {
    $q = array('start' => $p);
    foreach ($extra as $k => $v) {
      if ($v !== '' && $v !== null) $q[$k] = $v;
    }
    return htmlspecialchars($base . '?' . http_build_query($q), ENT_QUOTES, 'UTF-8');
  };
  $start = max(1, min($pages, (int)$start));
  echo '<nav class="m-pager" aria-label="페이지 이동">';
  if ($start > 1) {
    echo '<a class="m-pager-edge" href="' . $build(1) . '" aria-label="처음">«</a>';
    echo '<a class="m-pager-edge" href="' . $build($start - 1) . '" aria-label="이전">‹</a>';
  }
  $from = max(1, $start - 4);
  $to = min($pages, $start + 4);
  if ($from > 1) echo '<span class="m-pager-gap">…</span>';
  for ($p = $from; $p <= $to; $p++) {
    if ($p == $start) echo '<strong class="is-active">' . $p . '</strong>';
    else echo '<a href="' . $build($p) . '">' . $p . '</a>';
  }
  if ($to < $pages) echo '<span class="m-pager-gap">…</span>';
  if ($start < $pages) {
    echo '<a class="m-pager-edge" href="' . $build($start + 1) . '" aria-label="다음">›</a>';
    echo '<a class="m-pager-edge" href="' . $build($pages) . '" aria-label="마지막">»</a>';
  }
  echo '</nav>';
}
}
