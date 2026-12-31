<?php include_once "header.php"; ?>

<script type="text/javascript">
function validate() {
 if (document.memberForm.pw1.value.length < 4) {
  alert ("비밀번호는 최소4자 이상입니다.");
  document.memberForm.pw1.value = "";
  document.memberForm.pw2.value = "";
  document.memberForm.pw1.focus();
  return false;
 } else if (document.memberForm.pw2.value == "") {
  alert ("비밀번호를 입력해 주세요.");
  document.memberForm.pw2.focus();
  return false;
 } else if (document.memberForm.pw1.value != document.memberForm.pw2.value) {
  alert ("비밀번호가 서로 다릅니다.");
  document.memberForm.pw1.value = "";
  document.memberForm.pw2.value = "";
  document.memberForm.pw1.focus();
  return false;
 } else if (document.memberForm.name.value == "") {
  alert ("이름(또는 상호명)을 입력해 주세요.");
  document.memberForm.name.focus();
  return false;
 } else if (document.memberForm.name.value.length < 2) {
  alert ("이름(또는 상호명)은 최소4자 이상입니다.");
  document.memberForm.name.value = "";
  document.memberForm.name.focus();
  return false;
 } else if (document.memberForm.hp.value == "") {
  alert ("문자발송용 핸드폰번호를 반드시 입력해 주세요.");
  document.memberForm.hp.focus();
  return false;
} else if (document.memberForm.hp.value.length < 10) {
  alert ("핸드폰번호가 틀립니다.");
  document.memberForm.hp.value = "";
  document.memberForm.hp.focus();
  return false;
 } else if (document.memberForm.email.value == "") {
  alert ("시안받을 이메일 주소를 꼭 입력해 주세요.");
  document.memberForm.email.focus();
  return false;
 } else if (document.memberForm.email.value.length <= 6 || document.memberForm.email.value.indexOf ('@',0) == -1 || document.memberForm.email.value.indexOf ('.',0) == -1) {
  alert ("이메일형식이 올바르지 않습니다.");
  document.memberForm.email.focus();
  return false;
 } else if (document.memberForm.addr.value == "" ) {
  alert ("주소를 입력해 주세요.");
  document.memberForm.addr.focus();
  return false;
 } else if (document.memberForm.addr2.value == "" ) {
  alert ("상세주소를 입력해 주세요.");
  document.memberForm.addr2.focus();
  return false;
} else if (document.memberForm.addr.value.length < 10) {
  alert ("주소가 너무 짧네요~");
  document.memberForm.addr.value = "";
  document.memberForm.addr.focus();
  return false;
} else if (document.memberForm.quiz.value == "") {
  alert ("비밀번호찾을 때 필요한 주민번호뒷자리를 입력해주세요.");
  document.memberForm.quiz.focus();
  return false;

 } else {
  document.memberForm.submit();
 }
}

function idCheckClick() {
 objForm = event.srcElement.form;
 
/* if(objForm.member_id.value == "") {
  alert("ID를 입력해 주세요");
  objForm.member_id.focus();
  return;
 }*/

 var ChkURL='idchk.php';
 window.open(ChkURL,'idChk','width=400,height=300')
}
</script>


