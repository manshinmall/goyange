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

<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=3></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=600 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>공지사항</b></td>
          </tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->


<br><br>

<table id="ta2" width="630" border="0" align=center radius="4" rborder="powderblue" rbgcolor="#ffffff">
 <tr>
  <Td valign="top">


<?php
  $query = "select * from Go_china where no = '$no' " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result)
?> 

<TABLE border=0 bordercolor=lightgrey align="center" width="620" cellpadding=2 cellspacing=3 bgcolor=white>

     <tr height=30>
        <td width="%" align=center bgcolor='#EEF2FE'><b>제&nbsp;&nbsp;목</b></td>     <td colspan=5>&nbsp;&nbsp;&nbsp;&nbsp;<?= $data['subject']?></td>	 
     </tr>
   <tr height="30">
     <td width="100" align=center bgcolor='#EEF2FE'><b>분&nbsp;&nbsp;류</b></td>     <td>&nbsp;&nbsp;&nbsp;&nbsp;<?= $data['cata']?></td>	 
     <td width="100" align=center bgcolor='#EEF2FE'><b>조회수</b></td>              <td>&nbsp;&nbsp;&nbsp;&nbsp;<?= $data['hit']?></td>
     <td width="100" align=center bgcolor='#EEF2FE'><b>등록일</b></td>             <td>&nbsp;&nbsp;&nbsp;&nbsp;<?=substr($data['regdate'],0,10)?></td>
   </tr>
   <tr height="1">
     <td colspan="2" height="1" background="img/dotline.gif"></td>
   </tr>
   </tr>
	      <td colspan=2>
	      <table width=90% border=0 align=center>
          <tr>
   <?php $data['memo'] = str_replace(" ", "&nbsp;", $data['memo']); ?>
             <td height="100" valign=top><br><?=nl2br($data['memo'])?><br></td>
          </tr>
          <tr><td height=20></td></tr>
	      </table>
	      </td>
   </tr>
</TABLE>

<table border=0 width=620>
 <tr>
   <td align=left>&nbsp;&nbsp;&nbsp;<a href='china_list.php'><img src='img/list.gif' border=0></a></td>
<?php if ($member_id == "bimchi" || $member_id == "chandjs") { ?>
   <td align=right>&nbsp;&nbsp;&nbsp;<a href='china_edit.php?no=<?=$no?>'><img src='img/modify.gif' border=0></a>
   &nbsp;<a href='delete_china_list.php?no=<?=$no?>'><img src='img/delete.gif' border=0></a>
 <?php if($data['level']==0) { ?>
   &nbsp;<a href='china_write.php?no=<?=$no?>&top=<?=$data['top']?>&level=<?=$data['level']+1?>'><img src='img/write.gif' border=0></a>
 <?php } ?>
<?php } else { echo "&nbsp;"; }?>
   </td>
 </tr>
</table>


   </Td>
 </TR>
</table>
<script>roundTable("ta2");</script>

<br>

<table id="ta4" width="630" border="0" align=center radius="4" rborder="powderblue" rbgcolor="#ffffff">
   <tr height=25>
     <td width=60 align=center><b>이름</b>
     <td align=center><b>내 용</b>
     <td width=80 align=center><b>시간</b>
   </tr>
<?php
  $q = "select * from Go_china_comment where parent='{$data['no']}' order by regdate asc " ;
  $r = mysql_query($q, $connect); 
  while($d = mysql_fetch_array($r)){
?>
   <tr height=20>
     <td width=60><?=$d['name']?>
     <td><?=nl2br($d['memo'])?>
         <a href="delete_comment.php?no=<?= $d['no']?>&parent=<?= $data['no']?>">ⓧ</a>
     <td width=80><?=substr($d['regdate'],0,10)?>
   </tr>
<?php } ?>
</table>


<script>roundTable("ta4");</script>
<br>

<Form action=china_comment_post.php method=post>
 <input type=hidden name=parent value='<?=$data['no']?>'>
<table id="ta3" width="630" border="0" align=center radius="4" rborder="powderblue" rbgcolor="#ffffff">
   <tr>
     <td width=60>짧은답글
     <td width=100>Name : <input type=text name=name size=10><br>
         PW   : <input type=password name=password size=10><br>
     <td><textarea name=memo cols=10 rows=5 style='width:100%'></textarea>
     <td width=70> <input type=submit value='글쓰기'>
   </tr>
</table>
<script>roundTable("ta3");</script>
</Form>


<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
  // 조회수 올리기
  $cnt = $data['hit'];
  $hit = $cnt + 1 ;
  $q2 = "update Go_china set
            hit='$hit'
            where no='$no' ";
	mysql_query($q2, $connect); 

    mysql_close($connect);
    include_once "footer.php"; 
?> 