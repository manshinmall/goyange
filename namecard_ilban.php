<?php include_once "header.php"; ?>
<div class="m-shop-head"><div><h1>일반명함</h1><p>사이즈 86×52mm · 코팅/비코팅</p></div><div class="m-crumb"><a href="main.htm?chu1000=<?=$chu1000?>">HOME</a> &gt; 일반명함</div></div>

<?php
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>

<SCRIPT language="javascript">
<!--
function ShowProgress()
{

// 가격콤마삭제
  var nocomma = document.product_form.price.value.replace(/,/gi,''); // 불러온 값중에서 컴마를 제거 
  var price = nocomma;
  document.product_form.price.value=price;

// 입력폼 체크 시작
	if (product_form.paper_code.value == "null"){ 
	  alert ("재질을 선택하세요.") ;
	  product_form.paper_code.focus () ;
	  return false;
	}
	if (product_form.color_code.value == "0"){
	  alert ("단면/양면을 선택하세요.") ;
	  product_form.color_code.focus () ;
	  return false;
	}
	else if (product_form.qty_code.value == "0")
	{
	  alert ("수량을 선택하세요.") ;
	  product_form.qty_code.focus () ;
	  return false;
	}
	else if (product_form.design.value == "00")
	{
	   alert ("디자인여부를 선택해주세요.") ;
	   product_form.design.focus () ;
	   return false;
	 }
	else if (product_form.price.value == 0)
	{
	  alert ("금액를 입력하세요.") ;
	  product_form.price.focus () ;
	  return false;
	}
	
	/*else if (product_form.upfile.value == "")
	{
	  alert ("파일을 선택하세요.") ;
	  product_form.upfile.focus () ;
	  return false;
	}*/

	/*else if (product_form.upfile.value.length<5 || product_form.upfile.value.indexOf(".")<0)  // 첨부파일이름이 없으면....
	{
		alert("파일을 선택하세요.");
		return false;
	}*/

	else { 


// 주문폼 action처리 
		var f = document.product_form;
   		      f.action = "namecard_post.php";
        		f.method = "POST";
			return true;
	}
}

//-->


<!-- Textarea 입력제한
function CheckStrLen(maxlen,field)
 {
   var temp; //들어오는 문자값...
   var msglen;
   msglen = maxlen*2;
   var value= field.value;
   
   l =  field.value.length; 
   tmpstr = "" ;

   if (l == 0)
   {
    value = maxlen*2;
   }
   else 
   {
    for(k=0;k<l;k++)
    {
     temp =value.charAt(k);

     if (escape(temp).length > 4)
   msglen -= 2;
     else
   msglen--;
    
     if(msglen < 0) 
     {
   alert("총 영문 "+(maxlen*2)+"자 한글 " + maxlen + "자 까지 보내실수 있습니다.");
    field.value= tmpstr;
   break;
     }
     else 
     {
   tmpstr += temp;
     }
    }
   }
 }
//-->
</SCRIPT>

           <Td align=center valign=top>

<!--- 내용시작 ------->

<?php include "namecard_cata.php"; ?>

     <?php require_once __DIR__ . "/product_banner.php"; echo product_banner('main_namecard_ilban.gif'); ?>

