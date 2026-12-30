<?php include "header_point.php"; ?>

<script language="javascript">
<!--
function member_chk(){
	var f=document.memberIns;

	if(f.name.value==""){
		alert('이름을 입력하세요');
		f.name.focus();
		return false;
	}

	if(f.jumin1.value==""){
		alert('주민번호를 입력하세요');
		f.jumin1.focus();
		return false;
	}
	
	if(f.jumin2.value==""){
		alert('주민번호를 입력하세요');
		f.jumin2.focus();
		return false;
	}

	if(f.hp1.value==""){
		alert('핸드폰번호를 입력하세요');
		f.hp1.focus();
		return false;
	}

	if(f.hp2.value==""){
		alert('핸드폰번호를 입력하세요');
		f.hp2.focus();
		return false;
	}

	if(f.hp3.value==""){
		alert('핸드폰번호를 입력하세요');
		f.hp3.focus();
		return false;
	}

	if(f.email.value==""){
		alert('이메일을 입력하세요');
		f.email.focus();
		return false;
	}

	if(f.telecom.value==""){
		alert('통신사를 선택하세요');
		f.telecom.focus();
		return false;
	}

	if(f.maker.value==""){
		alert('제조사를 선택하세요');
		f.maker.focus();
		return false;
	}

	f.submit();
}

-->
</script>

<?php
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>


   <Td align=center valign=top>

<!--- 내용시작 ------->


              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

  <table border=0 bordercolor=red width="600" align="center" cellspacing=0 cellpadding=0> 
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > <a href="point_ad.php">포인트무료충전</a> > 핸드폰요금절감&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>

  <table border=0 bordercolor=red width="590" align="center" cellspacing=0 cellpadding=0 height="627" background="img/proa_080_batang.gif"> 
    <tr><td height=10></td></tr>
  </table>




