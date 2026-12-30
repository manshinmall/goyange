<?php 
   include "lib/func.php";
   $connect = dbconn();
   mysql_select_db("bimchi", $connect);

   $q = isset($_GET['q']) ? trim($_GET['q']) : (isset($_POST['q']) ? trim($_POST['q']) : '');
   $results = array(); // each: [zip, sido, gugun, dong, full, kind]
   $searched = ($q !== '');
   if ($searched) {
     $q_safe = mysql_real_escape_string($q);
     $tokens = preg_split('/\s+/', $q_safe);
     $tokens = array_values(array_filter($tokens));
     if (count($tokens) == 0) $tokens = array($q_safe);

     // 1) jibun (old) addresses from zipcode table
     $where = array();
     foreach ($tokens as $t) {
       $where[] = "(sido LIKE '%$t%' OR gugun LIKE '%$t%' OR dong LIKE '%$t%' OR bunji LIKE '%$t%' OR zipcode LIKE '%$t%')";
     }
     $sql = "SELECT zipcode, sido, gugun, dong, bunji FROM zipcode WHERE " . implode(" AND ", $where) . " ORDER BY sido, gugun, dong LIMIT 100";
     $res = mysql_query($sql, $connect);
     if ($res) {
       while ($row = mysql_fetch_assoc($res)) {
         $full = $row['sido'] . ' ' . $row['gugun'] . ' ' . $row['dong'];
         $results[] = array('zip'=>$row['zipcode'],'full'=>$full,'sub'=>$row['bunji'],'kind'=>'지번');
       }
     }

     // 2) road-name (new) addresses from road_addresses table (if populated)
     $rwhere = array();
     foreach ($tokens as $t) {
       $rwhere[] = "(sido LIKE '%$t%' OR sigungu LIKE '%$t%' OR eupmyeondong LIKE '%$t%' OR roadname LIKE '%$t%' OR building_name LIKE '%$t%' OR zipcode LIKE '%$t%' OR full_road LIKE '%$t%' OR full_jibun LIKE '%$t%')";
     }
     $rsql = "SELECT zipcode, full_road, full_jibun, building_name FROM road_addresses WHERE " . implode(" AND ", $rwhere) . " ORDER BY sido, sigungu, roadname LIMIT 100";
     $rres = @mysql_query($rsql, $connect);
     if ($rres) {
       while ($row = mysql_fetch_assoc($rres)) {
         $results[] = array('zip'=>$row['zipcode'],'full'=>$row['full_road'],'sub'=>$row['building_name'],'kind'=>'도로명');
       }
     }
   }
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>주소 검색</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.css">
<style>
  * { box-sizing: border-box; }
  body { margin: 0; font-family: Pretendard, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; background: #f6f8fb; color: #1f2937; }
  .wrap { max-width: 680px; margin: 0 auto; padding: 16px; }
  .head h1 { margin: 0 0 4px; font-size: 20px; font-weight: 800; letter-spacing: -0.02em; color: #0a2f6a; }
  .head p { margin: 0 0 14px; font-size: 13px; color: #6b7280; }
  .panel { background: #fff; border: 1px solid #dbe3ef; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 18px rgba(10,31,78,.05); margin-bottom: 14px; }
  .panel-h { padding: 10px 14px; font-size: 13px; font-weight: 800; color: #0a2f6a; background: #f3f7ff; border-bottom: 1px solid #e5eaf2; display:flex; justify-content:space-between; align-items:center; }
  .panel-b { padding: 0; }
  #daumPostcode { height: 460px; }
  .search { display: flex; gap: 8px; margin-bottom: 12px; }
  .search input { flex: 1; height: 42px; padding: 0 12px; border: 1px solid #cfd7e3; border-radius: 10px; font-size: 14px; }
  .search input:focus { outline: none; border-color: #0a3a8a; box-shadow: 0 0 0 3px rgba(10,58,138,.08); }
  .search button { height: 42px; padding: 0 18px; border: 0; border-radius: 10px; background: #0a3a8a; color: #fff; font-size: 14px; font-weight: 700; cursor: pointer; white-space: nowrap; }
  .hint { margin: 0 0 10px; font-size: 12px; color: #6b7280; }
  .count { padding: 10px 14px; font-size: 12px; color: #6b7280; border-bottom: 1px solid #e8ecf2; background: #fbfcfe; }
  .list { list-style: none; margin: 0; padding: 0; max-height: 360px; overflow: auto; }
  .list li { border-bottom: 1px solid #eef1f5; }
  .list li:last-child { border-bottom: 0; }
  .addr-btn { display: block; width: 100%; padding: 12px 14px; text-align: left; border: 0; background: #fff; cursor: pointer; font: inherit; }
  .addr-btn:hover { background: #f3f7ff; }
  .zip { display: inline-block; min-width: 54px; margin-right: 8px; font-size: 12px; font-weight: 800; color: #0a3a8a; }
  .addr { font-size: 14px; color: #1f2937; line-height: 1.6; }
  .sub { font-size: 12px; color: #6b7280; margin-left: 6px; }
  .kind { display: inline-block; margin-left: 6px; font-size: 11px; font-weight: 700; color: #fff; background: #6b7280; border-radius: 4px; padding: 1px 6px; }
  .kind.road { background: #0a3a8a; }
  .empty { padding: 24px 16px; text-align: center; color: #6b7280; font-size: 14px; line-height: 1.7; }
  .foot { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 10px 0 0; }
  .btn-close { height: 36px; padding: 0 14px; border: 1px solid #d1d5db; border-radius: 8px; background: #fff; font-size: 13px; font-weight: 700; color: #374151; cursor: pointer; }
  .toggle { font-size: 12px; color: #0a3a8a; font-weight: 700; cursor: pointer; text-decoration: none; }
</style>
</head>
<body>
<div class="wrap">
  <div class="head">
    <h1>주소 검색</h1>
    <p>도로명/신주소(5자리)와 지번/구주소를 모두 검색할 수 있습니다.</p>
  </div>

  <!-- Primary: Daum road-name search (full national DB) -->
  <div class="panel">
    <div class="panel-h">도로명 / 신주소 검색 (전국, Daum)</div>
    <div class="panel-b">
      <div id="daumPostcode"></div>
    </div>
  </div>

  <!-- Secondary: local DB search (jibun + road_addresses) -->
  <details class="panel" open>
    <summary class="panel-h" style="cursor:pointer; list-style:none;">지번 / 구주소 빠른검색 (로컬 DB) <span style="font-size:11px; font-weight:400; color:#6b7280;">— 동/읍/면 이름 또는 우편번호</span></summary>
    <div class="panel-b" style="padding:14px;">
      <form class="search" method="get" action="findzip.php">
        <input type="text" name="q" value="<?=htmlspecialchars($q, ENT_QUOTES, 'UTF-8')?>" placeholder="예: 개포동, 역삼동, 서초">
        <button type="submit">검색</button>
      </form>
      <p class="hint">검색 결과를 클릭하면 주소가 자동으로 입력됩니다.</p>

      <div class="box" style="border:1px solid #dbe3ef; border-radius:12px; overflow:hidden;">
        <?php if ($searched) { ?>
          <div class="count">검색어 "<?=htmlspecialchars($q, ENT_QUOTES, 'UTF-8')?>" 결과 <?=count($results)?>건<?=count($results) >= 200 ? ' (상위 200건만 표시)' : ''?></div>
          <?php if (count($results) > 0) { ?>
            <ul class="list">
            <?php foreach ($results as $r) {
                 $full_js = htmlspecialchars($r['full'], ENT_QUOTES, 'UTF-8');
                 $zip = htmlspecialchars($r['zip'], ENT_QUOTES, 'UTF-8');
                 $kindCls = ($r['kind'] === '도로명') ? 'road' : '';
            ?>
              <li>
                <button type="button" class="addr-btn" onclick="pick('<?=$full_js?>','<?=$zip?>')">
                  <span class="zip"><?=$zip?></span>
                  <span class="addr"><?=htmlspecialchars($r['full'], ENT_QUOTES, 'UTF-8')?></span>
                  <?php if (!empty($r['sub'])) { ?><span class="sub"><?=htmlspecialchars($r['sub'], ENT_QUOTES, 'UTF-8')?></span><?php } ?>
                  <span class="kind <?=$kindCls?>"><?=htmlspecialchars($r['kind'], ENT_QUOTES, 'UTF-8')?></span>
                </button>
              </li>
            <?php } ?>
            </ul>
          <?php } else { ?>
            <div class="empty">검색 결과가 없습니다.<br>다른 검색어로 다시 시도해 주세요.<br><span style="font-size:12px;">도로명/신주소는 위의 Daum 검색을 이용해 주세요.</span></div>
          <?php } ?>
        <?php } else { ?>
          <div class="empty">주소를 검색해 주세요.<br><span style="font-size:12px;">동/읍/면 이름을 입력하면 빠르게 찾을 수 있습니다.</span></div>
        <?php } ?>
      </div>
    </div>
  </details>

  <div class="foot">
    <span style="font-size:12px; color:#6b7280;">Daum 검색 결과를 클릭하면 주소가 자동으로 입력됩니다.</span>
    <button type="button" class="btn-close" onclick="window.close();">닫기</button>
  </div>
</div>

<script src="https://t1.kakaocdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>
<script>
function pick(addr, zip) {
  var full = (zip ? '(' + zip + ') ' : '') + addr;
  if (window.opener && !window.opener.closed) {
    try {
      var doc = window.opener.document;
      if (doc.memberForm) {
        if (doc.memberForm.addr) doc.memberForm.addr.value = full;
        if (doc.memberForm.addr2) doc.memberForm.addr2.focus();
      } else if (doc.frm && doc.frm.addr) {
        doc.frm.addr.value = full;
      }
    } catch (e) {}
  }
  window.close();
}
var daumLoaded = false;
function embedDaum() {
  if (daumLoaded) return;
  if (typeof daum === 'undefined' || !daum.Postcode) {
    document.getElementById('daumPostcode').innerHTML = '<div style="padding:30px; text-align:center; color:#666; font-size:14px;">도로명 검색 서비스를 불러오지 못했습니다.<br>인터넷 연결을 확인하거나 아래의 로컬 검색을 사용해 주세요.</div>';
    return;
  }
  daumLoaded = true;
  new daum.Postcode({
    oncomplete: function (data) {
      var addr = (data.userSelectedType === 'R') ? data.roadAddress : data.jibunAddress;
      var extra = '';
      if (data.userSelectedType === 'R') {
        if (data.bname && /[동|로|가]$/g.test(data.bname)) extra += data.bname;
        if (data.buildingName && data.apartment === 'Y') extra += (extra ? ', ' : '') + data.buildingName;
        if (extra) addr += ' (' + extra + ')';
      }
      pick(addr, data.zonecode || '');
    },
    width: '100%',
    height: '100%'
  }).embed(document.getElementById('daumPostcode'));
}
// embed on load
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', embedDaum);
} else {
  embedDaum();
}
</script>
</body>
</html>
<?php mysql_close($connect); ?>