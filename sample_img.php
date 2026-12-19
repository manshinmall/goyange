<?php
if (!function_exists('sample_local_src')) {
function sample_local_src($data, $dir = 'upfile') {
  $up = isset($data['upfile']) ? trim($data['upfile']) : '';
  $lk = isset($data['link']) ? trim($data['link']) : '';
  if ($up !== '' && strpos($up, '/') === false && is_file(__DIR__ . '/' . $dir . '/' . $up)) return $dir . '/' . $up;
  if ($lk !== '' && preg_match('#^(?:https?://)?bimchi\.woweb\.net/goprint/(.+)$#i', $lk, $m)) {
     $rel = trim($m[1]);
     if (is_file(__DIR__ . '/' . $rel)) return $rel;
  }
  return '';
}
}