<?php include __DIR__ . "/kakao_notice.php"; ?>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=620 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <a href="namecard.php?cata=namecard">명함</a> >> <b>일반명함</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD>  
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
       <td bgcolor="ffffff" style="padding-left:5px"><input type=hidden name=kind_code value='일반명함'><b>일반명함</b> (사이즈:86x52mm)
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>재질</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select class="input_login" name="paper_code" onChange="javascript:yangdan_change();qty_change();design_change();CostChange();cm();">
          		  <option value="null" selected>:::::선택하세요:::::</option>
          			<option value="코팅">코팅지</option>
      	    		<option value="비코팅">비코팅지</option>

						  </select>
        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>단/양면</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select class="input_login" name="color_code" onChange="javascript:qty_change();design_change();CostChange();cm();;">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function yangdan_change(){													  
														   if(document.product_form.paper_code.value == "코팅"){
															  document.product_form.color_code.options[0].value = "단면";		document.product_form.color_code.options[0].text  = "단면";
															  document.product_form.color_code.options[1].value = "양면";		document.product_form.color_code.options[1].text  = "양면";
															  document.product_form.color_code.value = "단면"
														   }
														   else if(document.product_form.paper_code.value == "비코팅"){
															  document.product_form.color_code.options[0].value = "단면";		document.product_form.color_code.options[0].text  = "단면";
															  document.product_form.color_code.options[1].value = "양면";		document.product_form.color_code.options[1].text  = "양면";
															  document.product_form.color_code.value = "단면"
														   }
													   }
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  </select>

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>건수 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
													<select class="input_login" name="product_num" onChange="javascript:design_change();CostChange();cm();">
													  <option value="1">1</option>						  <option value="2">2</option>
													  <option value="3">3</option>						  <option value="4">4</option>
													  <option value="5">5</option>						  <option value="6">6</option>
													  <option value="7">7</option>						  <option value="8">8</option>
													  <option value="9">9</option>						  <option value="10">10</option>
													  <option value="11">11</option>					  <option value="12">12</option>
													  <option value="13">13</option>					  <option value="14">14</option>
													  <option value="15">15</option>					  <option value="16">16</option>
													  <option value="17">17</option>					  <option value="18">18</option>
													  <option value="19">19</option>					  <option value="20">20</option>
													</select> 명분(인원수)

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>건당 수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select class="input_login" name="qty_code" onChange="javascript:design_change();CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change()
													  {
														if (document.product_form.paper_code.value == "코팅" || document.product_form.paper_code.value == "비코팅")
														 {
															  document.product_form.qty_code.options[0].value	= "0";			  document.product_form.qty_code.options[0].text	= "----";
															  document.product_form.qty_code.options[1].value	= "500";			  document.product_form.qty_code.options[1].text	= "500";
															  document.product_form.qty_code.options[2].value	= "1000";			  document.product_form.qty_code.options[2].text	= "1000";
															  document.product_form.qty_code.options[3].value	= "2000";			  document.product_form.qty_code.options[3].text	= "2000";
															  document.product_form.qty_code.options[4].value	= "3000";			  document.product_form.qty_code.options[4].text	= "3000";
															  document.product_form.qty_code.options[5].value = "4000";				document.product_form.qty_code.options[5].text  = "4000";
															  document.product_form.qty_code.options[6].value = "5000";				document.product_form.qty_code.options[6].text  = "5000";
															  document.product_form.qty_code.options[7].value = "10000";			document.product_form.qty_code.options[7].text  = "10000";
															  document.product_form.qty_code.value = "500"
 													    }
													   }
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
													</select> 매

                       <tr> 
                           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>디자인여부 </td>
                           <td bgcolor="ffffff" style="padding-left:5px">
													<select class="input_login" name="design" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function design_change() {
														if (document.product_form.color_code.value == "단면")
														 {
															  document.product_form.design.options[0].value	= "원본파일접수";			document.product_form.design.options[0].text	= "원본파일접수";
															  document.product_form.design.options[1].value	= "재주문";			      document.product_form.design.options[1].text	= "재주문";
															  document.product_form.design.options[2].value	= "디자인의뢰";			  document.product_form.design.options[2].text	= "디자인의뢰";
															  document.product_form.design.value = "디자인의뢰"
                             }
														else if (document.product_form.color_code.value == "양면")
														 {
															  document.product_form.design.options[0].value	= "원본파일접수";			document.product_form.design.options[0].text	= "원본파일접수";
															  document.product_form.design.options[1].value	= "재주문";			      document.product_form.design.options[1].text	= "재주문";
															  document.product_form.design.options[2].value	= "디자인의뢰";			  document.product_form.design.options[2].text	= "디자인의뢰";
															  document.product_form.design.value = "디자인의뢰"
                             }
                            } // end
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  <option value="0">-------------</option>
													  </select>

<!---- 가격에 콤마넣기 ------------------------->
<script>
 //문자를 받아서 3자리마다 콤마를 찍어 반환한다.
 String.prototype.comma=function(){
  var str=new Array();
  var v=this.replace(/,/gi,''); //콤마를 빈문자열로 대체
  for(var i=0;i<=v.length;i++){ //문자열만큼 루프를 돈다.
   str[str.length]=v.charAt(v.length-i); //스트링에 거꾸로 담음
   if(i%3==0&&i!=0&&i!=v.length){ //첫부분이나, 끝부분에는 콤마가 안들어감
    str[str.length]='.'; //세자리마다 점을 찍음 - 배열을 핸들링할때 쉼표가 들어가면 헛갈리므로
   }
  }
  str=str.reverse().join('').replace(/\./gi,','); //배열을 거꾸로된 스트링으로 바꾼후에, 점을 콤마로 치환
 return str;
 }

 function cm(){
  var price = document.product_form.price.value;
  var tmp=parseInt(price); //폼0과 폼1의값(콤마제거된)을 더한값을 폼2에 출력
  document.product_form.price.value=String(tmp).comma();
 }
