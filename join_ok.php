<? include_once "header.php"; ?>



<!----- 중간 상단 배너 ------->        
        <TABLE border=2 bordercolor="#C9A29B" cellspacing="0" cellpadding="0" width="630" align=center>
          <tr>
            <td background='img/sub_tit_bg.gi' width=630 height=35>&nbsp;&nbsp;&nbsp;<img src="img/bullet.gif" align="absmiddle"> <b>공지사항</b></td>
          </tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->

      <!----- 중간내용  ------>       

<?
	$query = "select * from Go_member where member_id='$member_id'";
	$result = mysql_query($query, $connect);
	$data = mysql_fetch_array($result);
?>

<!----- 중간 상단 배너
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>회원가입 상세정보</b></td>
          </tr>
          <tr><td height=10></td></tr>
        </TABLE>
// 중간 상단 배너 ---->


  <table border=0 bordercolor=red width="660" align="center" bgcolor=#f9f9f9 cellspacing=0 cellpadding=0> 
    <tr>
       <td align=center><img src="img/mmb-join.gif"></td>
    </tr>
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 회원가입&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>


<table id="ta2" width="600" border="0" align=center radius="3" rborder="powderblue" rbgcolor="#ffffff">
 <tr>
  <Td valign="top">

<Table border="0" bordercolor="#fgfgfg" width="600" bgcolor="" align="center" cellSpacing="0" cellPadding="5" >
   <tr><td> <font color=darkblue>
       <b>※ 홈페이지 분양안내</b>
   <br><br> 1. <b><?= $data['name']?></b> 님께 임시로 분양해드린 개인홈페이지는 <a href="http://bimchi.woweb.net/<?= $data['member_id']?>" target="_blank"><b>http://bimchi.woweb.net/<?= $data['member_id']?></b></a> 입니다.
   <br><br> 2. 분양된 홈페이지는 <b>최소 1회이상 인쇄주문</b>을 해주신 분에 한해 곧바로 <b>정상개통</b>해드립니다.
   <br><br> 3. 본사홈페이지는 별도로 운영되지 않기에 분양받으신 홈페이지가 본사홈페이지 역할을 대신합니다.
   <br><br> 4. 분양받으신 홈페이지를 통해 회원가입되시는 분은 모두 <b>고객님의 추천인으로 자동 등록</b>됩니다.
   <br><br> 5. 분양받으신 홈페이지를 통해 들어오는 인쇄주문은 회원/비회원이든 모두 <b>고객님의 실적으로 자동인식</b>됨.
   <br><br> 6. 자세한 사항은 추천릴레이를 참조하세요.
            </font>
</Table>

   </Td>
 </TR>
</table>
<script>roundTable("ta2");</script>

<br>

<Table border="1" bordercolor="#fgfgfg" bgcolor="white" width="600" bgcolor="" align="center" cellSpacing="0" cellPadding="5" >
	<input type="hidden" name="isPostBack" value="false">
<p align=left><b>※ 회원가입정보</b></p>
 <tr height="25">
	<td width="100"><li> 아이디</td>
	<td><?=$data['member_id']?></td>
	<td><li> 이름</td>
	<td colspan=""><?= $data['name']?></td>

 </tr>
    <tr>
	<td> <li> 비밀번호</td>
	<td><?=$data['pw1']?></td>
	<td width="120"><li> 비밀번호 재입력</td>
	<td><?=$data['pw2']?></td>
    </tr>
    <tr>
	<td><li> 전화번호</td>
	<td width=150><?=$data['tel']?></td>
	<td><li> 핸드폰</td>
	<td width=150><?=$data['hp']?></td><br>
    </tr>
    <tr>
	<td><li> 이메일</td>
	<td colspan="3"><?= $data['email']?></td>
    </tr>
    <tr height="30" valign="middle">
	<td valign="middle"><li> 주소</td>
	<td valign="middle" colspan="3"><?= $data['addr']?> <?= $data['addr2']?></td>
    </tr>
    <tr>
	<td><li> 주민번호뒷7자리</td>
	<td colspan="3"><?= $data['quiz']?></td>
    </tr>
    <tr>
	<td><li> 추천아이디</td>
	<td colspan="3"><?= $data['chu1000']?></td>
    </tr>
    <tr>
      <td height="25" valign="middle"><li> 가입포인트</td>
      <td colspan="3"> 500 포인트</td>
    </tr>
</Table>
<TABLE border=0 bordercolor=lightgrey align="center" width="90%" bgcolor="">
 <tr height=100>
  <!--   <td align=right><form><INPUT TYPE="button" VALUE="회원정보수정" style="width:110px;height:35px;" onClick="window.location='join_edit.php?member_id=<?= $data['member_id']?>'">&nbsp;&nbsp;</form> -->
     <td align=center><form>&nbsp;&nbsp;<INPUT TYPE="button" VALUE="메인화면" style="width:110px;height:35px;" onClick="window.location='main.htm'"></form>
</TABLE>


<?
   mysql_close($connect);
?>
      <!-----// 중간내용  ------>


<? include_once "footer.php";?>
