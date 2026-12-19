<!---------- 이미지 lightbox ------------>
<script type="text/javascript" src="lightbox/js/prototype.js"></script>
<script type="text/javascript" src="lightbox/js/scriptaculous.js?load=effects"></script>
<script type="text/javascript" src="lightbox/js/lightbox.js"></script>
<link rel="stylesheet" href="lightbox/css/lightbox.css" type="text/css" media="screen" />
<!----------// 이미지 lightbox ------------>

<?
  if($cata == 'namecard') {
    $width=150;
    $height=100;  
  } else if($cata == 'jundan') {
    $width=110;
    $height=150;
  } else if($cata == 'note') {
    $width=110;
    $height=150;
  } else if($cata == 'sticker') {
    $width=140;
    $height=90;
  } else if($cata == 'magnet') {
    $width=150;
    $height=150;
  } else if($cata == 'ncr') {
    $width=150;
    $height=150;
  } else {
    $width=150;
    $height=80;    
  }
?>

<?
  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_sample where cata='$cata' ";
  if($Search_Text){
     		$query .= " and pum like '%$Search_Text%' or subject like '%$Search_Text%' "; 

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  if($cata == "note") {
     $mintae = 200 ;
  } else if($cata == "namecard_chinese"){
     $mintae = 30 ;  
  } else {
     $mintae = 30 ;
  }

   // 한화면에 표시될 페이지수 
  $pagenum = $mintae; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 
?>

<table width=654>
     <TR><TD height=5></TD></TR>
  <tr>
    <td align=center background="img/bar_8888.gif" height=38 width=650><b><font color=gray>:::::: 샘플보기 ::::::</font></b></td>
  </tr>
</table>


<br>

              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>

<TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="630" border="0">
     <TR><TD height=10></TD></TR>
<? 
  if ($_SESSION['member_id'] == "bimchi") {
  echo("        <TR> ");
  echo("            <TD> <p align=center><a href='sample_write.php?cata=$cata'>>>상품입력<<</p> </TD> ");
  echo("          </TR> ");
  }
?>
        </TABLE>

    <table border="0" bordercolor="lightgrey" align="center" width="95%" cellspacing="5" cellpadding="3">
      <tr>
<?

  $num_per_line = 3 ;
  $i=1; 

  $query = "select * from Go_sample where cata='$cata' " ; 
	if($Search_Text){ 
     		$query .= " and pum like '%$Search_Text%' or subject like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by no desc";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){

  $mod=($i%$num_per_line); 

  if ($mod==0){
?>
<td>
<TABLE WIDTH="190" BORDER="0" align="center" CELLPADDING=0 CELLSPACING=0 valign="top">
     <tr><td background="img/sp_top.gif" width=190 height=5></td></tr>
     <TD background="img/sp_middle.gif">

         <center>
     <? $__up = trim($data['upfile']); $__lk = trim($data['link']); $__local = '';
        if ($__up !== '' && is_file(__DIR__ . '/upfile/' . $__up)) {
           $__local = 'upfile/' . $__up;
        } elseif ($__lk !== '' && preg_match('#^(?:https?://)?bimchi\.woweb\.net/goprint/(.+)$#i', $__lk, $__m) && is_file(__DIR__ . '/' . trim($__m[1]))) {
           $__local = trim($__m[1]);
        }
        if ($__local !== '') {
           echo ("<a href='$__local' rel='lightbox' title='{$data['pum']}'><img src='$__local' border='0' width='$width' height='$height'></a>");
        } else {
           echo ("<div style='width:{$width}px;height:{$height}px;line-height:{$height}px;background:#f2f2f2;color:#888;font-size:12px;border:1px solid #ddd;text-align:center;'>샘플 준비중</div>");
     } ?>

         <br><br>&nbsp;&nbsp;<a href="sample_view.php?no=<?= $data['no']?>"><?= $data['pum']?>

        </center>
   </Td>
     <tr><td background="img/sp_down.gif" width=190 height=5></td></tr>
    </TD>
</TABLE>
  </td>
  </TR> <!-- 내용삭제하면 안됨 -->

<? } else { ?>

<!---------  이미지크기만큼 새창열기 --------->

<td>
<TABLE WIDTH="190" BORDER="0" align="center" CELLPADDING=0 CELLSPACING=0 valign="top">
     <tr><td background="img/sp_top.gif" width=190 height=5></td></tr>
     <TD background="img/sp_middle.gif">

         <center>
     <? $__up = trim($data['upfile']); $__lk = trim($data['link']); $__local = '';
        if ($__up !== '' && is_file(__DIR__ . '/upfile/' . $__up)) {
           $__local = 'upfile/' . $__up;
        } elseif ($__lk !== '' && preg_match('#^(?:https?://)?bimchi\.woweb\.net/goprint/(.+)$#i', $__lk, $__m) && is_file(__DIR__ . '/' . trim($__m[1]))) {
           $__local = trim($__m[1]);
        }
        if ($__local !== '') {
           echo ("<a href='$__local' rel='lightbox' title='{$data['pum']}'><img src='$__local' border='0' width='$width' height='$height'></a>");
        } else {
           echo ("<div style='width:{$width}px;height:{$height}px;line-height:{$height}px;background:#f2f2f2;color:#888;font-size:12px;border:1px solid #ddd;text-align:center;'>샘플 준비중</div>");
     } ?>

         <br><br>&nbsp;&nbsp;<a href="sample_view.php?no=<?= $data['no']?>"><?= $data['pum']?>
         </center>

   </Td>
     <tr><td background="img/sp_down.gif" width=190 height=5></td></tr>
    </TD>
</TABLE>
  </td>

<!---------//  이미지크기만큼 새창열기 --------->

<?
   }
 $i++; 
  }
?>

</table>

<br>


<div align="center">
<? 
    $a = $start - 5; 
    $b = $start + 5; 

    if($a<1) $a = 1; 
    if($b>$pages) $b = $pages; 

    $prev = $start - 10; 
    $next = $start + 10; 

    if($prev<=1) $prev = 1; 
    if($next>=$pages) $next = $pages; 
?> 

<? if($prev!=1){ ?> 
<a href=<?=$PHP_SELF?>?start=1<?=$href?>>맨처음</a> 
<? } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$prev?><?=$href?>&cata=<?=$cata?>>[이전]</a> 

<? 
   for($i=$a; $i<=$b; $i++){ 

     if($start==$i) {?> 
        <b><?=$i?></b> 
     <? } else {  ?> 
       <a href=<?=$PHP_SELF?>?start=<?=$i?>&cata=<?=$cata?><?=$href?>>[<?=$i?>]</a> 
   <? } ?> 

<? } ?> 

<? if($next!=$pages){ ?> 
<a href=<?=$PHP_SELF?>?start=<?=$next?><?=$href?>>[다음]</a> 
<? } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$pages?><?=$href?>&cata=<?=$cata?>>마지막</a> 



<form action=<?=$PHP_SELF?> >
  <input type=hidden name=cata value='<?=$cata?>'>
  <input class="input_login" type="text" name="Search_Text"> 
  <input class="input_login" type="submit" value=' 검색 ' > 
</form> 
</div>


<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>