</script>
<!----// 가격에 콤마넣기 ------------------------->

        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>가격
           <td bgcolor="ffffff" style="padding-left:5px"> 
               <input type="text" name="price" value="0" size='8' readonly class='box1' style="border:0; font-weight:bold; color:green; cursor:pointer;">원
  </table>

      </TD>
      <TD width=50>&nbsp;&nbsp;</TD>
      <TD valign=top>

<!--------------------------------- 첨부 메모 테이블 시작 ------------------------------------>
  <TABLE width="370" border="0" cellspacing="1" cellpadding="0" bgcolor="D3D3D3"> <!--- t06 --->
     <tr> 
        <td width=<?=$width?> height="70" bgcolor="FAFAFA" style="padding-left:10px"><li>파일첨부</td>
        <td bgcolor="ffffff">&nbsp;
	          <input type="file" class="input_login" name="upfile" size="25" maxlength='60' style="BORDER-BOTTOM: 1px solid; BORDER-LEFT: 1px solid; BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid;" ><br><br>
		        &nbsp;<b><font color="#CC6600">용량이 큰 파일</font></b>인 경우는
		                                       <br>&nbsp;<?php include "email_attach.php";?>으로  보내주세요.
		    </td>
     </tr>
<!--------------------------------- 메모시작 ------------------------------------>
     <tr> 
        <td width=<?=$width?> height=139 bgcolor="FAFAFA" style="padding-left:10px"><li>메모</td>
        <td bgcolor="ffffff">&nbsp; 글자 제한은 100자입니다. ^^<BR>&nbsp;
            <textarea name="memo" class="input_login" rows="5" cols="39"  onChange="CheckStrLen('100',this);" onKeyUp="CheckStrLen('100',this);"></textarea>
        </td>
  </TABLE> <!--- t06 --->
<!--------------------------------- 첨부 메모 테이블끝 ------------------------------------>
     
      </TD>
     </TR>
   </TAble>
<p align=center><input type="submit" value="주문하기" onClick="return ShowProgress();" style="width:120px;height:30px;"></p>

</FORM>



<!--------- 도움설명글 ------------>
<br>
<?php
if($_SESSION['chu1000'] == "printmong"){
   $eemail = "printmong@daum.net";
} else if($_SESSION['chu1000'] == "hunminprint"){
   $eemail = "ahn4462@naver.com";
} else {
   $eemail = "01075881808@daum.net";
}
?>
              <div style="width:90%; max-width:90%; margin:30px auto 24px; border:1px solid #e3e8ef; border-radius:14px; overflow:hidden; background:#fff; box-shadow:0 3px 14px rgba(31,78,121,0.10); text-align:left;">
                <div style="display:flex; align-items:center; gap:8px; background:linear-gradient(135deg,#2f7fd1,#4aa3e8); padding:11px 20px; color:#fff; font-size:16px; font-weight:700; letter-spacing:-0.3px;">
                  <span style="font-size:17px;">📋</span> 주문 도움설명
                </div>
                <ol style="margin:0; padding:12px 20px; list-style:none; font-size:13px; line-height:1.6; color:#3d4652;">
                  <li style="display:flex; gap:10px; padding:8px 0; border-bottom:1px dashed #eef1f5;"><span style="flex:0 0 20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background:#2f7fd1; color:#fff; font-size:11px; font-weight:700;">1</span><span>디자인의뢰는 '디자인편집의뢰'를 말하며, 로고가 들어갈 경우 로고원본(일러스트파일 또는 이미지파일)을 보내주셔야 합니다.</span></li>
                  <li style="display:flex; gap:10px; padding:8px 0; border-bottom:1px dashed #eef1f5;"><span style="flex:0 0 20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background:#2f7fd1; color:#fff; font-size:11px; font-weight:700;">2</span><span>로고제작의뢰 시 5만원의 제작비용이 청구되며, 생각하시는 기본형태를 보내주시면 1만원에 로고편집비만 보내주셔야 합니다.</span></li>
                  <li style="display:flex; gap:10px; padding:8px 0; border-bottom:1px dashed #eef1f5;"><span style="flex:0 0 20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background:#2f7fd1; color:#fff; font-size:11px; font-weight:700;">3</span><span>라운딩, 형압, 엠보싱, 별색 등 후가공을 원하실 경우 문의주시기 바랍니다.</span></li>
                  <li style="display:flex; gap:10px; padding:8px 0; border-bottom:1px dashed #eef1f5;"><span style="flex:0 0 20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background:#2f7fd1; color:#fff; font-size:11px; font-weight:700;">4</span><span>일반명함, 고품격명함, 휘라레, 누보지명함의 경우 익일출고되며, 나머지는 하루 더 소요됩니다.</span></li>
                  <li style="display:flex; gap:10px; padding:8px 0; border-bottom:1px dashed #eef1f5;"><span style="flex:0 0 20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background:#2f7fd1; color:#fff; font-size:11px; font-weight:700;">5</span><span>배송비는 착불원칙입니다.</span></li>
                  <li style="display:flex; gap:10px; padding:8px 0;"><span style="flex:0 0 20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background:#2f7fd1; color:#fff; font-size:11px; font-weight:700;">6</span><span>주문이 번거우실 경우 이메일(<b style="color:#2f7fd1;"><?=$eemail?></b>)로 파일첨부해서 보내주셔도 바로 주문접수됩니다.</span></li>
                </ol>
              </div>
