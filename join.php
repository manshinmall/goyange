<? include_once "header.php"; ?>

<? include_once "lib/ip_block.php"; ?>

<? if ($_SESSION['member_id']) { ?>
  <script>
    alert ("이미 가입된 회원입니다.");
    location.href='javascript:history.go(-1)';
  </script>
<?  } else {   ?>


           <Td align=center valign=top>
      <!----- 중간내용  ------>       

<?
if ($_POST['isPostBack'] == true) {



 $regdate = date("Y-m-d H:i:s");
 $query = "insert into Go_member(addr, addr2, tel, hp, member_id, pw1, pw2, name, email, quiz, point, last_login, chu1000, regdate, ip) 
           values('$addr','$addr2','$tel','$hp','$member_id','$pw1','$pw2','$name','$email','$quiz','$point','$last_login','$chu1000','$regdate','$REMOTE_ADDR' ) ";
 $result = mysql_query($query) or die(mysql_error());



$_to = "smoney@paran.com,bimchi@nate.com";
$title = " $member_id Membership_Joining ";


$message = "name : $name \r\n";
$message .= "hp : $hp \r\n";
$message .= "email : $email \r\n";
$message .= "chu1000 : $chu1000 \r\n";
$message .= "IP : $REMOTE_ADDR";


$from = "$email";
$mailheader = "From:$member_id <$from>\r\n";
$mailheader .= "Content-type: text/html;charset=utf-8";
mail($_to,$title,$message,$mailheader);


?>
<script type="text/javascript">
 alert ("가입이 완료되었습니다.");
 location.href("join_ok.php?member_id=<?=$member_id?>");
</script>


<?
} else {
?>
<script type="text/javascript">

function validate() {
 if (document.memberForm.member_id.value == "") {
  alert ("아이디를 입력해 주세요.");
  document.memberForm.member_id.focus();
  return false;
 } else if (document.memberForm.pw1.value == "") {
  alert ("비밀번호를 입력해 주세요.");
  document.memberForm.pw1.focus();
  return false;
 } else if (document.memberForm.pw1.value.length < 4) {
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
} else if (document.memberForm.addr.value.length < 8) {
  alert ("주소가 너무 짧네요~");
  document.memberForm.addr.value = "";
  document.memberForm.addr.focus();
  return false;
} else if (document.memberForm.quiz.value == "") {
  alert ("비밀번호찾을 때 필요한 퀴즈단어를 입력해주세요.");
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
</head>

<!----- 중간 상단 배너 
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>회원가입</b></td>
          </tr>
          <tr><td height=15></td></tr>
          <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 회원가입</td></tr>
        </TABLE>
// 중간 상단 배너 ---->



  <table border=0 bordercolor=red width="660" align="center" cellspacing=0 cellpadding=0> 
    <tr>
       <td align=center><img src="img/proa_join_up_banner.gif" width="654" height="220"></td>
    </tr>
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 회원가입&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>


              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>

<FORM name="memberForm" action="" method="post">
<Table border="0" bordercolor="#fgfgfg" width="600" bgcolor="" align="center" cellSpacing="0" cellPadding="5" >
	<input type="hidden" name="isPostBack" value="false">

 <tr>
   <td width="120"><img src="img/join_image.gif"></td>
   <td colspan=10><img src="img/join-textup.gif"></td>
   </tr>
 <tr><td height=5></td></tr>
 <tr><td><img src="img/icon_orange.gif"> &nbsp; <img src="img/join_title_00.gif"></td></tr>
 <tr><td height=5></td></tr>
 <tr height=35> 
 	 <td width="600" colspan=8 height="6" background="img/pattern_green.gif"><img src="img/space.gif" width="1" height="6"></td> 
 </tr> 
 <tr><td height=15></td></tr>
 <tr height=35> 
	<td width="120"><li> 아이디</td>
	<td colspan="3"><input class="input_login" type="text" name="member_id" size="12" readonly="true" onclick="idCheckClick();">
		<input type="button" value='아이디입력' onclick="idCheckClick();" style="width:120px;height:20px;border:2px solid lightgrey;background-color:#ffffff;"></td>
 </tr>
 <tr height=35> 
	<td> <li> 비밀번호</td>
	<td><input class="input_login" type="password" name="pw1" size="12"></td>
	<td width="140" align=middle><li> 비밀번호 재입력</td>
	<td><input  class="input_login" type="password" name="pw2" size="12"></td>
    </tr>
 <tr height=35> 
	<td><li> 이름(회사명)</td>
	<td colspan="3"><input class="input_login" type="text" name="name" size="20"></td>
    <tr>
	<td><li> 전화번호</td>
	<td colspan=""><input class="input_login" type="text" name="tel" size="20" maxlength="13"></td>
	<td align=middle><li> 핸드폰</td>
	<td colspan=""><input class="input_login" type="text" name="hp" size="20" maxlength="13"></td><br>
    </tr>
 <tr height=35> 
	<td><li> 이메일</td>
	<td colspan="3"><input class="input_login" type="text" name="email" size="30"></td>
    </tr>
 <tr height="35" valign="middle">
	<td valign="middle"><li> 주소</td>
	<td valign="middle" colspan="3">

<!--- 우편번호검색 삽입 ---->
   <input  class="input_login" type="text" name="addr" size="50"><a href='#' onclick="window.open('findzip.php','주소검색','width=520, height=500, scrollbars=yes')"><input type=button value='주소검색' style="width:120px;height:20px;border:2px solid lightgrey;background-color:#ffffff;"></a><br> 
   <input class="input_login" type="text" name="addr2" size="40"><br> 
<!---// 우편번호검색 삽입 ---->

	</td>
    </tr>
 <tr height=35> 
	<td width="140"><li> 주민번호뒷7자리</td>
	<td colspan="3"><input class="input_login" type="text" name="quiz" size="15" maxlength="7"><br>
			※ 비밀번호찾기 시 필요하니 정확히 입력해주세요!</td>
    </tr>
    <tr height=35> 
      <td height="25" valign="middle"><li> 추천아이디</td>
      <td colspan="3"><input class="input_login" type="text" name="chu1000" size="15" value='<?=$chu1000?>' readonly></td>
    </tr>
 <tr height=35> 
      <td height="25" valign="middle"><li> 가입포인트</td>
      <td colspan="3"> 500 포인트 (배송비 등에 현금처럼 사용 가능/ 1만포인트 단위 사용가능)
	   <input type="hidden" name="point" size="10" value='500' readonly></td>
    </tr>
</Table>
<p align=center><input type="submit" value='가입하기' onclick="return validate();" style="width:160px;height:40px;border:2px solid lightgrey;background-color:#ffffff;"></p>

</Form>

<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>

<br><br><br><br>
   <table border="0" bordercolor="#fgfgfg" width="620" bgcolor="" align="center" cellSpacing="0" cellPadding="5" >
     <tr>
       <td><b>[ 고양이인쇄 홈페이지 이용약관 ]</b>
     <tr><td><li>본 홈페이지에 게시된 모든 이미지의 저작권은 본사 또는 본사가 사용권을 득한 것이므로 무단 사용을 금함.
     <tr><td><li>위 회원가입란에 기입하신 정보는 개인정보보호정책 규정에 따라 철저히 보호됨.
     <tr><td><li>디자인선수금에 대한 환불은 디자인작업에 들어간 경우 실비인 관계로 환불이 불가능함.
     <tr><td><li>최종시안확인 책임은 고객에게 있으며 최종시안 확인 후 발생한 오타에러 등에 대해서는 책임지지 않음.
     <tr><td><li>인쇄 및 제품출고는 100%완불 확인 후 진행됨을 원칙으로 함.
     <tr><td><li>적립된 포인트는 10,000원 이상 시 사용이 가능함.
     <tr><td><li>본사에 디자인의뢰 시 직접 제공된 이미지 및 내용에 대한 법적책임은 제공자인 고객에게 있음.
     <tr><td><li>고객의 의뢰 및 제안으로 제작된 디자인시안의 경우 디자인 및 그 내용에 대한 저작권은 모두 본사가 가지며
     &nbsp;&nbsp;&nbsp;&nbsp;향후 재주문의 편의를 위해 시안이미지 원본을 홈페이지에 게시함을 원칙으로 함. 
     <tr><td><li>게시에 동의하지 않으실 경우 미리 통보를 주시거나 기게시된 시안물에 대해서는 삭제요청주시면 삭제됨.
     <tr><td><li>배송비는 별도의 표기 또는 확인이 없을 경우 착불원칙임. (선불을 원할 시 배송비 선입금 요망)
     <tr><td><li>주문접수 후 주문당일 인쇄공정(판제작포함)에 들어가기 전의 취소는 가능하지만 그 이후 취소는 불가함.
     <tr><td><li>인쇄기계오작동, 작업물량증가, 천재지변에 의한 합리적인 출고지연으로 인한 주문취소/환불은 불가능함.
     <tr><td><li>마감시간(오후 6시)이후 입금분에 대해서는 당일인쇄공정에서 누락될 수 있음.
     <tr><td><li>인쇄공정의 특성상 출고수량이 5~10%정도 많고 적을 수 있음.
     <tr><td><li>인쇄의 특성상 주문회별로 인쇄색상의 오차가 발생할 수 있음.
     <tr><td><li>합판의 경우 인쇄물량에 따라 출고가 1~2일 정도 밀릴 수 있음.
     <tr><td><li>모든 재단공정이 수작업으로 이루어지는 까닭에 약간씩 밀림현상이 발생할 수 있음.
     <tr><td><li>수취인 불명으로 반송된 제품의 경우 반송비용은 고객께서 추후 납품해야 함.
     <tr><td><li>미완납 물품, 반송된 물품, 수령거부 및 방문수령 물품의 경우 보관 1주일 초과 후 분실 및 오염에 대한 책임은<br>
     &nbsp;&nbsp;&nbsp;&nbsp;본사가 지지 않음.
     <tr><td><li>방문 이외 택배,퀵 등의 배송과정에서 발생하는 문제에 대해서는 본사가 책임지지 못하며, 귀책사유가 있는
     &nbsp;&nbsp;&nbsp;&nbsp;배송사와 합의해야 함.
     <tr><td><li>업체에서 보내주신 사진 및 데이터는 저작권,초상권,라이센스 등에 있어 당사와는 무관합니다.
   </table>

<?
 }
?>
<?
   mysql_close($connect);
?>
      <!-----// 중간내용  ------>
           </Td>
         </tr>
       </table>    
    </TD>


<? include_once "footer.php";?>

<?  } ?>