<div id="Layer" style="position:absolute;top:480px;left:460px;width:400px;height:300px;z-index:1;overflow:auto;">
						<table align="center" border="0" cellpadding="0" cellspacing="0" bordercolor="white" bordercolordark="white" bordercolorlight="white" width="367">
						<form name="memberIns" method="post" action="080_post.php" enctype="multipart/form-data" onsubmit="return member_chk()">
                 <input type=hidden name=cata value='080'>
							<tr>
                                <td height="1" colspan="2" width="367">
                                    
                                </td>
                            </tr>
							<tr>
                                <td height="7" colspan="2" width="367">
                                    
                                </td>
                            </tr>
							<tr>
                                <td height="1" colspan="2" width="367">
                                    
                                </td>
                            </tr>
                            <tr>
                                <td bgcolor="#F0E6FF" width="117">
                                    <p>ㆍ이름</p>
                                </td>
                                <td width="250">
                                    <p>&nbsp;<input type="text" name="name" size="15" style="border-width:1pt; border-color:rgb(204,204,204); border-style:solid;" STYLE="ime-mode:active"></p>
                                </td>
                            </tr>
                            <tr>
                                <td height="1" colspan="2" width="367">
                                    
                                </td>
                            </tr>
							<tr>
                                <td height="14" bgcolor="#F0E6FF" width="117">
                                    <p>ㆍ주민등록번호</p>
                                </td>
                                <td width="250">
                                    <p>&nbsp;<input type="text" name="jumin1" size="6" maxlength="6" style="border-width:1pt; border-color:rgb(204,204,204); border-style:solid;">-<input type="text" name="jumin2" size="7" maxlength="7" style="border-width:1pt; border-color:rgb(204,204,204); border-style:solid;"> 
                <font color="red">[휴대폰 명의자 입력]</font></p>
                                </td>
                            </tr>
							<tr>
                                <td height="1" colspan="2" width="367">
                                    
                                </td>
                            </tr>
                            <tr>
                                <td height="14" bgcolor="#F0E6FF" width="117">
                                    <p>ㆍ연락처(휴대폰)</p>
                                </td>
                                <td width="250">
                                    <p>&nbsp;<input type="text" name="hp1" size="4" maxlength="3" style="border-width:1pt; border-color:rgb(204,204,204); border-style:solid;">-<input type="text" name="hp2" size="5" maxlength="4" style="border-width:1pt; border-color:rgb(204,204,204); border-style:solid;">-<input type="text" name="hp3" size="5" maxlength="4" style="border-width:1pt; border-color:rgb(204,204,204); border-style:solid;"></p>
                                </td>
                            </tr>
                            <tr>
                                <td height="14" bgcolor="#F0E6FF" width="117">
                                    <p>ㆍ이메일</p>
                                </td>
                                <td width="250">
                                    <p>&nbsp;<input type="text" name="email" size="20" style="border-width:1pt; border-color:rgb(204,204,204); border-style:solid;"></p>
                                </td>
                            </tr>
              <tr>
                                <td height="1" colspan="2" width="367">
                                    
                                </td>
                            </tr>
							<tr>
                                <td bgcolor="#F0E6FF" width="117" height="25">
                                    <p>ㆍ통신사</p>
                                </td>
                                <td width="250" height="25">
                                    <p>
									&nbsp;<select name="telecom">
										<option value="">:::::선택::::::</option>
										<option value="SKT" >SKT</option>
										<option value="KTF" >KTF</option>
										<option value="LGT" >LGT</option>
									</select>
                                </td>
							</tr>
							<tr>
                                <td bgcolor="#F0E6FF" width="117" height="25">
                                    <p>ㆍ제조사</p>
                                </td>
                                <td width="250" height="25">
                                    <p>
                  &nbsp;<select name="maker">
										<option value="">:::::선택:::::</option>
										<option value="anycall" >애니콜</option>
										<option value="cyon" >CYON</option>
										<option value="sky" >SKY</option>
										<option value="moto" >모토로라</option>
										<option value="ever" >EVER</option>
										<option value="etc" >기타</option>
									</select>
                                </td>
							</tr>
							<tr>
                                <td bgcolor="#F0E6FF" width="117" height="25">
                                    <p>ㆍ모델명</p>
                                </td>
                                <td width="250" height="25">
                                    &nbsp;<input type=text name=model size=15 style="height:22px;"> (예 : sph-2000)
                                </td>
							</tr>
                            <tr>
                                <td height="38" bgcolor="#F0E6FF" width="117">
                                    <p>ㆍ요금제</p>
                                </td>
                                <td width="250">
                                    <p>
									<input type="radio" name="yogum" value="12.5" checked><font color="blue">후불제[과금 
                10초12.5원]</font><br>&nbsp;&nbsp;해당통신사와 통합 청구 됩니다.
									</p>
                                </td>
                            </tr>
							<tr>
                                <td bgcolor="#F0E6FF" width="117" height="25">
                                    <p>ㆍ남기실말씀</p>
                                </td>
                                <td width="250" height="25">
                                    &nbsp;<textarea name=memo rows=3 cols=33></textarea>
                                </td>
							</tr>
							<tr>
                                <td height="1" colspan="2" width="367">
              </tr>
              <tr><td height=10></td></tr>
              <tr>
                 <td align=center colspan=2><input type=submit value="신청하기"></td>
              </tr>
             </form>
           </table>
</div>



