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
  .wrap { max-width: 520px; margin: 0 auto; padding: 18px 16px 12px; }
  .head { margin-bottom: 12px; }
  .head h1 { margin: 0 0 4px; font-size: 20px; font-weight: 800; letter-spacing: -0.02em; color: #0a2f6a; }
  .head p { margin: 0; font-size: 13px; color: #6b7280; }
  .box { background: #fff; border: 1px solid #dbe3ef; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 18px rgba(10,31,78,.06); }
  #postcode { width: 100%; min-height: 420px; }
  .foot { display: flex; justify-content: flex-end; padding: 10px 0 0; }
  .btn-close { height: 36px; padding: 0 14px; border: 1px solid #d1d5db; border-radius: 8px; background: #fff; font-size: 13px; font-weight: 700; color: #374151; cursor: pointer; }
  .btn-close:hover { border-color: #0a2f6a; color: #0a2f6a; }
</style>
</head>
<body>
<div class="wrap">
  <div class="head">
    <h1>주소 검색</h1>
    <p>도로명 또는 지번 주소를 검색한 뒤 선택하세요.</p>
  </div>
  <div class="box">
    <div id="postcode"></div>
  </div>
  <div class="foot">
    <button type="button" class="btn-close" onclick="window.close();">닫기</button>
  </div>
</div>

<script src="https://t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>
<script>
(function () {
  var el = document.getElementById('postcode');
  new daum.Postcode({
    oncomplete: function (data) {
      var addr = '';
      if (data.userSelectedType === 'R') {
        addr = data.roadAddress;
      } else {
        addr = data.jibunAddress;
      }
      var extra = '';
      if (data.userSelectedType === 'R') {
        if (data.bname && /[동|로|가]$/g.test(data.bname)) extra += data.bname;
        if (data.buildingName && data.apartment === 'Y') {
          extra += (extra ? ', ' : '') + data.buildingName;
        }
        if (extra) addr += ' (' + extra + ')';
      }
      var full = (data.zonecode ? '(' + data.zonecode + ') ' : '') + addr;

      if (window.opener && !window.opener.closed) {
        try {
          var doc = window.opener.document;
          if (doc.memberForm) {
            if (doc.memberForm.addr) doc.memberForm.addr.value = full;
            if (doc.memberForm.addr2) { doc.memberForm.addr2.focus(); }
          } else if (doc.frm) {
            if (doc.frm.addr) doc.frm.addr.value = full;
          }
        } catch (e) {}
      }
      window.close();
    },
    width: '100%',
    height: '100%'
  }).embed(el, { autoClose: false });
})();
</script>
</body>
</html>
