<?php include_once 'header.php'; ?>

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

<!----- 중간 상단 배너
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0" align=center>
          <tr><td height=10></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=600 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>받은쪽지 내용보기</b></td>
          </tr>
          <tr><td height=10></td></tr>
        </TABLE>
// 중간 상단 배너 ---->


  <table border=0 bordercolor=red width="660" align="center" bgcolor=#f9f9f9 cellspacing=0 cellpadding=0> 
    <tr>
       <td align=center><img src="img/mmb-msg.gif"></td>
    </tr>
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 쪽지보관함&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>

              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>

<?php
  $query = "select * from Go_msg where no = '$no' " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result)
?> 

<TABLE border=0 bordercolor=lightgrey align="center" width="550" cellpadding=2 cellspacing=3>
     <tr>
        <td><img src="img/zzokji81.gif"></td>
        <td align=right colspan=3 height=25>
           <a href="msg_write.php">쪽지보내기</a>&nbsp;|&nbsp;
    <?php if($_SESSION['member_id'] == "bimchi") { ?>  <a href="msg_sent.php">보낸쪽지보관함</a>&nbsp;|&nbsp; <?php } ?>
           <a href="msg_list.php"><b>받은쪽지보관함</b></a>
        </td>
     </tr>
 <tr height=35> 
 	 <td width="600" colspan=8 height="6" background="img/pattern_purple.gif"><img src="img/space.gif" width="1" height="6"></td> 
 </tr> 
     <tr height=30>
        <td width="10%" align=center bgcolor='#EEF2FE'><b>제&nbsp;&nbsp;목</b></td>     
        <td colspan=3>&nbsp;&nbsp;&nbsp;&nbsp;<?=$data['subject']?></td>	 
     </tr>
   <tr height="1">
     <td colspan="4" height="1" background="img/dotline.gif"></td>
   </tr>
     <tr height=30>
        <td width="10%" align=center bgcolor='#EEF2FE'><b>보낸이</b></td>     
        <td>&nbsp;&nbsp;&nbsp;&nbsp;<?php if($_SESSION['member_id'] == "bimchi") { ?><a href="msg_write.php?kjh=<?= $data['from_id']?>"><?= $data['from_id']?></a><?php } else { ?>관리자<?php } ?></td>	 
	      <td width="20%" align=center bgcolor='#EEF2FE'><b>받은날짜</b></td>             
	      <td width="30%">&nbsp;&nbsp;&nbsp;&nbsp;<?=substr($data['regdate'],0,10)?></td>
   </tr>
   <tr height="1">
     <td colspan="4" height="1" background="img/dotline.gif"></td>
   </tr>
   </tr>
	      <td colspan=4>
	      <table width=90% border=0 align=center>
          <tr>
   <?php $data['memo'] = str_replace(" ", "&nbsp;", $data['memo']); ?>
             <td height="100" valign=top><br><?=nl2br($data['memo'])?><br></td>
          </tr>
          <tr><td height=10></td></tr> 
	      </table>
	      </td>
   </tr>
   <tr>
     <td align=center colspan=10><a href="msg_write.php?kjh=<?= $data['from_id']?>">[답장하기]</a></td>
   </tr>
     <tr><td height=10></td></tr> 
     <tr align="center">
          <td colspan=4 height=1 bgcolor="lightgrey"></td>
     </tr>
</TABLE>

<table width=550>
 <tr>
   <td align=left><a href='msg_list.php'><img src='img/list.gif' border=0></a></td>
   <td align=right>&nbsp;<a href='delete_msg_list.php?no=<?=$no?>&del=rbox' onclick="return confirm('정말 삭제할까요?');"><img src='img/delete.gif' border=0></a></td>
 </tr>
</table>



<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>

<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
  // 조회수 올리기
  $cnt = $data['count'];
  $count = $cnt + 1 ;
  $q2 = "update Go_msg set
            count='$count'
            where no='$no' ";
	mysql_query($q2, $connect); 

    mysql_close($connect);
    include_once "footer.php"; 
?> 