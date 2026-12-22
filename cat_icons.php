<?php
// 메인 상품메뉴용 공통 선 아이콘 (24x24, stroke=currentColor)
function m_cat_icon($key) {
  static $icons = array(
    'namecard'        => '<rect x="3" y="7" width="18" height="10" rx="2"/><circle cx="8" cy="12" r="1.6"/><path d="M12 10.5h6M12 13.5h4"/>',
    'namecard_chinese'=> '<rect x="3" y="7" width="18" height="10" rx="2"/><path d="M9.5 9.5h5v5h-5"/><path d="M12 8.5v7"/>',
    'jundan'          => '<rect x="5" y="3" width="14" height="18" rx="2"/><rect x="8" y="6" width="8" height="5" rx="1"/><path d="M8 14h8M8 17h5"/>',
    'bongtoo_small'   => '<rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3.5 7.2L12 13l8.5-5.8"/>',
    'bongtoo_big'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.2L12 12.5l8.5-6.3"/><path d="M3.5 18L9 13.4M20.5 18L15 13.4"/>',
    'coupon'          => '<path d="M3 8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4z"/><path d="M9 9v6" stroke-dasharray="1.5 2.5"/><path d="M12.5 10.5l3 3M15.5 10.5l-3 3"/>',
    'sticker'         => '<circle cx="12" cy="12" r="8.5"/><path d="M12 8l1.2 2.5 2.8.4-2 1.9.5 2.7-2.5-1.3-2.5 1.3.5-2.7-2-1.9 2.8-.4z"/>',
    'leaflet'         => '<path d="M4 6l5-2 6 2 5-2v14l-5 2-6-2-5 2z"/><path d="M9 4v14M15 6v14"/>',
    'pamphlet'        => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M12 4v16"/><path d="M7 8h2.5M7 11h2.5M14.5 8H17M14.5 11H17"/>',
    'magic_sticker'   => '<rect x="3" y="6" width="15" height="12" rx="2"/><path d="M8 10h5M8 13h3"/><path d="M19 3.5l.7 1.5 1.5.7-1.5.7L19 8l-.7-1.6-1.5-.7 1.5-.7z"/><path d="M21 13l.5 1 1 .5-1 .5-.5 1-.5-1-1-.5 1-.5z"/>',
    'magnet'          => '<path d="M6 4v8a6 6 0 0 0 12 0V4h-4v8a2 2 0 0 1-4 0V4z"/><path d="M6 7h4M14 7h4"/>',
    'ncr'             => '<rect x="4" y="7" width="12" height="14" rx="2"/><path d="M8 4h10a2 2 0 0 1 2 2v12"/><path d="M7 12h6M7 15.5h4"/>',
    'hyunsoo'         => '<path d="M4 7h16v10H4z"/><path d="M4 7L2 5M20 7l2-2M4 17l-2 2M20 17l2 2"/>',
    'hyunsooji'       => '<path d="M7 3v18"/><path d="M7 5h11l-2.5 3.5L18 12H7"/><path d="M4 21h6"/>',
    'note'            => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 3v18"/><path d="M11 9h6M11 13h4"/>',
    'shouce'          => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M15 3v7l-2-1.4L11 10V3"/><path d="M7 13h4M7 16h4"/>',
    'springnote'      => '<rect x="6" y="4" width="13" height="17" rx="2"/><path d="M3 8h6M3 12h6M3 16h6"/><path d="M10 11h5M10 15h4"/>',
    'shouce_member'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M6 16a3 3 0 0 1 6 0"/><path d="M14 10h4M14 13h3"/>',
    'postit'          => '<path d="M4 5h16v10l-5 5H4z"/><path d="M20 15h-5v5"/><path d="M8 9h8M8 12h5"/>',
    'calendar'        => '<rect x="4" y="5" width="16" height="16" rx="2"/><path d="M4 10h16M8 3v4M16 3v4"/><path d="M8 14h2M12 14h2M16 14h.01M8 17.5h2M12 17.5h2"/>',
    'holder'          => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M3 11h18"/>',
    'sketchbook'      => '<rect x="4" y="3" width="13" height="18" rx="2"/><path d="M7 8h6M7 11h4"/><path d="M19.5 4.5l1 1-8 8-2.5.5.5-2.5z"/>',
    'banner'          => '<rect x="5" y="3" width="14" height="14" rx="1.5"/><path d="M12 17v3M8 21h8"/><path d="M8 7h8M8 10h5"/>',
    'tissue'          => '<rect x="4" y="7" width="16" height="12" rx="3"/><rect x="9" y="9.5" width="6" height="3.5" rx="1.5"/><path d="M9 17h6"/>',
  );
  $body = isset($icons[$key]) ? $icons[$key] : '<rect x="4" y="4" width="16" height="16" rx="2"/>';
  return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
}