<br><br><br>

  <table border=0 bordercolor=red width="550" align="center" cellspacing=0 cellpadding=0> 
    <tr><td height=10></td></tr>
    <tr><td align=center><b><font size=3>[자주묻는 질문]</font></b></td></tr>
    <tr><td height=10></td></tr>
    <tr><td height=25><b>[질문1] 기존 핸드폰 교체없이 그대로 이용할 수 있나요?</b></td></tr>
    <tr><td height=25>[답변] 네~ SKT,KTF,LGT이용자라면 모두 서비스를 받으실 수 있습으며, 핸드폰 및 핸드폰번호 교체없이 그대로 사용하실 수 있습니다.</td></tr>
    <tr><td height=10></td></tr>
    <tr><td height=25><b>[질문2] 핸드폰요금고지서가 이중으로 발행되나요? </b></td></tr>
    <tr><td height=25>[답변] 아닙니다~ 고객님께서 가입하신 기간통신사 고지서 한장에 합산되어 발행됩니다. 080접속번호를 누르지 않고 사용하신 통화료는 기간통신사 요금규정에 맞춰 원래대로 청구되며,
                             080접속번호를 누르고 통화하신 요금(12.5원/10초)에 대해서는 소액결재로 합산청구됩니다.</td></tr>
    <tr><td height=10></td></tr>
    <tr><td height=25><b>[질문3] 통화품질은 어떤가요?</b></td></tr>
    <tr><td height=25>[답변] 고객님께서 가입하신 이동통신사의 통신설비와 (주)KT의 지능망을 통해 서비스가 제공되기 때문에 현재 사용하시는 것과 다를 바가 없습니다.</td></tr>
    <tr><td height=10></td></tr>
    <tr><td height=25><b>[질문4] 080접속번호를 사용하지 않아도 비용이 발생하나요?</b></td></tr>
    <tr><td height=25>[답변] 아닙니다. 비용이 발생하지 않습니다. 12.5원/10초 요금제는 080접속번호를 눌러서 통화하셨을때에만 적용되는 요금제이며, 080접속번호를 누르지 않고
                      기존처럼 사용하셨을 경우에는 기간통신사에 가입하신 요금제(예:20원/10초) 그대로 기간통신사에서 청구됩니다.  </td></tr>
    <tr><td height=10></td></tr>
    <tr><td height=25><b>[질문5] 요금이 얼마나 절감되나요?</b></td></tr>
    <tr><td height=25>[답변] 기존 통신사의 사용요금 대비 40~60% 정도 절감된다고 보시면 됩니다. 실시간으로 사용금액을 확인할 수 있고, 기간통신사와 같이 후불통합청구되기 때문에 믿고 사용하셔도 됩니다.</td></tr>
    <tr><td height=10></td></tr>
    <tr><td height=25><b>[질문6] 통화방법은 어떻게 되나요?</b></td></tr>
    <tr><td height=25>[답변] 080접속번호(예:080-000-0000)을 누르면 바로 딩동~소리가 나며, 연이어 걸고자 하는 상대방전화번호를 누르고 #를 누르면 바로 통화연결이 됩니다.
                             매번 080접속번호 입력이 번거로우실 경우 자주거는 통화목록에 미리 저장해서 사용하시면 편리합니다. 핸드폰기종에 따라 자동연결프로그램사용이
                             가능한 기종이 있으며, 자동연결프로그램 사용가능한 핸드폰기종을 소지하신 분에 대해서는 자동연결프로그램을 문자로 무료로 보내드리니 다운받으셔서 설치하시면 됩니다.</td></tr>
    <tr><td height=10></td></tr>
    <tr><td height=25><b>[질문7] 접속번호 포함 전화번호 저장방법  </b></td></tr>
    <tr><td height=25>[답변] <font color=blue>080접속번호(예:080-000-0000) + P(수동대기-대부분 메뉴버튼누르면 나타남) + 상대방전화번호 + #</font>를 입력하신 후 저장해두시면 됩니다. 통화시 저장하신 이름을 선택해서 통화버튼을
                             누르며 바로 접속번호로 연결되며 딩동~ 소리가 들리면 핸드폰에 나타나는 [다음버튼]을 한번 더 누르시면 바로 상대방번호로 연결됩니다.
                             </td></tr>
    <tr><td height=30></td></tr>
  </table>

                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>

<br>



<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
    include_once "footer.php"; 
?> 