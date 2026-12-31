<?php
// PHP 8에서는 register_globals가 없으므로 GET 값($no)을 직접 채운다.
if (!isset($no) && isset($_GET['no'])) $no = $_GET['no'];
$no = preg_replace('/[^0-9a-zA-Z_\-]/', '', (string)$no);
?>
<title>::::::::::: 노트속지 샘플보기 :::::::::::</title>
<img src="upfile/notesokji/sokji_<?=$no?>.gif">
