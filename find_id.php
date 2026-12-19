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
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>개인정보조회 - 아이디찾기</b></td>
          </tr>
          <tr><td height=15></td></tr>
          <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 개인정보조회</td></tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->


<br>

<table id="ta2" width="580" border="0" align=center radius="5" rborder="powderblue" rbgcolor="#ffffff">
          <tr><td height=8></td></tr>
 <tr><td align=center><img src="img/findid-34.gif"></td></tr>
          <tr><td height=8></td></tr>
 <tr>
  <Td valign="top" align=center>



<FORM name="find_info" action="find_id_post.php" method="post">

<Table border="0" width="460" align="center" cellSpacing="3" cellPadding="3" >
 <tr><td align=right colspan=2><a href='find_info.php'><b>비밀번호찾기</b></a></td></tr>
 <br>
 <tr height="25">
	<td width="100"><li> 비밀번호
	<td><input class="input_login" type="password" name="pw1" size="12">
 <tr>
	<td><li> 이메일
	<td><input class="input_login" type="text" name="email" size="20">
 <tr>
	<td valign=top><li> 비번확인퀴즈
	<td><input class="input_login" type="text" name="quiz" size="15" maxlength="13">
	     ※ 회원가입시 입력한 주민번호뒷 7자리
</Table> 


<br><center><input type="submit" value='조회하기' onclick="return validate();" style="width:110px;height:30px;border:2px solid powderblue;background-color:#ffffff;"></center>

</form>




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
