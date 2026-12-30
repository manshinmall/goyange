<!----------- 아이피차단 (로컬 호환: 루프 제거) ----------------->
<?php
  $deny_user = 0;
  $__ip = $_SERVER['REMOTE_ADDR'] ?? '';
  $deny_prefixes = array('194.8.', '121.15.', '222.255.', '193.53.');
  foreach ($deny_prefixes as $__pre) {
    if (strpos($__ip, $__pre) === 0) { $deny_user = 1; break; }
  }
  if ($deny_user) {
     echo("<script>location='http://www.naver.com';</script>");
     exit;
  }
?>
