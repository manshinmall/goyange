<?php require_once __DIR__ . '/sample_img.php'; ?>
<? include_once "header.php"; ?>

           <Td align=center valign=top>
      <!----- 중간내용  ------>
<?
  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_sample where 1 ";
  if($Search_Text){
     		$query .= " and pum like '%$Search_Text%' "; 

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

   // 한화면에 표시될 페이지수 
  $pagenum = 12; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 
?>


<TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="100%" border="0">
     <TR><TD height=10></TD></TR>
<? 
  if ($_SESSION['member_id'] == "bimchi" || $_SESSION['member_id'] == "chandjs") {
  echo("        <TR> ");
  echo("            <TD> <p align=center><a href='sample_write.php'>>>상품입력<<</p> </TD> ");
  echo("          </TR> ");
  }
?>
        </TABLE>

    <table border="0" bordercolor="lightgrey" align="center" width="95%" cellspacing="5" cellpadding="3">
      <tr>
<?

  $num_per_line = 4 ;
  $i=1; 

  $query = "select * from Go_sample where 1 " ; 
	if($Search_Text){ 
     		$query .= " and pum like '%$Search_Text%' "; 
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
<TABLE WIDTH="150" BORDER="0" align="center" CELLPADDING=0 CELLSPACING=0 valign="top">
  <TR>
   <TD background="img/sp_top.gif" height="10"></TD>
  </TR>
    <TR>
      <TD background="img/sp_middle.gif" height="126">
         <center><a href="sample_view.php?no=<?= $data['no']?>">
     <? $__local = sample_local_src($data);
        if ($__local !== '') {
           echo ("<img src='$__local' border='0' width='120' height='95'></a>");
        } else {
           echo ("<div style='display:inline-block;width:120px;height:95px;line-height:95px;background:#f2f2f2;color:#888;font-size:12px;border:1px solid #ddd;text-align:center;'>샘플 준비중</div></a>");
     } ?>
         <br>[<?= $data['cata']?>]&nbsp;&nbsp;<a href="sample_view.php?no=<?= $data['no']?>"><?= $data['pum']?></a></center>
    </TD>
  <TR>
   <TD background="img/sp_down.gif" height="9"></TD>
  </TR>
</TABLE>
  </td>
  </TR> <!-- 내용삭제하면 안됨 -->

<? } else { ?>

<!---------  이미지크기만큼 새창열기 --------->

<td>
<TABLE WIDTH="150" BORDER="0" align="center" CELLPADDING=0 CELLSPACING=0 valign="top">
  <TR>
   <TD background="img/sp_top.gif" height="10"></TD>
  </TR>
    <TR>
      <TD background="img/sp_middle.gif" height="126">
         <center><a href="sample_view.php?no=<?= $data['no']?>">
     <? $__local = sample_local_src($data);
        if ($__local !== '') {
           echo ("<img src='$__local' border='0' width='120' height='95'></a>");
        } else {
           echo ("<div style='display:inline-block;width:120px;height:95px;line-height:95px;background:#f2f2f2;color:#888;font-size:12px;border:1px solid #ddd;text-align:center;'>샘플 준비중</div></a>");
     } ?>
         <br>[<?= $data['cata']?>]&nbsp;&nbsp;<a href="sample_view.php?no=<?= $data['no']?>"><?= $data['pum']?></a></center>
    </TD>
  <TR>
   <TD background="img/sp_down.gif" height="9"></TD>
  </TR>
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

<a href=<?=$PHP_SELF?>?start=<?=$prev?><?=$href?>>[이전]</a> 

<? 
   for($i=$a; $i<=$b; $i++){ 

     if($start==$i) {?> 
        <b><?=$i?></b> 
     <? } else {  ?> 
       <a href=<?=$PHP_SELF?>?start=<?=$i?><?=$href?>>[<?=$i?>]</a> 
   <? } ?> 

<? } ?> 

<? if($next!=$pages){ ?> 
<a href=<?=$PHP_SELF?>?start=<?=$next?><?=$href?>>[다음]</a> 
<? } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$pages?><?=$href?>>마지막</a> 

<form action=<?=$PHP_SELF?> > 
  <input type="text" name="Search_Text"> 
  <input type="submit" value=' 검색 ' > 
</form> 
</div>

      <!-----// 중간내용  ------>
           </Td>
         </tr>
       </table>    
    </TD>

<? include_once "footer.php";?>