<?php include_once "header.php"; ?>

<?php
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>


<!---------- 테두리 둥글게 ------------>
<Script>
function roundTable(objID) {
var obj = document.getElementById(objID);
var Parent, objTmp, Table, TBody, TR, TD;
var bdcolor, bgcolor, Space;
var trIDX, tdIDX, MAX;
var styleWidth, styleHeight;

// get parent node
Parent = obj.parentNode;
objTmp = document.createElement('SPAN');
Parent.insertBefore(objTmp, obj);
Parent.removeChild(obj);

// get attribute
bdcolor = obj.getAttribute('rborder');
bgcolor = obj.getAttribute('rbgcolor');
radius = parseInt(obj.getAttribute('radius'));
if (radius == null || radius < 1) radius = 1;
else if (radius > 6) radius = 6;

MAX = radius * 2 + 1;

/*
create table {{
*/
Table = document.createElement('TABLE');
TBody = document.createElement('TBODY');

Table.cellSpacing = 0;
Table.cellPadding = 0;

for (trIDX=0; trIDX < MAX; trIDX++) {
TR = document.createElement('TR');
Space = Math.abs(trIDX - parseInt(radius));
for (tdIDX=0; tdIDX < MAX; tdIDX++) {
TD = document.createElement('TD');

styleWidth = '1px'; styleHeight = '1px';
if (tdIDX == 0 || tdIDX == MAX - 1) styleHeight = null;
else if (trIDX == 0 || trIDX == MAX - 1) styleWidth = null;
else if (radius > 2) {
if (Math.abs(tdIDX - radius) == 1) styleWidth = '2px';
if (Math.abs(trIDX - radius) == 1) styleHeight = '2px';
}

if (styleWidth != null) TD.style.width = styleWidth;
if (styleHeight != null) TD.style.height = styleHeight;

if (Space == tdIDX || Space == MAX - tdIDX - 1) TD.style.backgroundColor = bdcolor;
else if (tdIDX > Space && Space < MAX - tdIDX - 1) TD.style.backgroundColor = bgcolor;

if (Space == 0 && tdIDX == radius) TD.appendChild(obj);
TR.appendChild(TD);
}
TBody.appendChild(TR);
}

/*
}}
*/

Table.appendChild(TBody);

// insert table and remove original table
Parent.insertBefore(Table, objTmp);
}
</Script>
<!---------- 테두리 둥글게 끝 ------------>


   <Td align=center valign=top>

<!--- 내용시작 ------->

<?php
  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_china where 1 ";
  if($Search_Text){
     		$query .= " and subject like '%$Search_Text%' "; 

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  $query = "select * from Go_china " ; 
  $r = mysql_query($query, $connect); 
  $d = mysql_fetch_array($r);



   // 한화면에 표시될 페이지수 
  $pagenum = 15; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>


<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>공지사항</b></td>
          </tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->


<br><br>

<table id="ta2" width="630" border="0" align=center radius="3" rborder="powderblue" rbgcolor="#ffffff">
 <tr>
  <Td valign="top">


<TABLE border=0 bordercolor=blue align="center" width="620" background="img/title_bg1.gif">
<?php if ($_SESSION['member_id'] == "bimchi" || $_SESSION['member_id'] == "chandjs") { ?>
     <tr>
        <td align=right colspan=6><a href="china_write.php">글쓰기</a></td>
     </tr>
<?php } else { echo "&nbsp;" ; } ?>
     <tr align="center">
          <td colspan="6" bgcolor="lightgrey"></td>
     </tr>
   <tr align="center" height="30">
	      <td width="8%"><b>No.</b>	
	      <td width="8%"><b>이름</b>
	      <td width="8%"><b>분류</b>
        <td width=""><b>제목</b>	 
	      <td width="8%"><b>조회수</b>
	      <td width="15%"><b>등록일</b>
   </tr>
   <tr>
     <td colspan=6 height=1 bgcolor=lightgrey></td>
   </tr>
  </TABLE>

<?php
  $query = "select * from Go_china where 1 " ; 
	if($Search_Text){ 
     		$query .= " and subject like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by top desc, level asc ";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  $cnt = 0;
  while($data = mysql_fetch_array($result)){
?> 

  <?php
    if($cnt%2==0) { 
      $kk = "#ffffff" ; 
      } else { 
      $kk = "#f5f5f5" ;
      }
  ?>

<div align="center">
  <table border=0 cellpadding=0 cellspacing=0 bordercolor=red width="620" align="center"> 
    <tr height=30 bgcolor=<?=$kk?>>
	      <td width="8%" align=center><?=$total - $cnt - (($start-1)*$pagenum) ?>	</td>
	      <td width="8%" align=center><?= $data['name']?></td>
	      <td width="8%" align=center><?= $data['cata']?></td>
	      <td width="">
    <?php for($i=1;$i<=$data['level'];$i++) echo "&nbsp; <font color=blue>[답글]</font> "; ?>
	        <a href="china_view.php?no=<?= $data['no']?>"><?= $data['subject']?> <?php if($data['comment']) { ?> <span style="font-size:8pt;">[<?= $data['comment']?>]</span> <?php } ?></a></td>
	      <td width="8%" align=center><?= $data['hit']?></td>
	      <td width="15%" align=center><?=substr($data['regdate'],0,10)?></td>
<?php
   if ($_SESSION['member_id'] == "bimchi") {
         echo " <td width='3%' align='center'><a href='delete_china_list.php?no={$data['no']}'>D</td> ";
       }
?>
   </tr>



   </table>

<?php $cnt++ ;  }   ?>
   <table>
     <tr align="center">
          <td width=650 height=5 bgcolor="#ffffff"></td>
     </tr>
     <tr align="center">
          <td width=650 height=1 bgcolor="lightgrey"></td>
     </tr>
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

<a href=<?=$PHP_SELF?>?start=<?=$prev?><?=$href?>>[이전]</a> 

<?php 
   for($i=$a; $i<=$b; $i++){ 

     if($start==$i) {?> 
        <b><?=$i?></b> 
     <?php } else {  ?> 
       <a href=<?=$PHP_SELF?>?start=<?=$i?><?=$href?>>[<?=$i?>]</a> 
   <?php } ?> 

<?php } ?> 

<?php if($next!=$pages){ ?> 
<a href=<?=$PHP_SELF?>?start=<?=$next?><?=$href?>>[다음]</a> 
<?php } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$pages?><?=$href?>>마지막</a> 

<form action=<?=$PHP_SELF?> > 
  <input type="text" name="Search_Text"> 
  <input type="submit" value=' 검색 ' > 
</form> 
</div>


   </Td>
 </TR>
</table>
<script>roundTable("ta2");</script>


<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
    mysql_close($connect);  
    include_once "footer.php"; 
?> 