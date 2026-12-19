<? include_once "header.php"; ?>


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
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>개인정보조회 - 비밀번호찾기</b></td>
          </tr>
          <tr><td height=10></td></tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->


<br>

<table id="ta2" width="500" border="0" align=center radius="5" rborder="powderblue" rbgcolor="#ffffff">
 <tr>
  <Td valign="top">


<?
 	$query = "select * from Go_member where email='$email' and member_id='$member_id' and quiz='$quiz' limit 1";
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);

	if(!$data[0]) {
?>
 <br><br><center><font size='2'>입력하신 정보에 해당하는 회원이 없거나, 입력이 옳바르지 않습니다.
 <br><br>다시 한번 확인하여 주시기 바랍니다.</font>
 <br><br><form><INPUT TYPE="button" VALUE="뒤로가기" style="width:110px;height:30px;border:2px solid powderblue;background-color:#ffffff;" onClick="window.location='javascript:history.go(-1)'"></form>
 <br>

<? 	} else {  ?>
     <center>
     <br>
     <table width='250' height='35' bgcolor='#ffffff'>
       <tr>
         <td align='center'><font size='2'><b><?=$data['name']?></b> 님께서 문의하신 비밀번호입니다.</font></td>
       </tr>
     </table>
     
     <br>
     
     <table>
       <tr>
         <td><font size='2'><li> 아 이 디 : 
         <td> <font color='#666'><?=$data['member_id']?></font>
       <tr>
         <td><li> 비밀번호 : 
         <td><font color='#666'><b><?=$data['pw1']?></b></font></font>
     </table>
     <br>
<p><form><INPUT TYPE="button" VALUE="메인으로" style="width:110px;height:30px;border:2px solid powderblue;background-color:#ffffff;" onClick="window.location.replace('main.htm')"></form></p>
<?  }  ?>

   </Td>
 </TR>
</table>
<script>roundTable("ta2");</script>


<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?
    mysql_close($connect);  
    include_once "footer.php";
?> 