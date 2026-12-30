<?php require_once __DIR__ . '/sample_img.php'; ?>
<?php include "header.php"; ?>
           <Td align=center valign=top>



<!---------- 이미지 lightbox ------------>
<script type="text/javascript" src="lightbox/js/prototype.js"></script>
<script type="text/javascript" src="lightbox/js/scriptaculous.js?load=effects"></script>
<script type="text/javascript" src="lightbox/js/lightbox.js"></script>
<link rel="stylesheet" href="lightbox/css/lightbox.css" type="text/css" media="screen" />
<!----------// 이미지 lightbox ------------>

<?php
  if($cata == 'lighter') {
    $width=150;
    $height=150;  
  } else if($cata == 'ballpen') {
    $width=150;
    $height=145;
  } else if($cata == 'sticker') {
    $width=140;
    $height=90;
  } else if($cata == 'banner') {
    $width=185;
    $height=325;
  } else if($cata == 'buchae') {
    $width=150;
    $height=150;
  } else if($cata == 'calendar' || $cata == 'tissue_gak') {
    $width=150;
    $height=150;
  } else if($cata == 'postit') {
    $width=150;
    $height=150;
  } else if($cata == 'diary') {
    $width=180;
    $height=135;
  } else if($cata == 'invitation') {
    $width=180;
    $height=135;
  } else if($cata == 'ja') {
    $width=150;
    $height=113;
  } else if($cata == 'tissue') {
    $width=150;
    $height=120;
  } else {
    $width=150;
    $height=80;    
  }
?>

<?php
  if($cata == 'banner') {
    $t_width=190;
  } else {
    $t_width=190;
  }
?>


