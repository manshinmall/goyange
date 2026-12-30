<?php
   include "lotto_header1.php";
   include "lib/func.php";
   $connect = dbconn();

   $q3 = "select * from Go_lotto_num where 1 order by no desc "; 
   $r3 = mysql_query($q3, $connect); 
   $d3 = mysql_fetch_array($r3);
?>

 <title>고양이로또쿠폰</title>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
 <link rel='stylesheet' type='text/css' href='css.css'>

<script language="JavaScript1.2">
function kim(){
	if(document.form.select3.value == ""){
	  alert("1번정답을 입력하세요.");
	  document.form.select3.focus();
    return false;
	}
  return;
}
</script>


<!---------- 체크박스 선택개수 제한 ----------->
<script language="JavaScript"> 
<!-- 
// 설정 시작 
var maxChecked = 3; 
var totalChecked = 0; 
// 설정 끝 
function CountChecked(field) { 
if (field.checked) 
totalChecked += 1; 
else 
totalChecked -= 1;  
if (totalChecked > maxChecked) { 
alert ("최대 3개 까지만 가능합니다."); 
field.checked = false; 
totalChecked -= 1; 
}  
} 
function ResetCount(){ 
totalChecked = 0; 
} 
//--> 
</script> 

<!---------- 체크박스 선택개수 제한 ----------->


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


<br>
<form name=form action="lotto_step01_post.php" method=post onsubmit="return kim();">
 <input type=hidden name=code value="<?=$code?>">
 <input type=hidden name=cishu value="<?= $d3['cishu']?>">

<table border=0 cellpadding=0 cellspacing=0 align=center background="img/lotto_005.png" width="395" height="45">
  <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          <font size=3><b><?=$d3['cishu']?></b></font>
  </td></tr>
</table>
<br>
<br>

<table border=0 cellpadding=0 cellspacing=0 align=center width="395">
  <tr>
    <Td align=center>
<table id="ta1" width=300 cellpadding=0 cellspacing=0 align=center radius="3" rborder="#ffffff" rbgcolor="#E6E6E6">
  <tr>
    <TD align=center>
<?php
   $q2 = "select * from Go_lotto_num where cishu = '{$d3['cishu']}' "; 
   $r2 = mysql_query($q2, $connect); 
   while($d2 = mysql_fetch_array($r2)) {
?>

<table border=0 width=250 cellpadding=0 cellspacing=0 align=center>
  <tr>
     <td align=center>
        <input type="checkbox" name="no[]" value="<?= $d2['no']?>" onClick="CountChecked(this)">
          <?php $num = explode(",",$d2['lotto_num']); ?>
             <img src="img/ball<?=$num[0]?>.gif">
             <img src="img/ball<?=$num[1]?>.gif">
             <img src="img/ball<?=$num[2]?>.gif">
             <img src="img/ball<?=$num[3]?>.gif">
             <img src="img/ball<?=$num[4]?>.gif">
             <img src="img/ball<?=$num[5]?>.gif">
     </td>
  </tr>
</table>

<?php } ?>

  </TD>
 </tr>
</table>
<script>roundTable("ta1");</script>
   </Td>
  </tr>
 </table>
<br><br>

<?php
   $q1 = "select * from Go_lotto where code = '$code' and cata = '1' "; 
   $r1 = mysql_query($q1, $connect); 
   $d1 = mysql_fetch_array($r1);
?>

 <input type=hidden name=daan1 value="<?= $d1['daan1']?>">
 <input type=hidden name=daan2 value="<?= $d1['daan2']?>">
 <input type=hidden name=daan3 value="<?= $d1['daan3']?>">

<TABLE border=0 width=500 cellpadding=0 cellspacing=0 align=center background="img/lotto_004.png" width="500" height="410">
 <TR>
   <TD valign=top>
<br><br><br><br><br>
<table border=0 width=450 cellpadding=0 cellspacing=0 align=center>
 <?php if($d1['ask3']) { ?>
  <tr>
     <td colspan=2><img src="img/01.gif" align="absmiddle"> <b><?= $d1['ask3']?></b></td>
  </tr>
  <tr height=30>
     <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;정답</td>
     <td><input type=text name=select3 size=20 class="input_login"></td>
  </tr>
 <?php } ?>
 <?php if($d1['ask1']) { ?>
  <tr><td height=20></td></tr>
  <tr height=30>
     <td colspan=2><img src="img/02.gif" align="absmiddle"> <b><?= $d1['ask1']?></b></td>
  </tr>
  <tr height=30>
     <td>&nbsp;</td>
     <td>
        <input type=radio name=select1 value="1"><?= $d1['answer11']?><br>
        <input type=radio name=select1 value="2"><?= $d1['answer12']?><br>
        <input type=radio name=select1 value="3"><?= $d1['answer13']?><br>
        <input type=radio name=select1 value="4"><?= $d1['answer14']?>
     </td>
  </tr>
 <?php } ?>
 <?php if($d1['ask2']) { ?>
  <tr><td height=20></td></tr>
  <tr>
     <td colspan=2><img src="img/03.gif" align="absmiddle"> <b><?= $d1['ask2']?></b></td>
  </tr>
  <tr>
     <td>&nbsp;</td>
     <td>
        <input type=radio name=select2 value="1"><?= $d1['answer21']?><br>
        <input type=radio name=select2 value="2"><?= $d1['answer22']?><br>
        <input type=radio name=select2 value="3"><?= $d1['answer23']?><br>
        <input type=radio name=select2 value="4"><?= $d1['answer24']?>
     </td>
  </tr>
 <?php } ?>
  <tr><td height=20></td></tr>
  <tr>
     <td colspan=2 align=center><input type=submit value=' 확인 '></td>
  </tr>
</table>

   </TD>
  </TR>
</TABLE>

</form>

<?php include "lotto_footer1.php"; ?>