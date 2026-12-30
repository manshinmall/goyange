<?php
  session_start();
  include "../lib/func.php"; 
  $connect = dbconn(); 

  header("Content-Type: text/html; charset=euc-kr");
?>
<?php if(!$_SESSION['member_id']) {  ?>
  <script>
//     location.href="login_sess.php";
   alert (" 로그인 후 이용하시기 바랍니다.")
//   location.href="javascript:history.back()"
   location.href="login_up.htm"
  </script>

<?php } else {  
  if ($_SESSION['member_id']) {
        include "header_logged.php";
      } else {
        include "header.php";      
      }

	$query = "select * from Go_member ";
	$result = mysql_query($query, $connect);
	$data = mysql_fetch_array($result);

?>



<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="100%" border="0">
          <TR><TD> 
            <img src="img/cscenter_banner.gif"></td> <!---- <==== 상단이미지 부분 --->
          </TR>
          <tr><td height=10></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=600 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>세무관련 인쇄서비스</b></td>
          </tr>
          <tr><td height=10></td></tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->  


<?php include "print_cmenu.php"; ?>



<?php if ($sub == 명함) { ?>
<FORM name=print action='print_post.php' method="post" enctype="multipart/form-data">
<TABLE border=0 bordercolor=blue align="center" width="95%" background="img/title_bg1.gif">
  <tr><td align=center><div style="font-weight:bold; font-size:12px; margin:7px 0 0 10px; ">::::: <b><?=$sub?> 주문하기</b> :::::</div></td></tr>
</TABLE>

<TABLE border=1 bordercolor=lightgrey align="center" width="95%" bgcolor="">
     <tr>
        <td align="" colspan="" width=45% height=150 valign=top>
        
        <TABLE border=0 bordercolor=lightgrey align="center" width="95%" bgcolor="">
            <tr><td height=125 align=center><img src="http://cfs7.blog.daum.net/image/36/blog/2007/12/02/18/05/4752753e21c88&filename=명2.jpg" width='300' height='200'></td></tr>
            <tr><td height=25 align=center><a href="#" onclick="window.open('http://cfs7.blog.daum.net/image/36/blog/2007/12/02/18/05/4752753e21c88&filename=명2.jpg','확대이미지보기','width=300,height=200,toolbar=no,resizable=no,scrollbars=yes,left=0,top=0')">확대보기</a></td></tr>
        </TABLE>

        </td>
        <td align="" colspan="" valign=top>
        
        <TABLE border=1 bordercolor=lightgrey align="center" width="98%" bgcolor="">
            <tr><td width=75><li>품명</td>  <td width=250><input type=hidden name=pum size='20' value='<?=$sub?>'>&nbsp;<b><?=$sub?></b></td></tr>
            <tr><td width=75><li>재질</td>  <td>
                      <select name='jaejil' onChange="javascript:qty_change();CostChange();">
                              <option selected>::::선택하세요::::</option>
                              <option value='일반코팅'>일반코팅지</option>
                              <option value='일반무코팅'>일반무코팅지</option>
                              <option value='휘라레'>휘라레지</option>
                              <option value='반누보'>반누보지</option>
                              <option value='유포지'>유포지</option>
                              <option value='스타드림화이트'>스타드림화이트</option>
                              <option value='스타드림실버'>스타드림실버</option>
                              <option value='컨셉'>컨셉</option>
                              <option value='팝셋'>팝셋화이트펄</option>
                              <option value='메탈릭골드'>메탈릭골드</option>
                      </select>  &nbsp;&nbsp;<a href="#" onclick="window.open('namecard_sample.htm','샘플보기','width=900,height=880,toolbar=no,resizable=yes,scrollbars=yes,left=200,top=0')"><font color=red><b>재질샘플보기</b></font></a>
              </td></tr>
            <tr><td width=75><li>인쇄면수</td>  <td>
                      <select name='yangdan' onChange="javascript:qty_change();CostChange();">
                              <option value='단면' selected>단면</option>
                              <option value='양면'>양면</option>
                      </select>
              </td></tr>
            <tr><td width=75><li>수량</td>  <td>
                      <select name="shuliang" onChange="javascript:CostChange();">
													<SCRIPT LANGUAGE="JavaScript">
                      <!--
											 function qty_change(){
 										   	if (document.print.jaejil.value == "일반코팅" || document.print.jaejil.value == "일반무코팅" ){
															  document.print.shuliang.options[0].value	= "200";			  document.print.shuliang.options[0].text	= "200";
															  document.print.shuliang.options[1].value	= "500";			  document.print.shuliang.options[1].text	= "500";
															  document.print.shuliang.options[2].value	= "1000";			  document.print.shuliang.options[2].text	= "1000";
															  document.print.shuliang.options[3].value	= "2000";			  document.print.shuliang.options[3].text	= "2000";
															  document.print.shuliang.options[4].value	= "3000";			  document.print.shuliang.options[4].text	= "3000";
															  document.print.shuliang.options[5].value	= "4000";			  document.print.shuliang.options[5].text	= "4000";
															  document.print.shuliang.options[6].value	= "5000";			  document.print.shuliang.options[6].text	= "5000";
															  document.print.shuliang.options[7].value	= "------";			document.print.shuliang.options[7].text	= "------";
															  document.print.shuliang.value = "200"
														   }
 										   	else if (document.print.jaejil.value == "휘라레" || document.print.jaejil.value == "반누보" ){
															  document.print.shuliang.options[0].value	= "300";			  document.print.shuliang.options[0].text	= "300";
															  document.print.shuliang.options[1].value	= "600";			  document.print.shuliang.options[1].text	= "600";
															  document.print.shuliang.options[2].value	= "900";			  document.print.shuliang.options[2].text	= "900";
															  document.print.shuliang.options[3].value	= "---";			  document.print.shuliang.options[3].text	= "---";
															  document.print.shuliang.options[4].value	= "---";			  document.print.shuliang.options[4].text	= "---";
															  document.print.shuliang.options[5].value	= "---";			  document.print.shuliang.options[5].text	= "---";
															  document.print.shuliang.options[6].value	= "---";			  document.print.shuliang.options[6].text	= "---";
															  document.print.shuliang.options[7].value	= "------";			document.print.shuliang.options[7].text	= "------";
															  document.print.shuliang.value = "300"
														   }
 										   	else if (document.print.jaejil.value == "휘라레" || document.print.jaejil.value == "반누보" || document.print.jaejil.value == "유포지" || document.print.jaejil.value == "스타드림화이트"
 										   	    || document.print.jaejil.value == "스타드림실버" || document.print.jaejil.value == "컨셉" || document.print.jaejil.value == "팝셋" 
 										   	    || document.print.jaejil.value == "메탈릭골드" ) {
															  document.print.shuliang.options[0].value	= "200";			  document.print.shuliang.options[0].text	= "200";
															  document.print.shuliang.options[1].value	= "400";			  document.print.shuliang.options[1].text	= "400";
															  document.print.shuliang.options[2].value	= "600";			  document.print.shuliang.options[2].text	= "600";
															  document.print.shuliang.options[3].value	= "800";			  document.print.shuliang.options[3].text	= "800";
															  document.print.shuliang.options[4].value	= "1000";			  document.print.shuliang.options[4].text	= "1000";
															  document.print.shuliang.options[5].value	= "----";			  document.print.shuliang.options[5].text	= "----";
															  document.print.shuliang.options[6].value	= "---";			  document.print.shuliang.options[6].text	= "---";
															  document.print.shuliang.options[7].value	= "------";			document.print.shuliang.options[7].text	= "------";

															  document.print.shuliang.value = "200"
														   }
														 } // function
													  
													   //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				
														<option value="0">----</option>				<option value="0">----</option>				
  												   </select> 장
                                                  </td></tr>

            <tr><td width=75><li>건수</td>  <td>
                      <select name='ming' onChange="javascript:CostChange();">
                              <option value='1' selected>1</option>
                              <option value='2'>2</option>
                              <option value='3'>3</option>
                              <option value='4'>4</option>
                              <option value='5'>5</option>
                              <option value='6'>6</option>
                              <option value='7'>7</option>
                              <option value='8'>8</option>
                              <option value='9'>9</option>
                              <option value='10'>10</option>
                      </select> 명분  
                                                  </td></tr>

            <tr><td width=75><li>가격</td>    <td><input type=text name=jiage size='10' value='0' readonly >&nbsp;원 &nbsp;&nbsp;<FONT color=steelblue>※ 디자인비 무료</font></td></tr>
            <tr><td width=75><li>포인트</td>  <td><input type=hidden name=point size='10' value='0.03' readonly >구매액의 <b>3%</b>를 포인트로 적립</td></tr>
            <tr><td colspan=2>
            <table>
              <tr><td><font color=darkgray>
                     ※ 기존명함이 있으시면 원본 또는 스캔받으셔서<br>&nbsp;&nbsp;&nbsp;&nbsp;보내시면 똑같이 제작해드립니다.<br>
                     ※ 기존명함이 없을 경우 문구내용만 보내주시면<br>&nbsp;&nbsp;&nbsp;&nbsp;시안 제작해서 보내드립니다.</font>
                  </td></tr>
            </table>
                  </td></tr>

        </TABLE>

<!--------------------------------- ★★★★ 가격계산 시작 ★★★★ ------------------------------------>

<SCRIPT LANGUAGE="JavaScript">

function CostChange()  
{
  ming = document.print.ming.value;
  yangdan = document.print.yangdan.value;
  jaejil_code	= document.print.jaejil.value;
  qty_code	= document.print.shuliang.value;

				if(jaejil_code == "일반코팅" || jaejil_code == "일반무코팅" ){
            if(yangdan == "단면") {
					if (qty_code == 200) { document.print.jiage.value = 7000*ming}
					else if( qty_code == 500) { document.print.jiage.value = 8000*ming}
					else if( qty_code == 1000) { document.print.jiage.value = 15000*ming}
					else if( qty_code == 2000) { document.print.jiage.value = 28000*ming}
					else if( qty_code == 3000) { document.print.jiage.value = 40000*ming}
					else if( qty_code == 4000) { document.print.jiage.value = 52000*ming}
					else if( qty_code == 5000) { document.print.jiage.value = 62000*ming}
           } //단면
            if(yangdan == "양면") {
					if (qty_code == 200) { document.print.jiage.value = 9000*ming}
					else if( qty_code == 500) { document.print.jiage.value = 10000*ming}
					else if( qty_code == 1000) { document.print.jiage.value = 18000*ming}
					else if( qty_code == 2000) { document.print.jiage.value = 34000*ming}
					else if( qty_code == 3000) { document.print.jiage.value = 48000*ming}
					else if( qty_code == 4000) { document.print.jiage.value = 60000*ming}
					else if( qty_code == 5000) { document.print.jiage.value = 74000*ming}
           } //양면
				 } // 일반

				if(jaejil_code == "휘라레" || jaejil_code == "반누보" ){
            if(yangdan == "단면") {
					if (qty_code == 300) { document.print.jiage.value = 15000*ming}
					else if( qty_code == 600) { document.print.jiage.value = 28000*ming}
					else if( qty_code == 900) { document.print.jiage.value = 41000*ming}
           } //단면
            if(yangdan == "양면") {
					if (qty_code == 300) { document.print.jiage.value = 18000*ming}
					else if( qty_code == 600) { document.print.jiage.value = 34000*ming}
					else if( qty_code == 900) { document.print.jiage.value = 50000*ming}
           } //양면
				 } // 휘라레반누보

				if(jaejil_code == "유포지" || jaejil_code == "스타드림화이트" || jaejil_code == "스타드림실버" || jaejil_code == "컨셉" 
           || jaejil_code == "팝셋" || jaejil_code == "메탈릭골드" || jaejil_code == "메탈릭실버" ){
            if(yangdan == "단면") {
					if (qty_code == 200) { document.print.jiage.value = 18000*ming}
					else if( qty_code == 400) { document.print.jiage.value = 34000*ming}
					else if( qty_code == 600) { document.print.jiage.value = 49000*ming}
					else if( qty_code == 800) { document.print.jiage.value = 63000*ming}
					else if( qty_code == 1000) { document.print.jiage.value = 76000*ming}
           } //단면
            if(yangdan == "양면") {
					if (qty_code == 200) { document.print.jiage.value = 20000*ming}
					else if( qty_code == 400) { document.print.jiage.value = 38000*ming}
					else if( qty_code == 600) { document.print.jiage.value = 55000*ming}
					else if( qty_code == 800) { document.print.jiage.value = 71000*ming}
					else if( qty_code == 1000) { document.print.jiage.value = 86000*ming}
           } //양면
				 } // 수입기타
     } // function
 </SCRIPT>

        </td>
     </tr>
     <tr>
        <td align="" colspan="3">
        <TABLE border=0 bordercolor=lightgrey bgcolor='#fgfgfg' align="center" width="100%" bgcolor=""  cellpadding="5" cellspacing="5">
          <tr>
            <td width=100><li>성명(or회사명)</td>     <td colspan=3><input type=text name=gongsi size='20' value='<?=$data['name']?>'></td>
          </tr>
          <tr>
            <td width=100><li>전화번호</td>     <td><input type=text name=tel size='20' value='<?=$data['tel']?>'></td>
            <td width=100><li>담당자HP</td>     <td><input type=text name=hp size='20' value='<?=$data['hp']?>'></td>
          </tr>
          <tr>
            <td width=100><li>배송주소</td>     <td colspan=3><input type=text name=addr size='50' value='<?=$data['addr']?>'><br>
                                                              <input type=text name=addr2 size='35' value='<?=$data['addr2']?>'></td>
          </tr>
          <tr>
            <td width=100><li>수정문구<br>&nbsp;&nbsp;&nbsp;&nbsp;및 요구사항</td>     <td colspan=3><textarea name=memo rows=7 cols=62></textarea></td>
          </tr>
          <tr>
            <td width=100><li>첨부파일</td>
            <td colspan=3>
            <input type="file" name="upfile" size="40" maxlength='60' style="BORDER-BOTTOM: 1px solid; BORDER-LEFT: 1px solid; BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid;" ><br><br>
		  &nbsp;<b><font color="#CC6600">용량이 큰 파일</font></b>인 경우는 <b><font color="#CC6600">bimchi@empal.com</font></b>으로  보내주세요.</td>
            <tr><td colspan=4 align=center><input type=submit value='주문하기'> &nbsp;&nbsp;&nbsp;
                                           <input type=reset value='새로고침'>
            </td></tr>
        </TABLE>
        </td>
     </tr>
</TABLE>
</FORM>








<?php } else if ($sub == 계약서) { ?>
<br>
<FORM name=print action='print_post.php' method="post" enctype="multipart/form-data">
<TABLE border=0 bordercolor=blue align="center" width="95%" background="img/title_bg1.gif">
  <tr><td align=center><div style="font-weight:bold; font-size:12px; margin:7px 0 0 10px; ">::::: <?=$sub?> 주문하기 :::::</div></td></tr>
</TABLE>
<TABLE border=1 bordercolor=lightgrey align="center" width="95%" bgcolor="">
     <tr>
        <td align="" colspan="" width=45% height=150 valign=top>
        
        <TABLE border=0 bordercolor=lightgrey align="center" width="95%" bgcolor="">
            <tr><td height=125 align=center><img src="image/contract.jpg" width='100' height='150'></td></tr>
            <tr><td height=25 align=center><a href="#" onclick="window.open('imgview01.htm?img=contract','확대이미지보기','width=400,height=500,toolbar=no,resizable=yes,scrollbars=yes,left=50,top=50')">확대보기</a><br>
            <a href="#" onclick="window.open('img/contract_01.gif','확대이미지보기','width=600,height=850,toolbar=no,resizable=yes,scrollbars=no,left=0,top=0')"><font color=steelblue><b>1면(표지)</b></font></a>&nbsp;&nbsp;
            <a href="#" onclick="window.open('img/contract_02.gif','확대이미지보기','width=600,height=850,toolbar=no,resizable=yes,scrollbars=no,left=0,top=0')"><font color=steelblue><b>2면</b></font></a>&nbsp;&nbsp;
            <a href="#" onclick="window.open('img/contract_04.gif','확대이미지보기','width=600,height=850,toolbar=no,resizable=yes,scrollbars=no,left=0,top=0')"><font color=steelblue><b>계약서(NCR)</b></font></a>&nbsp;&nbsp;
            <a href="#" onclick="window.open('img/contract_03.gif','확대이미지보기','width=600,height=850,toolbar=no,resizable=yes,scrollbars=no,left=0,top=0')"><font color=steelblue><b>4면(뒷면)</b></font></a>
            </td></tr>
        </TABLE>

        </td>
        <td align="" colspan="" valign=top>
        
        <TABLE border=1 bordercolor=lightgrey align="center" width="98%" bgcolor="">
            <tr><td width=75><li>품명</td>  <td width=250><input type=hidden name=pum size='20' value='<?=$sub?>'>&nbsp;<b><?=$sub?></b>&nbsp;&nbsp;(※ 표지포함)</td></tr>
            <tr><td width=75><li>재질(구성)</td>  <td>
                                                &nbsp;&nbsp;NCR 2매1조 + 표지(레쟈크200g)
                                            </td></tr>
            <tr><td width=75><li>수량</td>  <td>
                      <select name="shuliang" onChange="javascript:CostChange();">
                        <option value='00'>선택하세요</option>
                        <option value='500매(표지포함)'>500매(표지포함)</option>
                        <option value='500매(NCR지만주문)'>500매(표지제외)</option>
                        <option value='1000매(표지포함)'>1000매(표지포함)</option>
                        <option value='1000매(NCR지만주문)'>1000매(표지제외)</option>
	  								  </select>
                                                  </td></tr>

            <tr><td width=75><li>가격</td>  <td><input type=text name=jiage size='10' value='0' readonly >&nbsp;원</td></tr>
            <tr><td width=75><li>포인트</td>  <td><input type=hidden name=point size='10' value='0.05' readonly >&nbsp;구매액의 <b>5%</b>를 포인트로 적립</td></tr>
            <tr><td colspan=2>
            <table>
              <tr><td><font color=darkgray>
                     ※ NCR지란 2매로 이루어져 있어 앞면에 글자를 쓸 경우<br>&nbsp;&nbsp;&nbsp;&nbsp;뒷면에도 같이 입력되는 카본종이를 말합니다.<br>
                     ※ 로고가 있으시면 첨부파일이나 이메일로 보내주세요.</font>
                  </td></tr>
            </table>
                  </td></tr>
        </TABLE>

<!--------------------------------- ★★★★ 가격계산 시작 ★★★★ ------------------------------------>

<SCRIPT LANGUAGE="JavaScript">

function CostChange()  
{
  qty_code	= document.print.shuliang.value;

<!--------------------------------- 소봉투시작 ------------------------------------>
					if (qty_code == "500매(표지포함)") { document.print.jiage.value = 135000}
					else if( qty_code == "500매(NCR지만주문)") { document.print.jiage.value = 53000}
					else if( qty_code == "1000매(표지포함)") { document.print.jiage.value = 240000}
					else if( qty_code == "1000매(NCR지만주문)") { document.print.jiage.value = 94000}
     } // function
 </SCRIPT>

        </td>
     </tr>
     <tr>
        <td align="" colspan="3">
        <TABLE border=0 bordercolor=lightgrey bgcolor='#fgfgfg' align="center" width="100%" bgcolor=""  cellpadding="5" cellspacing="5">
          <tr>
            <td width=100><li>성명(or회사명)</td>     <td colspan=3><input type=text name=gongsi size='20' value='<?=$data['name']?>'></td>
          </tr>
          <tr>
            <td width=100><li>전화번호</td>     <td><input type=text name=tel size='20' value='<?=$data['tel']?>'></td>
            <td width=100><li>담당자HP</td>     <td><input type=text name=hp size='20' value='<?=$data['hp']?>'></td>
          </tr>
          <tr>
            <td width=100><li>배송주소</td>     <td colspan=3><input type=text name=addr size='50' value='<?=$data['addr']?>'><br>
                                                              <input type=text name=addr2 size='35' value='<?=$data['addr2']?>'></td>
          </tr>
          <tr>
            <td width=100><li>수정문구<br>&nbsp;&nbsp;&nbsp;&nbsp;및 요구사항</td>     <td colspan=3><textarea name=memo rows=7 cols=62></textarea></td>
          </tr>
            <td width=100><li>첨부파일</td>
            <td colspan=3>
            <input type="file" name="upfile" size="40" maxlength='60' style="BORDER-BOTTOM: 1px solid; BORDER-LEFT: 1px solid; BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid;" ><br><br>
		  &nbsp;<b><font color="#CC6600">용량이 큰 파일</font></b>인 경우는 <b><font color="#CC6600">bimchi@empal.com</font></b>으로  보내주세요.</td>
            <tr><td colspan=4 align=center><input type=submit value='주문하기'> &nbsp;&nbsp;&nbsp;
                                           <input type=reset value='새로고침'>
            </td></tr>
        </TABLE>
        </td>
     </tr>
</TABLE>
</FORM>






<?php } else if ($sub == 증빙서철) { ?>
<FORM name=print action='print_post.php' method="post" enctype="multipart/form-data">
<TABLE border=0 bordercolor=blue align="center" width="95%" background="img/title_bg1.gif">
  <tr><td align=center><div style="font-weight:bold; font-size:14px; margin:7px 0 0 10px; ">::::: <b><?=$sub?> 주문하기</b> :::::</div></td></tr>
</TABLE>
<TABLE border=1 bordercolor=lightgrey align="center" width="95%" bgcolor="">
     <tr>
        <td align="" colspan="" width=45% height=150 valign=top>
        
        <TABLE border=0 bordercolor=lightgrey align="center" width="95%" bgcolor="">
            <tr><td height=125 align=center><img src="http://www.duzonmall.com/shop/file/증빙서철_개정_36.jpg" width='150' height='210'></td></tr>
            <tr><td height=25 align=center><a href="#" onclick="window.open('http://www.duzonmall.com/shop/file/증빙서철_개정_36.jpg','확대이미지보기','width=400,height=500,toolbar=no,resizable=yes,scrollbars=no,left=0,top=0')">표지확대</a>
                    &nbsp;&nbsp;&nbsp;&nbsp;<a href="#" onclick="window.open('http://www.duzonmall.com/intra/bbs1/upfiles/new-증빙서철-속지.gif','확대이미지보기','width=820,height=600,toolbar=no,resizable=yes,scrollbars=no,left=0,top=0')">속지확대</a>
                </td></tr>
        </TABLE>

        </td>
        <td align="" colspan="" valign=top>
        
        <TABLE border=1 bordercolor=lightgrey align="center" width="98%" bgcolor="">
            <tr><td width=75><li>품명</td>  <td width=250><input type=hidden name=pum size='20' value='<?=$sub?>'>&nbsp;<?=$sub?></td></tr>
            <tr><td width=75><li>사이즈</td>  <td>
                      <select name='size' onChange="javascript:qty_change();CostChange();">
                              <option selected>::::선택하세요::::</option>
                              <option value='A4'>A4사이즈</option>
                              <option value='16절사이즈'>16절사이즈</option>
                      </select>                                                  
                                                  </td></tr>
            <tr><td width=75><li>수량</td>  <td>
                      <select name="shuliang" onChange="javascript:CostChange();">
													<SCRIPT LANGUAGE="JavaScript">
                      <!--
											 function qty_change(){
 										   	if (document.print.size.value == "A4"){
															  document.print.shuliang.options[0].value	= "200";			  document.print.shuliang.options[0].text	= "200";
															  document.print.shuliang.options[1].value	= "500";			  document.print.shuliang.options[1].text	= "500";
															  document.print.shuliang.options[2].value	= "1000";			  document.print.shuliang.options[2].text	= "1000";
															  document.print.shuliang.options[3].value	= "4000";			  document.print.shuliang.options[3].text	= "4000";
															  document.print.shuliang.options[4].value	= "5000";			  document.print.shuliang.options[4].text	= "5000";
															  document.print.shuliang.options[5].value	= "------";			document.print.shuliang.options[5].text	= "------";
															  document.print.shuliang.value = "200"
														   }
														 }
													  
													   //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				
  												   </select> 장
                                                  </td></tr>

            <tr><td width=75><li>건수</td>  <td>

                      <select name='ming' onChange="javascript:CostChange();">
                              <option value='1' selected>1</option>
                              <option value='2'>2</option>
                              <option value='3'>3</option>
                              <option value='4'>4</option>
                              <option value='5'>5</option>
                      </select> 명분                                            
                                                  </td></tr>

            <tr><td width=75><li>가격</td>  <td><input type=text name=jiage size='10' value='0' readonly >&nbsp;원</td></tr>
        </TABLE>

<!--------------------------------- ★★★★ 가격계산 시작 ★★★★ ------------------------------------>

<SCRIPT LANGUAGE="JavaScript">

function CostChange()  
{
  ming = document.print.ming.value;
  paper_code	= document.print.jaejil.value;
  qty_code	= document.print.shuliang.value;

<!--------------------------------- 소봉투시작 ------------------------------------>
				if(paper_code == "일반코팅"){
					if (qty_code == 200) { document.print.jiage.value = 12000*ming}
					else if( qty_code == 500) { document.print.jiage.value = 23000*ming}
					else if( qty_code == 1000) { document.print.jiage.value = 34000*ming}
					else if( qty_code == 2000) { document.print.jiage.value = 44000*ming}
					else if( qty_code == 3000) { document.print.jiage.value = 54000*ming}
					else if( qty_code == 4000) { document.print.jiage.value = 54000*ming}
					else if( qty_code == 5000) { document.print.jiage.value = 54000*ming}
				 }
     } // function
 </SCRIPT>

        </td>
     </tr>
     <tr>
        <td align="" colspan="3">
        <TABLE border=0 bordercolor=lightgrey bgcolor='#fgfgfg' align="center" width="100%" bgcolor=""  cellpadding="5" cellspacing="5">
          <tr>
            <td width=100><li>성명(or회사명)</td>     <td colspan=3><input type=text name=gongsi size='20' value='<?=$data['name']?>'></td>
          </tr>
          <tr>
            <td width=100><li>전화번호</td>     <td><input type=text name=tel size='20' value='<?=$data['tel']?>'></td>
            <td width=100><li>담당자HP</td>     <td><input type=text name=hp size='20' value='<?=$data['hp']?>'></td>
          </tr>
          <tr>
            <td width=100><li>배송주소</td>     <td colspan=3><input type=text name=addr size='50' value='<?=$data['addr']?>'><br>
                                                              <input type=text name=addr2 size='35' value='<?=$data['addr2']?>'></td>
          </tr>
          <tr>
            <td width=100><li>수정문구<br>&nbsp;&nbsp;&nbsp;&nbsp;및 요구사항</td>     <td colspan=3><textarea name=memo rows=7 cols=62></textarea></td>
          </tr>
          <tr>
            <td width=100><li>첨부파일</td>
            <td colspan=3>
            <input type="file" name="upfile" size="40" maxlength='60' style="BORDER-BOTTOM: 1px solid; BORDER-LEFT: 1px solid; BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid;" ><br><br>
		  &nbsp;<b><font color="#CC6600">용량이 큰 파일</font></b>인 경우는 <b><font color="#CC6600">bimchi@empal.com</font></b>으로  보내주세요.</td>
            <tr><td colspan=4 align=center><input type=submit value='주문하기'> &nbsp;&nbsp;&nbsp;
                                           <input type=reset value='새로고침'>
            </td></tr>
        </TABLE>
        </td>
     </tr>
</TABLE>
</FORM>





<?php } else if ($sub == 명패) { ?>
<br>
<FORM name=print action='print_post.php' method="post" enctype="multipart/form-data">
<TABLE border=0 bordercolor=blue align="center" width="95%" background="img/title_bg1.gif">
  <tr><td align=center><div style="font-weight:bold; font-size:12px; margin:7px 0 0 10px; ">::::: <?=$sub?> 주문하기 :::::</div></td></tr>
</TABLE>
<TABLE border=1 bordercolor=lightgrey align="center" width="95%" bgcolor="">
     <tr>
        <td align="" colspan="" width=45% height=150 valign=top>
        
        <TABLE border=0 bordercolor=lightgrey align="center" width="95%" bgcolor="">
            <tr><td height=125 align=center><img src="http://www.spgallery.co.kr/shopimages/sd1353L.jpg" width='200' height='200'></td></tr>
            <tr><td height=25 align=center><a href="#" onclick="window.open('http://www.spgallery.co.kr/shopimages/sd1353L.jpg','확대이미지보기','width=400,height=500,toolbar=no,resizable=yes,scrollbars=no,left=50,top=50')">확대보기</a><br>
            </td></tr>
        </TABLE>

        </td>
        <td align="" colspan="" valign=top>
        
        <TABLE border=1 bordercolor=lightgrey align="center" width="98%" bgcolor="">
            <tr><td width=75><li>품명</td>  <td width=250><input type=hidden name=pum size='20' value='<?=$sub?>'>&nbsp;<b><?=$sub?></b></td></tr>
            <tr><td width=75><li>모델선택</td>  <td>
                      <select name="jaejil" onChange="javascript:CostChange();">
                        <option value='00'>선택하세요</option>
                        <option value='001'>001</option>
                        <option value='002'>002</option>
                        <option value='003'>003</option>
                        <option value='004'>004</option>
	  								  </select>
	  								    &nbsp;&nbsp;&nbsp;&nbsp;<a href="#" onclick="window.open('namecard_sample.htm','샘플보기','width=900,height=880,toolbar=no,resizable=yes,scrollbars=yes,left=200,top=0')"><font color=red><b>모델샘플보기</b></font></a>
                                            </td></tr>
            <tr><td width=75><li>수량</td>  <td>
                      <select name="shuliang" onChange="javascript:CostChange();">
                        <option value='00'>선택하세요</option>
                        <option value='500매(표지포함)'>500매(표지포함)</option>
                        <option value='500매(NCR지만주문)'>500매(표지제외)</option>
                        <option value='1000매(표지포함)'>1000매(표지포함)</option>
                        <option value='1000매(NCR지만주문)'>1000매(표지제외)</option>
	  								  </select>
                                                  </td></tr>

            <tr><td width=75><li>가격</td>  <td><input type=text name=jiage size='10' value='0' readonly >&nbsp;원</td></tr>
            <tr><td width=75><li>포인트</td>  <td><input type=hidden name=point size='10' value='0.05' readonly >&nbsp;구매액의 <b>5%</b>를 포인트로 적립</td></tr>
            <tr><td colspan=2>
            <table>
              <tr><td><font color=darkgray>
                     ※ 명패에 새겨질 직함과 성함을 아래 메모란에 입력하세요.</font>
                  </td></tr>
            </table>
                  </td></tr>
        </TABLE>

<!--------------------------------- ★★★★ 가격계산 시작 ★★★★ ------------------------------------>

<SCRIPT LANGUAGE="JavaScript">

function CostChange()  
{
  qty_code	= document.print.shuliang.value;

<!--------------------------------- 소봉투시작 ------------------------------------>
					if (qty_code == "500매(표지포함)") { document.print.jiage.value = 135000}
					else if( qty_code == "500매(NCR지만주문)") { document.print.jiage.value = 53000}
					else if( qty_code == "1000매(표지포함)") { document.print.jiage.value = 240000}
					else if( qty_code == "1000매(NCR지만주문)") { document.print.jiage.value = 94000}
     } // function
 </SCRIPT>

        </td>
     </tr>
     <tr>
        <td align="" colspan="3">
        <TABLE border=0 bordercolor=lightgrey bgcolor='#fgfgfg' align="center" width="100%" bgcolor=""  cellpadding="5" cellspacing="5">
          <tr>
            <td width=100><li>성명(or회사명)</td>     <td colspan=3><input type=text name=gongsi size='20' value='<?=$data['name']?>'></td>
          </tr>
          <tr>
            <td width=100><li>전화번호</td>     <td><input type=text name=tel size='20' value='<?=$data['tel']?>'></td>
            <td width=100><li>담당자HP</td>     <td><input type=text name=hp size='20' value='<?=$data['hp']?>'></td>
          </tr>
          <tr>
            <td width=100><li>배송주소</td>     <td colspan=3><input type=text name=addr size='50' value='<?=$data['addr']?>'><br>
                                                              <input type=text name=addr2 size='35' value='<?=$data['addr2']?>'></td>
          </tr>
          <tr>
            <td width=100><li>직함이름입력<br>&nbsp;&nbsp;&nbsp;&nbsp;및 남기실말씀</td>     <td colspan=3><textarea name=memo rows=7 cols=62></textarea></td>
          </tr>
            <td width=100><li>첨부파일</td>
            <td colspan=3>
            <input type="file" name="upfile" size="40" maxlength='60' style="BORDER-BOTTOM: 1px solid; BORDER-LEFT: 1px solid; BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid;" ><br><br>
		  &nbsp;<b><font color="#CC6600">용량이 큰 파일</font></b>인 경우는 <b><font color="#CC6600">bimchi@empal.com</font></b>으로  보내주세요.</td>
            <tr><td colspan=4 align=center><input type=submit value='주문하기'> &nbsp;&nbsp;&nbsp;
                                           <input type=reset value='새로고침'>
            </td></tr>
        </TABLE>
        </td>
     </tr>
</TABLE>
</FORM>





<?php } else if ($sub == 봉투) { ?>
<FORM name=print action='print_post.php' method="post" enctype="multipart/form-data">
<TABLE border=0 bordercolor=blue align="center" width="95%" background="img/title_bg1.gif">
  <tr><td align=center><div style="font-weight:bold; font-size:12px; margin:7px 0 0 10px; ">::::: <?=$sub?> 주문하기 :::::</div></td></tr>
</TABLE>
<TABLE border=1 bordercolor=lightgrey align="center" width="95%" bgcolor="">
     <tr>
        <td align="" colspan="" width=45% height=150 valign=top>
        
        <TABLE border=0 bordercolor=lightgrey align="center" width="95%" bgcolor="">
            <tr><td height=125 align=center><img src="img/bongtoo.gif" width='250' height='190'></td></tr>
            <tr><td height=25 align=center><a href="#" onclick="window.open('img/bongtoo.gif','확대이미지보기','width=520,height=385,toolbar=no,resizable=yes,scrollbars=no,left=0,top=0')">확대보기</a>&nbsp;&nbsp;&nbsp;&nbsp;
                          <a href="#" onclick="window.open('img/bongtoo_jaejil.gif','확대이미지보기','width=720,height=700,toolbar=no,resizable=yes,scrollbars=no,left=0,top=0')">봉투재질샘플보기</a>
            </td></tr>
        </TABLE>

        </td>
        <td align="" colspan="" valign=top>
        
        <TABLE border=1 bordercolor=lightgrey align="center" width="98%" bgcolor="">
            <tr><td width=75><li>품명</td>  <td width=250>
                      <select name='pum' onChange="javascript:jaejil_change();color_change();qty_change();CostChange();">
                              <option selected>::::선택하세요::::</option>
                              <option value='대봉투'>대봉투</option>
                              <option value='소봉투(일반형)'>소봉투(일반형)</option>
                              <option value='소봉투(쟈켓형)'>소봉투(쟈켓형)</option>
                      </select>
            </td></tr>
            <tr><td width=75><li>재질</td>  <td>
                      <select name="jaejil" onChange="javascript:qty_change();color_change();CostChange();">
													<SCRIPT LANGUAGE="JavaScript">
                      <!--
											 function jaejil_change(){
 										   	if (document.print.pum.value == "대봉투"){
															  document.print.jaejil.options[0].value	= "120모조";			  document.print.jaejil.options[0].text	= "120모조";
															  document.print.jaejil.options[1].value	= "줄레쟈크";			  document.print.jaejil.options[1].text	= "줄레쟈크";
															  document.print.jaejil.options[2].value	= "체크레쟈크";			document.print.jaejil.options[2].text	= "체크레쟈크";
															  document.print.jaejil.options[3].value	= "---";			      document.print.jaejil.options[3].text	= "---";
															  document.print.jaejil.options[4].value	= "---";			      document.print.jaejil.options[4].text	= "---";
															  document.print.jaejil.value = "120모조"
														   }
 										   	if (document.print.pum.value == "소봉투(일반형)"){
															  document.print.jaejil.options[0].value	= "100모조";			  document.print.jaejil.options[0].text	= "100모조";
															  document.print.jaejil.options[1].value	= "120모조";			  document.print.jaejil.options[1].text	= "120모조";
															  document.print.jaejil.options[2].value	= "줄레쟈크";			  document.print.jaejil.options[2].text	= "줄레쟈크";
															  document.print.jaejil.options[3].value	= "체크레쟈크";			document.print.jaejil.options[3].text	= "체크레쟈크";
															  document.print.jaejil.options[4].value	= "탄트지";			    document.print.jaejil.options[4].text	= "탄트지";
															  document.print.jaejil.value = "120모조"
														   }
 										   	if (document.print.pum.value == "소봉투(쟈켓형)"){
															  document.print.jaejil.options[0].value	= "100모조";			  document.print.jaejil.options[0].text	= "100모조";
															  document.print.jaejil.options[1].value	= "120모조";			  document.print.jaejil.options[1].text	= "120모조";
															  document.print.jaejil.options[2].value	= "줄레쟈크";			  document.print.jaejil.options[2].text	= "줄레쟈크";
															  document.print.jaejil.options[3].value	= "체크레쟈크";			document.print.jaejil.options[3].text	= "체크레쟈크";
															  document.print.jaejil.options[4].value	= "---";			      document.print.jaejil.options[4].text	= "---";
															  document.print.jaejil.value = "120모조"
														   }
														 } //
													  
													   //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				
  												   </select>
                                                  </td></tr>
            <tr><td width=75><li>색상</td>  <td>
                      <select name="color" onChange="javascript:qty_change();CostChange();">
													<SCRIPT LANGUAGE="JavaScript">
                      <!--
											 function color_change(){
 										   	if (document.print.pum.value == "대봉투" || document.print.pum.value == "소봉투(일반형)"){
															  document.print.color.options[0].value	= "흑백인쇄";			  document.print.color.options[0].text	= "흑백인쇄";
															  document.print.color.options[1].value	= "칼라인쇄";			document.print.color.options[1].text	= "칼라인쇄";
															  document.print.color.value = "흑백인쇄"
														   }
 										   	if (document.print.pum.value == "소봉투(쟈켓형)"){
															  document.print.color.options[0].value	= "칼라인쇄";			document.print.color.options[0].text	= "칼라인쇄";
															  document.print.color.options[1].value	= "---";			document.print.color.options[1].text	= "---";
															  document.print.color.value = "칼라인쇄"
														   }
														 } //
													  
													   //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				
  												   </select>
                                                  </td></tr>
            <tr><td width=75><li>수량</td>  <td>
                      <select name="shuliang" onChange="javascript:CostChange();">
													<SCRIPT LANGUAGE="JavaScript">
                      <!--
											 function qty_change(){
								   	if (document.print.pum.value == "대봉투") {
 										   	if (document.print.jaejil.value == "120모조" || document.print.jaejil.value == "줄레쟈크" || document.print.jaejil.value == "체크레쟈크"){
															  document.print.shuliang.options[0].value	= "1000";			  document.print.shuliang.options[0].text	= "1000";
															  document.print.shuliang.options[1].value	= "2000";			document.print.shuliang.options[1].text	= "2000";
															  document.print.shuliang.options[2].value	= "3000";			  document.print.shuliang.options[2].text	= "3000";
															  document.print.shuliang.value = "1000"
														   }
														  }
								   	if (document.print.pum.value == "소봉투(일반형)") {
 										   	if (document.print.jaejil.value == "100모조" || document.print.jaejil.value == "120모조" || document.print.jaejil.value == "줄레쟈크" || document.print.jaejil.value == "체크레쟈크" || document.print.jaejil.value == "탄트지" ){
															  document.print.shuliang.options[0].value	= "1000";			  document.print.shuliang.options[0].text	= "1000";
															  document.print.shuliang.options[1].value	= "2000";			document.print.shuliang.options[1].text	= "2000";
															  document.print.shuliang.options[2].value	= "3000";			  document.print.shuliang.options[2].text	= "3000";
															  document.print.shuliang.value = "1000"
														   }
														  }
								   	if (document.print.pum.value == "소봉투(쟈켓형)") {
 										   	if (document.print.jaejil.value == "100모조" || document.print.jaejil.value == "120모조" || document.print.jaejil.value == "줄레쟈크" || document.print.jaejil.value == "체크레쟈크"){
															  document.print.shuliang.options[0].value	= "1000";			  document.print.shuliang.options[0].text	= "1000";
															  document.print.shuliang.options[1].value	= "2000";			document.print.shuliang.options[1].text	= "2000";
															  document.print.shuliang.options[2].value	= "3000";			  document.print.shuliang.options[2].text	= "3000";
															  document.print.shuliang.value = "1000"
														   }
														  }
													  } //
													  
													   //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				
  												   </select>
                                                  </td></tr>


            <tr><td width=75><li>가격</td>  <td><input type=text name=jiage size='10' value='0' readonly >&nbsp;원</td></tr>
            <tr><td width=75><li>포인트</td>  <td><input type=hidden name=point size='10' value='0.05' readonly >구매액의 <b>5%</b>를 포인트로 적립</td></tr>
            <tr><td colspan=2>
            <table>
              <tr><td><font color=darkgray>
                     ※ 봉투에 들어갈 로고,주소,전화번호 등은 첨부파일 또는<br>&nbsp;&nbsp;&nbsp;&nbsp;이메일(bimchi@empal.com)로 보내주시면 됩니다.
                      </font>
                  </td></tr>
            </table>
                  </td></tr>
        </TABLE>

<!--------------------------------- ★★★★ 가격계산 시작 ★★★★ ------------------------------------>

<SCRIPT LANGUAGE="JavaScript">

function CostChange() {
  pum_code	= document.print.pum.value;
  jaejil_code	= document.print.jaejil.value;
  color_code	= document.print.color.value;
  qty_code	= document.print.shuliang.value;

			if(pum_code == "대봉투"){ 
				if(jaejil_code == "120모조" && color_code == "흑백인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 77000  }
					else if( qty_code == 2000) { document.print.jiage.value = 147000}
					else if( qty_code == 3000) { document.print.jiage.value = 212000}
				 }
				if(jaejil_code == "120모조" && color_code == "칼라인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 95000  }
					else if( qty_code == 2000) { document.print.jiage.value = 185000}
					else if( qty_code == 3000) { document.print.jiage.value = 270000}
				 }
				if(jaejil_code == "줄레쟈크" && color_code == "흑백인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 85000  }
					else if( qty_code == 2000) { document.print.jiage.value = 165000}
					else if( qty_code == 3000) { document.print.jiage.value = 240000}
				 }
				if(jaejil_code == "줄레쟈크" && color_code == "칼라인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 110000  }
					else if( qty_code == 2000) { document.print.jiage.value = 210000}
					else if( qty_code == 3000) { document.print.jiage.value = 305000}
				 }
				if(jaejil_code == "체크레쟈크" && color_code == "흑백인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 85000  }
					else if( qty_code == 2000) { document.print.jiage.value = 165000}
					else if( qty_code == 3000) { document.print.jiage.value = 240000}
				 }
				if(jaejil_code == "체크레쟈크" && color_code == "칼라인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 110000  }
					else if( qty_code == 2000) { document.print.jiage.value = 210000}
					else if( qty_code == 3000) { document.print.jiage.value = 305000}
				 }
       } //대봉투

			if(pum_code == "소봉투(일반형)"){ 
				if(jaejil_code == "100모조" && color_code == "흑백인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 46000  }
					else if( qty_code == 2000) { document.print.jiage.value = 86000}
					else if( qty_code == 3000) { document.print.jiage.value = 121000}
				 }
				if(jaejil_code == "100모조" && color_code == "칼라인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 53000  }
					else if( qty_code == 2000) { document.print.jiage.value = 99000}
					else if( qty_code == 3000) { document.print.jiage.value = 133000}
				 }
				if(jaejil_code == "120모조" && color_code == "흑백인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 49000  }
					else if( qty_code == 2000) { document.print.jiage.value = 89000}
					else if( qty_code == 3000) { document.print.jiage.value = 130000}
				 }
				if(jaejil_code == "120모조" && color_code == "칼라인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 55000  }
					else if( qty_code == 2000) { document.print.jiage.value = 102000}
					else if( qty_code == 3000) { document.print.jiage.value = 145000}
				 }
				if(jaejil_code == "줄레쟈크" && color_code == "흑백인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 55000  }
					else if( qty_code == 2000) { document.print.jiage.value = 102000}
					else if( qty_code == 3000) { document.print.jiage.value = 145000}
				 }
				if(jaejil_code == "줄레쟈크" && color_code == "칼라인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 60000  }
					else if( qty_code == 2000) { document.print.jiage.value = 107000}
					else if( qty_code == 3000) { document.print.jiage.value = 150000}
				 }
				if(jaejil_code == "체크레쟈크" && color_code == "흑백인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 55000  }
					else if( qty_code == 2000) { document.print.jiage.value = 102000}
					else if( qty_code == 3000) { document.print.jiage.value = 145000}
				 }
				if(jaejil_code == "체크레쟈크" && color_code == "칼라인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 60000  }
					else if( qty_code == 2000) { document.print.jiage.value = 107000}
					else if( qty_code == 3000) { document.print.jiage.value = 150000}
				 }
       } //소봉투(일반형)

			if(pum_code == "소봉투(쟈켓형)"){ 
				if(jaejil_code == "100모조" && color_code == "칼라인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 53000  }
					else if( qty_code == 2000) { document.print.jiage.value = 99000}
					else if( qty_code == 3000) { document.print.jiage.value = 133000}
				 }
				if(jaejil_code == "120모조" && color_code == "칼라인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 55000  }
					else if( qty_code == 2000) { document.print.jiage.value = 102000}
					else if( qty_code == 3000) { document.print.jiage.value = 145000}
				 }
				if(jaejil_code == "줄레쟈크" && color_code == "칼라인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 60000  }
					else if( qty_code == 2000) { document.print.jiage.value = 107000}
					else if( qty_code == 3000) { document.print.jiage.value = 150000}
				 }
				if(jaejil_code == "체크레쟈크" && color_code == "칼라인쇄"){
					if (qty_code == 1000) { document.print.jiage.value = 60000  }
					else if( qty_code == 2000) { document.print.jiage.value = 107000}
					else if( qty_code == 3000) { document.print.jiage.value = 150000}
				 }
       } //소봉투(쟈켓형)
     } // function
 </SCRIPT>

        </td>
     </tr>
     <tr>
        <td align="" colspan="3">
        <TABLE border=0 bordercolor=lightgrey bgcolor='#fgfgfg' align="center" width="100%" bgcolor=""  cellpadding="5" cellspacing="5">
          <tr>
            <td width=100><li>성명(or회사명)</td>     <td colspan=3><input type=text name=gongsi size='20' value='<?=$data['name']?>'></td>
          </tr>
          <tr>
            <td width=100><li>전화번호</td>     <td><input type=text name=tel size='20' value='<?=$data['tel']?>'></td>
            <td width=100><li>담당자HP</td>     <td><input type=text name=hp size='20' value='<?=$data['hp']?>'></td>
          </tr>
          <tr>
            <td width=100><li>배송주소</td>     <td colspan=3><input type=text name=addr size='50' value='<?=$data['addr']?>'><br>
                                                              <input type=text name=addr2 size='35' value='<?=$data['addr2']?>'></td>
          </tr>
          <tr>
            <td width=100><li>수정문구<br>&nbsp;&nbsp;&nbsp;&nbsp;및 요구사항</td>     <td colspan=3><textarea name=memo rows=7 cols=62></textarea></td>
          </tr>
          <tr>
            <td width=100><li>첨부파일</td>
            <td colspan=3>
            <input type="file" name="upfile" size="40" maxlength='60' style="BORDER-BOTTOM: 1px solid; BORDER-LEFT: 1px solid; BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid;" ><br><br>
		  &nbsp;<b><font color="#CC6600">용량이 큰 파일</font></b>인 경우는 <b><font color="#CC6600">bimchi@empal.com</font></b>으로  보내주세요.</td>
            <tr><td colspan=4 align=center><input type=submit value='주문하기'> &nbsp;&nbsp;&nbsp;
                                           <input type=reset value='새로고침'>
            </td></tr>
        </TABLE>
        </td>
     </tr>
</TABLE>
</FORM>




<?php } else if ($sub == 박스) { ?>
<TABLE border=0 bordercolor=blue align="center" width="95%" bgcolor="">
     <tr>
        <td align="" colspan=""><a href="print.php">박스</a></td>
     </tr>
</TABLE>





<?php } else if ($sub == 메모지) { ?>
<FORM name=print action='print_post.php' method="post" enctype="multipart/form-data">
<TABLE border=0 bordercolor=blue align="center" width="95%" background="img/title_bg1.gif">
  <tr><td align=center><div style="font-weight:bold; font-size:12px; margin:7px 0 0 10px; ">::::: <?=$sub?> 주문하기 :::::</div></td></tr>
</TABLE>
<TABLE border=1 bordercolor=lightgrey align="center" width="95%" bgcolor="">
     <tr>
        <td align="" colspan="" width=45% height=150 valign=top>
        
        <TABLE border=0 bordercolor=lightgrey align="center" width="95%" bgcolor="">
            <tr><td height=125 align=center><img src="http://boragift.com/pdtImages/contentsImages/11322189166693.gif" width='150' height='150'></td></tr>
            <tr><td height=25 align=center><a href="#" onclick="window.open('http://boragift.com/pdtImages/contentsImages/11322189166693.gif','확대이미지보기','width=500,height=500,toolbar=no,resizable=yes,scrollbars=no,left=0,top=0')">확대보기</a></td></tr>
        </TABLE>

        </td>
        <td align="" colspan="" valign=top>
        
        <TABLE border=1 bordercolor=lightgrey align="center" width="98%" bgcolor="">
            <tr><td width=75><li>품명</td>  <td width=250>
                <input type=hidden name=pum value='<?=$sub?>'>&nbsp;<b><?=$sub?></b>
            </td></tr>
            <tr><td width=75><li>재질</td>  <td>
                <input type=hidden name=jaejil value='70모조'>&nbsp;70모조지 (※ 흑백1도인쇄)
                                            </td></tr>
            <tr><td width=75><li>수량</td>  <td>
                <select name=shuliang onChange="javascript:CostChange();">
                    <option value='00'>선택하세요</option>
                    <option value='300'>300권</option>
                    <option value='600'>600권</option>
                    <option value='900'>900권</option>
                    <option value='1200'>1200권</option>
                    <option value='1500'>1500권</option>
                </select> (※ 1권 = 100매)
                                            </td></tr>


            <tr><td width=75><li>가격</td>  <td><input type=text name=jiage size='10' value='0' readonly >&nbsp;원</td></tr>
            <tr><td width=75><li>포인트</td>  <td><input type=hidden name=point size='10' value='0.05' readonly >구매액의 <b>5%</b>를 포인트로 적립</td></tr>
        </TABLE>

<!--------------------------------- ★★★★ 가격계산 시작 ★★★★ ------------------------------------>

<SCRIPT LANGUAGE="JavaScript">

function CostChange()  
{
  pum_code	= document.print.pum.value;
  jaejil_code	= document.print.jaejil.value;
  qty_code	= document.print.shuliang.value;

					if (qty_code == 300) { document.print.jiage.value = 120000  }
					else if( qty_code == 600) { document.print.jiage.value = 230000}
					else if( qty_code == 900) { document.print.jiage.value = 340000}
					else if( qty_code == 1200) { document.print.jiage.value = 450000}
					else if( qty_code == 1500) { document.print.jiage.value = 560000}
				 }
 </SCRIPT>

        </td>
     </tr>
     <tr>
        <td align="" colspan="3">
        <TABLE border=0 bordercolor=lightgrey bgcolor='#fgfgfg' align="center" width="100%" bgcolor=""  cellpadding="5" cellspacing="5">
          <tr>
            <td width=100><li>성명(or회사명)</td>     <td colspan=3><input type=text name=gongsi size='20' value='<?=$data['name']?>'></td>
          </tr>
          <tr>
            <td width=100><li>전화번호</td>     <td><input type=text name=tel size='20' value='<?=$data['tel']?>'></td>
            <td width=100><li>담당자HP</td>     <td><input type=text name=hp size='20' value='<?=$data['hp']?>'></td>
          </tr>
          <tr>
            <td width=100><li>배송주소</td>     <td colspan=3><input type=text name=addr size='50' value='<?=$data['addr']?>'><br>
                                                              <input type=text name=addr2 size='35' value='<?=$data['addr2']?>'></td>
          </tr>
          <tr>
            <td width=100><li>들어갈 문구<br>&nbsp;&nbsp;&nbsp;&nbsp;및 요구사항</td>     <td colspan=3><textarea name=memo rows=7 cols=62></textarea></td>
          </tr>
          <tr>
            <td width=100><li>첨부파일</td>
            <td colspan=3>
            <input type="file" name="upfile" size="40" maxlength='60' style="BORDER-BOTTOM: 1px solid; BORDER-LEFT: 1px solid; BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid;" ><br><br>
		  &nbsp;<b><font color="#CC6600">용량이 큰 파일</font></b>인 경우는 <b><font color="#CC6600">bimchi@empal.com</font></b>으로  보내주세요.</td>
            <tr><td colspan=4 align=center><input type=submit value='주문하기'> &nbsp;&nbsp;&nbsp;
                                           <input type=reset value='새로고침'>
            </td></tr>
        </TABLE>
        </td>
     </tr>
</TABLE>
</FORM>





<?php } ?>

<?php
    include "footer_dw.php";
  }
?> 