<?php
  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_gift where cata='$cata' ";
  if($Search_Text){
     		$query .= " and pum like '%$Search_Text%' "; 

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

   // 한화면에 표시될 페이지수 
  $pagenum = 18; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 
?>

<?php
  if($cata == "lighter") { $name = '라이타';}
  if($cata == "ballpen") { $name = '볼펜';}
  if($cata == "opener") { $name = '오프너';}
  if($cata == "banner") { $name = '배너(거치대)';}
  if($cata == "buchae") { $name = '부채';}
  if($cata == "calendar") { $name = '달력';}
  if($cata == "postit") { $name = '포스트잇';}
  if($cata == "invitation") { $name = '청첩장';}
  if($cata == "ja") { $name = '홍보용자/줄자';}
  if($cata == "tissue") { $name = '홍보용 물티슈';}
  if($cata == "tissue_gak") { $name = '홍보용 각티슈';}
  if($cata == "diary") { $name = '다이어리';}
?>
<?php require_once __DIR__ . "/product_banner.php";
  $__gift_banner = array(
    'calendar' => 'gift_calendar', 'postit' => 'gift_postit', 'diary' => 'gift_diary',
    'tissue' => 'gift_tissue', 'tissue_gak' => 'gift_tissue_gak', 'buchae' => 'gift_buchae',
    'banner' => 'gift_banner', 'ja' => 'gift_ja', 'invitation' => 'gift_invitation',
  );
  if (isset($__gift_banner[$cata])) echo product_banner($__gift_banner[$cata]);
?>

<p align="center"><!-- 타이틀바 -->
<table width="630" height="45" border="0" cellpadding="0" cellspacing="0">
  <tr> 
    <td width="10"><img src="img/tittle_bar01_left.gif" width="10" height="45"></td>
    <td background="img/tittle_bar_bg.gif">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td><img src="img/contens_t.gif" width="15" height="13" align="absmiddle"> 
            <strong><font color="0"> <?=$name?> 제품 리스트</font></strong></td>
          <td align="right">
		  </td>
        </tr>
      </table></td>
    <td width="10"><img src="img/tittle_bar01_right.gif" width="10" height="45"></td>
  </tr>
</table>
</p>



              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>

<TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="630" border="0">
     <TR><TD height=10></TD></TR>
<?php 
  if ($_SESSION['member_id'] == "bimchi") {
  echo("        <TR> ");
  echo("            <TD> <p align=center><a href='gift_write.php?cata=$cata'>>>판촉물입력<<</p> </TD> ");
  echo("          </TR> ");
  }
?>
        </TABLE>

    <table border="0" bordercolor="lightgrey" align="center" width="95%" cellspacing="5" cellpadding="3">
      <tr>
<?php

  $num_per_line = 3 ;
  $i=1; 

  $query = "select * from Go_gift where cata='$cata' " ; 
	if($Search_Text){ 
     		$query .= " and pum like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by danjia asc";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){

  $mod=($i%$num_per_line); 

  if ($mod==0){
?>
<td valign='top'>
<TABLE WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=0 CELLSPACING=0 valign="top">
     <tr><td background="img/sp_top.gif" width=<?=$t_width?> height=5></td></tr>
     <TD background="img/sp_middle.gif">

         <center>
     <?php $__local = sample_local_src($data, 'upfile_gift');
        if ($__local !== '') {
           echo ("<a href='$__local' rel='lightbox' title='{$data['pum']}'><img src='$__local' border='0' width='$width' height='$height'></a>");
        } else {
           echo ("<div style='width:{$width}px;height:{$height}px;line-height:{$height}px;background:#f2f2f2;color:#888;font-size:12px;border:1px solid #ddd;text-align:center;'>샘플 준비중</div>");
     } ?>

<?php if($cata == 'banner') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="gift_view_banner.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="gift_view_banner.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else if($cata == 'postit') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="postit.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="postit.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else if($cata == 'invitation') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="invitation.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="invitation.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else if($cata == 'diary') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="diary.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="diary.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else if($cata == 'ja') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="ja.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="ja.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else if($cata == 'tissue') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="tissue.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="tissue.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else if($cata == 'tissue_gak') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="tissue_gak.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="tissue_gak.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else {?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="gift_view.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="gift_view.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } ?>



        </center>
   </Td>
     <tr><td background="img/sp_down.gif" width=<?=$t_width?> height=5></td></tr>
    </TD>
</TABLE>
  </td>
  </TR> <!-- 내용삭제하면 안됨 -->

<?php } else { ?>

<!---------  이미지크기만큼 새창열기 --------->

<td>
<TABLE WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=0 CELLSPACING=0 valign="top">
     <tr><td background="img/sp_top.gif" width=<?=$t_width?> height=5></td></tr>
     <TD background="img/sp_middle.gif">

         <center>
     <?php $__local = sample_local_src($data, 'upfile_gift');
        if ($__local !== '') {
           echo ("<a href='$__local' rel='lightbox' title='{$data['pum']}'><img src='$__local' border='0' width='$width' height='$height'></a>");
        } else {
           echo ("<div style='width:{$width}px;height:{$height}px;line-height:{$height}px;background:#f2f2f2;color:#888;font-size:12px;border:1px solid #ddd;text-align:center;'>샘플 준비중</div>");
     } ?>

<?php if($cata == 'banner') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="gift_view_banner.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="gift_view_banner.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else if($cata == 'postit') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="postit.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="postit.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else if($cata == 'invitation') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="invitation.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="invitation.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else if($cata == 'diary') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="diary.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="diary.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else if($cata == 'ja') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="ja.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="ja.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else if($cata == 'tissue') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="tissue.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="tissue.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else if($cata == 'tissue_gak') { ?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="tissue_gak.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="tissue_gak.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } else {?>
<table WIDTH="<?=$t_width?>" BORDER="0" align="center" CELLPADDING=2 CELLSPACING=2 valign="top">
  <tr><td align=center><a href="gift_view.php?no=<?= $data['no']?>&cata=<?=$cata?>"><b><?= $data['pum']?></b></a></td></tr>
  <tr><td align=center>￦ <?=$data['danjia']?>원/개</td></tr>
  <tr><td align=center>
  <a href="gift_view.php?no=<?= $data['no']?>&cata=<?=$cata?>"><img src="img/jumun.gif" border="0"></a></td></tr>
</table>
<?php } ?>

         </center>

   </Td>
     <tr><td background="img/sp_down.gif" width=<?=$t_width?> height=5></td></tr>
    </TD>
</TABLE>
  </td>

<!---------//  이미지크기만큼 새창열기 --------->

<?php
   }
 $i++; 
  }
?>

</table>

<br>


<div align="center">
<?php 
    $a = $start - 5; 
    $b = $start + 5; 

    if($a<1) $a = 1; 
    if($b>$pages) $b = $pages; 

    $prev = $start - 10; 
    $next = $start + 10; 

    if($prev<=1) $prev = 1; 
    if($next>=$pages) $next = $pages; 
?> 

<?php if($prev!=1){ ?> 
<a href=<?=$PHP_SELF?>?start=1<?=$href?>>맨처음</a> 
<?php } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$prev?><?=$href?>&cata=<?=$cata?>>[이전]</a> 

<?php 
   for($i=$a; $i<=$b; $i++){ 

     if($start==$i) {?> 
        <b><?=$i?></b> 
     <?php } else {  ?> 
       <a href=<?=$PHP_SELF?>?start=<?=$i?>&cata=<?=$cata?><?=$href?>>[<?=$i?>]</a> 
   <?php } ?> 

<?php } ?> 

<?php if($next!=$pages){ ?> 
<a href=<?=$PHP_SELF?>?start=<?=$next?><?=$href?>>[다음]</a> 
<?php } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$pages?><?=$href?>&cata=<?=$cata?>>마지막</a> 


<!---- 삭제
<form action=<?=$PHP_SELF?> >
  <input type=hidden name=cata value='<?=$cata?>'>
  <input class="input_login" type="text" name="Search_Text"> 
  <input class="input_login" type="submit" value=' 검색 ' > 
</form> 
------>
</div>


<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>



           </Td>
         </tr>
       </table>
    </TD>              
<?php include_once "footer.php";?>