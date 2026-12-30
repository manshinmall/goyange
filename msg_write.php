<?php include_once "header.php"; ?>

<?php if(!$_SESSION['member_id']) { ?>
   <script>
     alert("로그인상태에서만 쪽지보내기를 하실 수 있습니다.");
     location.href = "javascript:history.go(-1)";
   </script>
<?php } else { ?>

<?php
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>


<SCRIPT language="javascript">
<!--
 function check() {
	if (document.msg.subject.value == ""){
	    alert ("제목을 입력하세요.") ;
	    document.msg.subject.focus () ;
      return false;
	   }
	else if (document.msg.memo.value == ""){
	    alert ("내용을 입력하세요.") ;
	    document.msg.memo.focus () ;
      return false;
	   }
  }
//-->
</SCRIPT>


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
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>관리자에게 실시간쪽지보내기</b></td>
          </tr>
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

<form name=msg action=msg_write_post.php method='post' style='margin:0px' onsubmit="return check();">
  <input type=hidden name=from_id value="<?= $_SESSION['member_id']?>">
  
<TABLE border=0 bordercolor=black cellspacing="5" cellpadding="0" width="550" border="0" align=center>
     <tr>
        <td align=right colspan=4 height=25>
           <a href="msg_write.php"><b>쪽지보내기</b></a>&nbsp;|&nbsp;
    <?php if($_SESSION['member_id'] == "bimchi") { ?>  <a href="msg_sent.php">보낸쪽지보관함</a>&nbsp;|&nbsp; <?php } ?>
           <a href="msg_list.php">받은쪽지보관함</a>
        </td>
     </tr>
          <tr><td height=10 colspan=3></td></tr>

  <tr>
    <td width=50>&nbsp;</td>
    <td><li>받는이</td>
<?php if($_SESSION['member_id'] == 'bimchi') { ?>
    <td><input class="input_login" type=text name=to_id value="<?=$kjh?>"></td>
<?php } else { ?>
    <td><input type=hidden name=to_id value="bimchi"><b>고양이인쇄 관리자</b> (앞)</td>
<?php } ?>
  </tr>

  <tr>
    <td width=50>&nbsp;</td>
    <td><li>제&nbsp;&nbsp;&nbsp;목</td>
    <td><input class="input_login" type=text name=subject size=56></td>
  </tr>
  <tr>
    <td width=50>&nbsp;</td>
    <td><li>내&nbsp;&nbsp;&nbsp;용</td>
    <td><textarea class="input_login" name=memo cols=55 rows=12></textarea></td>
  </tr>
  <tr>
    <td colspan=3 align=center height=50>
      <input type=submit value='쪽지보내기' style="width:110px;height:30px;border:2px solid lightgrey;background-color:#ffffff;">
    </td>
  </tr>
</table>
</form>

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

<?php  include_once "footer.php";  ?>
<?php } ?>