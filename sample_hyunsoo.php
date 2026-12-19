<?php require_once __DIR__ . '/sample_img.php'; ?>
<?
  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_sample where cata='hyunsoo' ";
  if($Search_Text){
     		$query .= " and pum like '%$Search_Text%' or subject like '%$Search_Text%' "; 

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

   // 한화면에 표시될 페이지수 
  $pagenum = 8; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 
?>


<table width=654>
     <TR><TD height=5></TD></TR>
  <tr>
    <td align=center background="img/bar_8888.gif" height=38 width=650><b><font color=gray>:::::: 현수막 샘플 보기 ::::::</font></b></td>
  </tr>
</table>
<br>

<TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
     <TR><TD height=10></TD></TR>
<? 
  if ($_SESSION['member_id'] == "bimchi" || $_SESSION['member_id'] == "chandjs") {
  echo("        <TR> ");
  echo("            <TD> <p align=center><a href='sample_write.php'>>>현수막샘플입력<<</p> </TD> ");
  echo("          </TR> ");
  }
?>
        </TABLE>

    <table border="0" bordercolor="lightgrey" align="center" width="95%" cellspacing="5" cellpadding="3">
      <tr>
<?

  $query = "select * from Go_sample where cata='hyunsoo' " ; 
	if($Search_Text){ 
     		$query .= " and pum like '%$Search_Text%' or subject like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by no desc";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  while($data = mysql_fetch_array($result)){
?>
<td>
<TABLE WIDTH="600" BORDER="0" align="center" CELLPADDING=0 CELLSPACING=0 valign="top">
    <TR>
      <TD>
<? 
  $kkb = "{$data['size1']}*{$data['size2']}"; // 현수막크기

if("{$data['size1']}*{$data['size2']}" == "$kkb"){?>
         <center>
     <? $__local = sample_local_src($data);
        if ($__local !== '') {
           echo ("<img src='$__local' border='0' width='{$data['size1']}' height='{$data['size2']}'>");
        } else {
           echo ("<div style='display:inline-block;width:{$data['size1']}px;height:{$data['size2']}px;line-height:{$data['size2']}px;background:#f2f2f2;color:#888;font-size:12px;border:1px solid #ddd;text-align:center;'>샘플 준비중</div>");
     } ?>
         <br>[현수막]&nbsp;&nbsp;
    <? if($_SESSION['member_id'] == "bimchi") { ?>
         <a href="sample_edit.php?no=<?= $data['no']?>"><?= $data['pum']?></a> <a href="sample_delete.php?no=<?= $data['no']?>&member_id=<?= $_SESSION['member_id']?>&cata=hyunsoo">[삭제]</a>
    <? } else { ?>
         <?=$data['pum']?>
    <? } ?>
        </center>

<? } else { // 크기가 규격인 500*90일때 ?>
         <center>
     <? $__local = sample_local_src($data);
        if ($__local !== '') {
           echo ("<img src='$__local' border='0' width='500' height='90'>");
        } else {
           echo ("<div style='display:inline-block;width:500px;height:90px;line-height:90px;background:#f2f2f2;color:#888;font-size:12px;border:1px solid #ddd;text-align:center;'>샘플 준비중</div>");
     } ?>
         <br>[현수막]&nbsp;&nbsp;
    <? if($_SESSION['member_id'] == "bimchi") { ?>
         <a href="sample_edit.php?no=<?= $data['no']?>"><?= $data['pum']?></a> <a href="sample_delete.php?no=<?= $data['no']?>&member_id=<?= $_SESSION['member_id']?>&cata=hyunsoo">[삭제]</a>
    <? } else { ?>
         <?=$data['pum']?>
    <? } ?>
        </center>
<?}?>

    </TD>
  </TR>
</TABLE>
  </td>
  </TR> <!-- 내용삭제하면 안됨 -->

  </td>


<?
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

<a href=<?=$PHP_SELF?>?start=<?=$prev?><?=$href?>>[이전]</a> 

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

<a href=<?=$PHP_SELF?>?start=<?=$pages?><?=$href?>>마지막</a> 



<form action=<?=$PHP_SELF?> >
  <input type=hidden name=cata value='<?=$cata?>'>
  <input type="text" name="Search_Text"> 
  <input type="submit" value=' 검색 ' > 
</form> 
</div>