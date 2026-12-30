<?php
  $__tel = (isset($site_tel) && $site_tel) ? $site_tel : '010-7588-1808';
  $__tel_href = preg_replace('/[^0-9+]/', '', $__tel);
?>
<div style="width:100%; margin:14px auto 10px; padding:16px 20px; box-sizing:border-box; border-radius:16px; background:linear-gradient(135deg,#0a3d8f,#1565d8); display:flex; align-items:center; justify-content:center; gap:14px; flex-wrap:wrap; color:#fff; box-shadow:0 8px 22px rgba(21,101,216,.28);">
  <span style="flex:0 0 auto; display:inline-flex; align-items:center; justify-content:center; width:48px; height:48px; border-radius:50%; background:rgba(255,255,255,.18);">
    <svg width="27" height="27" viewBox="0 0 24 24" aria-hidden="true"><path fill="#fff" d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.4 0 .7-.2 1l-2.3 2.2z"/></svg>
  </span>
  <span style="text-align:left; line-height:1.2;">
    <span style="display:block; font-size:13px; font-weight:700; color:rgba(255,255,255,.88); letter-spacing:.05em;">주문 · 상담 전화</span>
    <a href="tel:<?=$__tel_href?>" style="display:block; font-size:30px; font-weight:900; color:#fff; text-decoration:none; letter-spacing:-.01em;"><?=$__tel?></a>
  </span>
</div>
<div style="width:100%; margin:0 auto 18px; padding:14px 20px; box-sizing:border-box; border:2px solid #FEE500; border-radius:14px; background:#FFFDE7; display:flex; align-items:center; justify-content:center; gap:12px; font-size:19px; font-weight:700; color:#3C1E1E; line-height:1.5;">
  <span style="flex:0 0 auto; display:inline-flex; align-items:center; justify-content:center; width:42px; height:42px; border-radius:50%; background:#FEE500; box-shadow:0 2px 6px rgba(0,0,0,.10);">
    <svg width="26" height="26" viewBox="0 0 24 24" aria-hidden="true"><path fill="#3C1E1E" d="M12 3C6.9 3 2.8 6.2 2.8 10.1c0 2.5 1.6 4.7 4.1 6l-1 3.7c-.1.4.3.7.7.5l4.3-2.9c.4.05.8.08 1.1.08 5.1 0 9.2-3.2 9.2-7.1S17.1 3 12 3z"/></svg>
  </span>
  <span>카카오톡 ID : <span style="color:#000; background:#FEE500; padding:2px 10px; border-radius:6px;">bimchi</span>로 친구 추가하신 후 문의/주문하시면 더 빠른 상담/주문 진행 가능합니다.</span>
</div>