<!---------// 도움설명글 ------------>




<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>


<!--------------------------------- 가격계산 ------------------------------------>

<SCRIPT LANGUAGE="JavaScript">
<!--
function CostChange()  // ★★★★ 가격계산 ★★★★
{
  subtitle	= document.product_form.product_num.value;   // 건수
  paper_code	= document.product_form.paper_code.value;
  color_code	= document.product_form.color_code.value;
  qty_code	= document.product_form.qty_code.value;
  design	= document.product_form.design.value;

  <?php if($_SESSION['chu1000'] == "hunminprint"){?>
     $add = 5000;
  <?php }else{?>
     $add = 0;
  <?php }?>

  if(paper_code == "코팅" || paper_code == "비코팅"){ 
		if(color_code == "단면"){
      if(design == "원본파일접수" || design == "재주문"){
		   if(qty_code == 200){document.product_form.price.value = 6500*subtitle + $add}
		   else if(qty_code == 500){document.product_form.price.value = 7000*subtitle + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 14000*subtitle + $add}
		   else if(qty_code == 2000){document.product_form.price.value = 28000*subtitle + $add}
		   else if(qty_code == 3000){document.product_form.price.value = 35000*subtitle + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 40000*subtitle + $add}
		   else if(qty_code == 5000){document.product_form.price.value = 48000*subtitle + $add}
		   else if(qty_code == 10000){document.product_form.price.value = 74000*subtitle + $add}
     } else if (design == "디자인의뢰"){
		   if(qty_code == 200){document.product_form.price.value = 9500*subtitle + $add}
		   else if(qty_code == 500){document.product_form.price.value = (7000*subtitle)+3000 + $add}
		   else if(qty_code == 1000){document.product_form.price.value = (14000*subtitle)+3000 + $add}
		   else if(qty_code == 2000){document.product_form.price.value = (28000*subtitle)+3000 + $add}
		   else if(qty_code == 3000){document.product_form.price.value = (35000*subtitle)+3000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = (40000*subtitle)+3000 + $add}
		   else if(qty_code == 5000){document.product_form.price.value = (48000*subtitle)+3000 + $add}
		   else if(qty_code == 10000){document.product_form.price.value = (74000*subtitle)+3000 + $add}
     }
		} //
		else if(color_code == "양면"){
      if(design == "원본파일접수" || design == "재주문"){
		   if(qty_code == 200){document.product_form.price.value = 8000*subtitle + $add}
		   else if(qty_code == 500){document.product_form.price.value = 9000*subtitle + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 18000*subtitle + $add}
		   else if(qty_code == 2000){document.product_form.price.value = 32000*subtitle + $add}
		   else if(qty_code == 3000){document.product_form.price.value = 41000*subtitle + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 48000*subtitle + $add}
		   else if(qty_code == 5000){document.product_form.price.value = 58000*subtitle + $add}
		   else if(qty_code == 10000){document.product_form.price.value = 84000*subtitle + $add}
     } else if (design == "디자인의뢰"){
		   if(qty_code == 200){document.product_form.price.value = (8000*subtitle)+5000 + $add}
		   else if(qty_code == 500){document.product_form.price.value = (9000*subtitle)+5000 + $add}
		   else if(qty_code == 1000){document.product_form.price.value = (18000*subtitle)+5000 + $add}
		   else if(qty_code == 2000){document.product_form.price.value = (32000*subtitle)+5000 + $add}
		   else if(qty_code == 3000){document.product_form.price.value = (41000*subtitle)+5000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = (48000*subtitle)+5000 + $add}
		   else if(qty_code == 5000){document.product_form.price.value = (58000*subtitle)+5000 + $add}
		   else if(qty_code == 10000){document.product_form.price.value = (84000*subtitle)+5000 + $add}
     }
		} //   
  } //
 } // end
//-->
</SCRIPT>

<?php include_once "footer.php";?>
