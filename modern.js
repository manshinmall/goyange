/* 상품 주문 폼(가격 계산 영역)을 현대적인 카드형 레이아웃으로 정리 */
(function () {
  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  function hasAny(el, sel) { return !!el.querySelector(sel); }

  ready(function () {
    var forms = document.querySelectorAll('form#product_form, form[name="product_form"]');
    Array.prototype.forEach.call(forms, function (form) {
      if (form.classList.contains('m-of')) return;

      var tables = Array.prototype.slice.call(form.querySelectorAll('table'));
      var opt = null, att = null, i;
      for (i = 0; i < tables.length; i++) {
        var t = tables[i];
        if (!opt && t.getAttribute('width') === '270' && hasAny(t, 'select, input[name="price"]')) opt = t;
        if (!att && t.getAttribute('width') === '370' && hasAny(t, 'textarea[name="memo"], input[name="upfile"]')) att = t;
      }
      if (!opt || !att) return;

      var wrapper = opt.parentNode;
      while (wrapper && wrapper !== form && wrapper.tagName !== 'TABLE') wrapper = wrapper.parentNode;

      var grid = document.createElement('div');
      grid.className = 'm-of-grid';

      var c1 = document.createElement('section');
      c1.className = 'm-of-card m-of-opt';
      c1.innerHTML = '<h3 class="m-of-h">주문 옵션</h3><p class="m-of-sub">사양과 수량을 선택하면 가격이 자동으로 계산됩니다.</p>';
      c1.appendChild(opt);

      var c2 = document.createElement('section');
      c2.className = 'm-of-card m-of-att';
      c2.innerHTML = '<h3 class="m-of-h">파일 첨부 · 메모</h3><p class="m-of-sub">시안 파일과 요청사항을 남겨주세요.</p>';
      c2.appendChild(att);

      grid.appendChild(c1);
      grid.appendChild(c2);

      if (wrapper && wrapper.parentNode) wrapper.parentNode.insertBefore(grid, wrapper);
      else form.appendChild(grid);

      function markRows(table, isAtt) {
        Array.prototype.forEach.call(table.rows, function (tr) {
          if (tr.cells.length === 1) {
            tr.classList.add('m-of-note');
            return;
          }
          var label = tr.cells[0], val = tr.cells[1];
          if (label) label.classList.add('m-of-label');
          if (val) {
            val.classList.add('m-of-val');
            if (val.querySelector('input[name="price"]')) tr.classList.add('m-of-price');
            if (val.querySelector('a[onclick]')) val.classList.add('m-of-help');
          }
        });
      }
      markRows(opt, false);
      markRows(att, true);

      if (wrapper && wrapper.tagName === 'TABLE' && wrapper !== form) {
        var leftover = wrapper.querySelector('table, input, select, textarea, button');
        if (!leftover) wrapper.parentNode.removeChild(wrapper);
      }

      form.classList.add('m-of');
    });
  });
})();
