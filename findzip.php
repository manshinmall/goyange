<? 
   include "lib/func.php";
   $connect = dbconn();
   mysql_select_db("bimchi", $connect);

   $q = isset($_GET['q']) ? trim($_GET['q']) : (isset($_POST['q']) ? trim($_POST['q']) : '');
   $results = array();
   $searched = ($q !== '');
   if ($searched) {
     $q_safe = mysql_real_escape_string($q);
     // split tokens for better matching (e.g. "서울 강남 개포")
     $tokens = preg_split('/\s+/', $q_safe);
     $where = array();
     foreach ($tokens as $t) {
       $t = trim($t);
       if ($t === '') continue;
       $where[] = "(sido LIKE '%$t%' OR gugun LIKE '%$t%' OR dong LIKE '%$t%' OR bunji LIKE '%$t%' OR zipcode LIKE '%$t%')";
     }
     if (count($where) == 0) { $where[] = "(dong LIKE '%$q_safe%')"; }
     $sql = "SELECT zipcode, sido, gugun, dong, bunji FROM zipcode WHERE " . implode(" AND ", $where) . " ORDER BY sido, gugun, dong LIMIT 200";
     $res = mysql_query($sql, $connect);
     if ($res) {
       while ($row = mysql_fetch_assoc($res)) { $results[] = $row; }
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
  .wrap { max-width: 640px; margin: 0 auto; padding: 18px 16px 16px; }
  .head h1 { margin: 0 0 4px; font-size: 20px; font-weight: 800; letter-spacing: -0.02em; color: #0a2f6a; }
  .head p { margin: 0 0 14px; font-size: 13px; color: #6b7280; }
  .search { display: flex; gap: 8px; margin-bottom: 12px; }
  .search input { flex: 1; height: 42px; padding: 0 12px; border: 1px solid #cfd7e3; border-radius: 10px; font-size: 14px; }
  .search input:focus { outline: none; border-color: #0a3a8a; box-shadow: 0 0 0 3px rgba(10,58,138,.08); }
  .search button { height: 42px; padding: 0 18px; border: 0; border-radius: 10px; background: #0a3a8a; color: #fff; font-size: 14px; font-weight: 700; cursor: pointer; white-space: nowrap; }
  .hint { margin: 0 0 10px; font-size: 12px; color: #6b7280; }
  .box { background: #fff; border: 1px solid #dbe3ef; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 18px rgba(10,31,78,.05); }
  .count { padding: 10px 14px; font-size: 12px; color: #6b7280; border-bottom: 1px solid #e8ecf2; background: #fbfcfe; }
  .list { list-style: none; margin: 0; padding: 0; max-height: 420px; overflow: auto; }
  .list li { border-bottom: 1px solid #eef1f5; }
  .list li:last-child { border-bottom: 0; }
  .addr-btn { display: block; width: 100%; padding: 12px 14px; text-align: left; border: 0; background: #fff; cursor: pointer; font: inherit; }
  .addr-btn:hover { background: #f3f7ff; }
  .zip { display: inline-block; min-width: 54px; margin-right: 8px; font-size: 12px; font-weight: 800; color: #0a3a8a; }
  .addr { font-size: 14px; color: #1f2937; line-height: 1.6; }
  .bunji { font-size: 12px; color: #6b7280; margin-left: 6px; }
  .empty { padding: 28px 16px; text-align: center; color: #6b7280; font-size: 14px; line-height: 1.7; }
  .foot { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 10px 0 0; }
  .daum-link { font-size: 12px; color: #0a3a8a; text-decoration: none; font-weight: 700; }
  .daum-link:hover { text-decoration: underline; }
  .btn-close { height: 36px; padding: 0 14px; border: 1px solid #d1d5db; border-radius: 8px; background: #fff; font-size: 13px; font-weight: 700; color: #374151; cursor: pointer; }
</style>
</head>
<body>
<div class="wrap">
  <div class="head">
    <h1>주소 검색</h1>
    <p>동(읍/면/리) 이름 또는 우편번호를 입력하세요. 예: 개포, 역삼동, 서초</p>
  </div>

  <form class="search" method="get" action="findzip.php">
    <input type="text" name="q" value="<?=htmlspecialchars($q, ENT_QUOTES, 'UTF-8')?>" placeholder="예: 개포동, 대치동, 서초구" autofocus>
    <button type="submit">검색</button>
  </form>
  <p class="hint">검색 결과를 클릭하면 주소가 자동으로 입력됩니다.</p>

  <div class="box">
    <? if ($searched) { ?>
      <div class="count">검색어 "<?=htmlspecialchars($q, ENT_QUOTES, 'UTF-8')?>" 결과 <?=count($results)?>건<?=count($results) >= 200 ? ' (상위 200건만 표시)' : ''?></div>
      <? if (count($results) > 0) { ?>
        <ul class="list">
        <? foreach ($results as $r) { 
             $full = $r['sido'] . ' ' . $r['gugun'] . ' ' . $r['dong'];
             $full_js = htmlspecialchars($full, ENT_QUOTES, 'UTF-8');
             $zip = htmlspecialchars($r['zipcode'], ENT_QUOTES, 'UTF-8');
        ?>
          <li>
            <button type="button" class="addr-btn" onclick="pick('<?=$full_js?>','<?=$zip?>')">
              <span class="zip"><?=$zip?></span>
              <span class="addr"><?=htmlspecialchars($full, ENT_QUOTES, 'UTF-8')?></span>
              <? if (!empty($r['bunji'])) { ?><span class="bunji"><?=htmlspecialchars($r['bunji'], ENT_QUOTES, 'UTF-8')?></span><? } ?>
            </button>
          </li>
        <? } ?>
        </ul>
      <? } else { ?>
        <div class="empty">검색 결과가 없습니다.<br>다른 검색어로 다시 시도해 주세요.</div>
      <? } ?>
    <? } else { ?>
      <div class="empty">주소를 검색해 주세요.<br><span style="font-size:12px;">동/읍/면 이름을 입력하면 빠르게 찾을 수 있습니다.</span></div>
    <? } ?>
  </div>

  <div class="foot">
    <a class="daum-link" href="#" onclick="openDaum(); return false;">도로명/신주소(5자리)로 검색</a>
    <button type="button" class="btn-close" onclick="window.close();">닫기</button>
  </div>
</div>

<div id="daumLayer" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:100; padding:20px;">
  <div style="max-width:520px; margin:20px auto; background:#fff; border-radius:12px; overflow:hidden;">
    <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 14px; border-bottom:1px solid #e5e7eb;">
      <strong style="font-size:14px; color:#0a2f6a;">도로명/신주소 검색</strong>
      <button type="button" onclick="closeDaum()" style="border:0;background:#fff;font-size:20px;cursor:pointer;line-height:1;">×</button>
    </div>
    <div id="daumPostcode" style="height:460px;"></div>
  </div>
</div>

<script src="https://t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>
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
function openDaum() {
  var layer = document.getElementById('daumLayer');
  layer.style.display = 'block';
  if (daumLoaded) return;
  if (typeof daum === 'undefined' || !daum.Postcode) {
    document.getElementById('daumPostcode').innerHTML = '<div style="padding:30px; text-align:center; color:#666; font-size:14px;">도로명 검색 서비스를 불러오지 못했습니다.<br>인터넷 연결을 확인하거나 위의 기본 검색을 사용해 주세요.</div>';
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
function closeDaum() { document.getElementById('daumLayer').style.display = 'none'; }
</script>
</body>
</html>
<? mysql_close($connect); ?>
