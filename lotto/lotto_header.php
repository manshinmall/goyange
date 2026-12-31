<?php
if (is_dir('/home/bimchi/www/tmp') && is_writable('/home/bimchi/www/tmp')) @session_save_path('/home/bimchi/www/tmp');
@session_cache_limiter('nocache, must_revalidate');
@session_cache_expire('180');

@session_start();

   header("Content-Type: text/html; charset=utf-8");
?>
<html>
<head>
</head>
 
<body style="margin:0px;">

        <div id="Layer1" style="position:absolute;top:150px;left:0px;width:517px;height:564px;z-index:1">
<object classid="clsid:d27cdb6e-ae6d-11cf-96b8-444553540000" codebase="http://fpdownload.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=8,0,0,0" width=517 height=564 id="main" align="middle">
  <param name="allowScriptAccess" value="sameDomain">
  <param name="movie" value="img/lotto_main_left.swf">
  <param name="quality" value="high">
  <param name="wmode" value="transparent">
  <embed src="img/lotto_main_left.swf" quality="high" width=517 height=564 name="main" align="middle" allowScriptAccess="sameDomain" type="application/x-shockwave-flash" pluginspage="http://www.macromedia.com/go/getflashplayer">
</object>
        </div>

 <table border=0 width=1000 cellpadding=0 cellspacing=0>
   <tr>
     <td>
<object classid="clsid:d27cdb6e-ae6d-11cf-96b8-444553540000" codebase="http://fpdownload.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=8,0,0,0" width=1000 height=110 id="main" align="middle">
  <param name="allowScriptAccess" value="sameDomain">
  <param name="movie" value="img/lotto_main_menu.swf">
  <param name="quality" value="high">
  <param name="wmode" value="transparent">
  <embed src="img/lotto_main_menu.swf" quality="high" width=1000 height=110 name="main" align="middle" allowScriptAccess="sameDomain" type="application/x-shockwave-flash" pluginspage="http://www.macromedia.com/go/getflashplayer">
</object>
     </td>
   </tr>
   <tr>
     <td>
<object classid="clsid:d27cdb6e-ae6d-11cf-96b8-444553540000" codebase="http://fpdownload.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=8,0,0,0" width=1000 height=366 id="main" align="middle">
  <param name="allowScriptAccess" value="sameDomain">
  <param name="movie" value="img/lotto_main_middle.swf">
  <param name="quality" value="high">
  <param name="wmode" value="transparent">
  <embed src="img/lotto_main_middle.swf" quality="high" width=1000 height=366 name="main" align="middle" allowScriptAccess="sameDomain" type="application/x-shockwave-flash" pluginspage="http://www.macromedia.com/go/getflashplayer">
</object>
     </td>
   </tr>
   <tr>
     <TD background="img/lotto_main_down.gif" width=1000>

        <div id="Layer2" style="position:absolute;top:200px;left:420px;width:600px;height:600px;z-index:1">