<?php if ($_SESSION['member_id'] != $u_id ) { ?>
  <script>
    alert ("비정상적인 접근입니다.");
    location.href='javascript:history.go(-1)';
  </script>
<?php  } else {   ?>


           <Td align=center valign=top>
      <!----- 중간내용  ------>       


<?php
if ($_POST['isPostBack'] == true) {

 $query = "update Go_member set
                addr='$addr',addr2='$addr2',tel='$tel', hp='$hp', pw1='$pw2', pw2='$pw2', name='$name', 
                email='$email', quiz='$quiz',
                ip='$REMOTE_ADDR'
                where member_id='$member_id' ";
  mysql_query($query, $connect); 
?>

<script type="text/javascript">
 alert("수정이 완료되었습니다.");
 location.href("join_edit.php?member_id=<?=$member_id?>");
</script>


<?php
} else {
?>

</head>

<?php
	$query = "select * from Go_member where member_id='$member_id'";
	$result = mysql_query($query, $connect);
	$data = mysql_fetch_array($result);
?>

<!----- 중간 상단 배너
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>회원정보수정</b></td>
          </tr>
          <tr><td height=15></td></tr>
          <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 회원정보수정</td></tr>
        </TABLE>
// 중간 상단 배너 ---->


  <table border=0 bordercolor=red width="660" align="center" bgcolor=#f9f9f9 cellspacing=0 cellpadding=0> 
    <tr>
       <td align=center><img src="img/mmb-joinedit.gif"></td>
    </tr>
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 회원정보수정&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>



              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>



<FORM name="memberForm" action="" method="post" onsubmit="return validate();">
<Table border="0" bordercolor="#fgfgfg" width="600" bgcolor="" align="center" cellSpacing="0" cellPadding="5" >
	<input type="hidden" name="isPostBack" value="false">

 <tr>
   <td width="120"><img src="img/join_image.gif"></td>
   <td colspan=10><img src="img/joinedit_text.gif"></td>
 </tr>
 <tr><td height=5></td></tr>
 <tr><td><img src="img/icon_orange.gif"> &nbsp; <img src="img/joinedit_title_00.gif"></td></tr>
 <tr><td height=5></td></tr>
 <tr height=35> 
 	 <td width="600" colspan=8 height="6" background="img/pattern_green.gif"><img src="img/space.gif" width="1" height="6"></td> 
 </tr> 

 <tr height="35">
	<td width="100"><li> 아이디</td>
	<td><?=$data['member_id']?></td>
 	<td><li> 이름 (상호명)</td>
	<td><input class="input_login" type="text" name="name" size="20" value='<?= $data['name']?>'></td>

 </tr>
    <tr>
	<td> <li> 비밀번호</td>
	<td><input class="input_login" type="password" name="pw1" size="12" value='<?= $data['pw1']?>'></td>
	<td width="120"><li> 비밀번호 재입력</td>
	<td><input class="input_login" type="password" name="pw2" size="12" value='<?= $data['pw2']?>'></td>
    </tr>
    <tr>
	<td><li> 전화번호</td>
	<td colspan=""><input class="input_login" type="text" name="tel" size="15" maxlength="13" value='<?= $data['tel']?>'></td>
	<td><li> 핸드폰</td>
	<td colspan=""><input class="input_login" type="text" name="hp" size="15" maxlength="13" value='<?= $data['hp']?>'></td><br>
    </tr>
    <tr>
	<td><li> 이메일</td>
	<td colspan="3"><input class="input_login" type="text" name="email" size="30" value='<?= $data['email']?>'></td>
    </tr>
    <tr height="30" valign="middle">
	<td valign="middle"><li> 주소</td>
	<td valign="middle" colspan="3">

<!--- 우편번호검색 삽입 ---->
   <input class="input_login" type="text" name="addr" size="50" value='<?= $data['addr']?>'><a href='#' onclick="window.open('findzip.php','주소검색','width=500, height=500, scrollbars=yes')"><input type=button value='주소검색'></a><br> 
   <input class="input_login" type="text" name="addr2" size="40" value='<?= $data['addr2']?>'><br> 
<!---// 우편번호검색 삽입 ---->

	</td>
    </tr>
    <tr>
	<td><li> 주민번호뒷7자리</td>
	<td colspan="3"><input class="input_login" type="text" name="quiz" size="15" maxlength="7" value='<?= $data['quiz']?>'><br>
			※ 비밀번호찾기 시 필요하니 정확히 입력해주세요!</td>
    </tr>
    <tr>
      <td height="35" valign="middle"><li> 적립포인트</td>
      <td colspan="3"><?=number_format((float)$data['point'])?> P</td>
    </tr>
</Table>
<p align=center><input type="submit" value='수정하기' style="width:120px;height:30px;"></p>

</Form>


<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>


<?php
  }
?>
<?php
   mysql_close($connect);
?>
      <!-----// 중간내용  ------>
           </Td>
         </tr>
       </table>    
    </TD>

<?php include_once "footer.php";?>
<?php } ?>