<?php include_once "header.php"; ?>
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

<style>.m-pb-mat{display:none !important;}</style>
     <?php require_once __DIR__ . "/product_banner.php"; echo product_banner('main_namecard_starsilver.gif'); ?>

<?php include __DIR__ . "/kakao_notice.php"; ?>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=620 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <a href="namecard.php?cata=namecard">명함</a> >> <b>스타드림명함</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD>  
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
       <td bgcolor="ffffff" style="padding-left:5px"><input type=hidden name=kind_code value='Stardream명함'><b>스타드림명함</b>
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>재질</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="paper_code" class="input_login" onChange="javascript:yangdan_change();qty_change();design_change();CostChange();chImg(this.value);cm();">
          			<option value="null">::::선택하세요::::</option>
          			<option value="화이트">화이트(흰색)</option>
          			<option value="실버">실버색상(은색)</option>
      	    		<option value="골드">골드색상(금색)</option>
<script>
 function chImg(){
  var v = document.product_form.paper_code.value;
  var src = "img/modern-real/namecard_banner_starwhite.jpg?v=3";
  var nm = "스타드림 화이트 240g";
  var ds = "순백의 진주빛 펄 · 반짝이는 화이트 광택";
  if(v == "실버"){
    src = "img/modern-real/namecard_banner_starsilver.jpg?v=2";
    nm = "스타드림 실버 240g";
    ds = "세련된 은빛 펄 · 눈부신 메탈릭 광택";
  }
  else if(v == "골드"){
    src = "img/modern-real/namecard_banner_stargold.jpg?v=2";
    nm = "스타드림 골드 240g";
    ds = "화려한 금빛 펄 · 눈부신 광택";
  }
  var imgs = document.querySelectorAll('.m-pb-shot img');
  for(var i=0;i<imgs.length;i++){ imgs[i].src = src; }
  var compat = document.getElementsByName('img')[0];
  if(compat){ compat.src = src; }
  var nEl = document.querySelector('.m-pb-mat strong');
  if(nEl){ nEl.textContent = nm; }
  var dEl = document.querySelector('.m-pb-mat-d');
  if(dEl){ dEl.textContent = ds; }
  }
</script>
						  </select>
        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>단/양면</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="color_code" class="input_login" onChange="javascript:qty_change();design_change();CostChange();cm();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function yangdan_change(){													  
														   if(document.product_form.paper_code.value == "실버"){
															  document.product_form.color_code.options[0].value = "단면";		document.product_form.color_code.options[0].text  = "단면";
															  document.product_form.color_code.options[1].value = "양면";		document.product_form.color_code.options[1].text  = "양면";
															  document.product_form.color_code.value = "단면"
														   }
														   else if(document.product_form.paper_code.value == "골드" || document.product_form.paper_code.value == "화이트"){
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
													<select name="product_num" class="input_login" onChange="javascript:design_change();CostChange();cm();">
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
							 <select name="qty_code" class="input_login" onChange="javascript:design_change();CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change()
													  {
														if (document.product_form.paper_code.value == "화이트" || document.product_form.paper_code.value == "실버" || document.product_form.paper_code.value == "골드")
														 {
															  document.product_form.qty_code.options[0].value	= "200";			  document.product_form.qty_code.options[0].text	= "200";
															  document.product_form.qty_code.options[1].value	= "400";			  document.product_form.qty_code.options[1].text	= "400";
															  document.product_form.qty_code.options[2].value	= "600";			  document.product_form.qty_code.options[2].text	= "600";
															  document.product_form.qty_code.options[3].value	= "800";			  document.product_form.qty_code.options[3].text	= "800";
															  document.product_form.qty_code.options[4].value	= "1000";			  document.product_form.qty_code.options[4].text	= "1000";
															  document.product_form.qty_code.value = "200"
 													    }
													   }
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				
													</select> 매

                       <tr> 
                           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>디자인여부 </td>
                           <td bgcolor="ffffff" style="padding-left:5px">
													<select name="design" class="input_login" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function design_change() {
														if (document.product_form.color_code.value == "단면")
														 {
															  document.product_form.design.options[0].value	= "원본파일접수";			document.product_form.design.options[0].text	= "원본파일접수";
															  document.product_form.design.options[1].value	= "재주문";			      document.product_form.design.options[1].text	= "재주문";
															  document.product_form.design.options[2].value	= "디자인의뢰";			  document.product_form.design.options[2].text	= "디자인의뢰";
															  document.product_form.design.value = "원본파일접수"
                             }
														else if (document.product_form.color_code.value == "양면")
														 {
															  document.product_form.design.options[0].value	= "원본파일접수";			document.product_form.design.options[0].text	= "원본파일접수";
															  document.product_form.design.options[1].value	= "재주문";			      document.product_form.design.options[1].text	= "재주문";
															  document.product_form.design.options[2].value	= "디자인의뢰";			  document.product_form.design.options[2].text	= "디자인의뢰";
															  document.product_form.design.value = "원본파일접수"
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

  if(paper_code == "화이트" || paper_code == "실버" || paper_code == "골드"){ 
		if(color_code == "단면"){
      if(design == "원본파일접수" || design == "재주문"){
		   if(qty_code == 200){document.product_form.price.value = 14000*subtitle + $add}
		   else if(qty_code == 400){document.product_form.price.value = 27000*subtitle + $add}
		   else if(qty_code == 600){document.product_form.price.value = 39000*subtitle + $add}
		   else if(qty_code == 800){document.product_form.price.value = 50000*subtitle + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 60000*subtitle + $add}
     } else if (design == "디자인의뢰"){
		   if(qty_code == 200){document.product_form.price.value = 17000*subtitle + $add}
		   else if(qty_code == 400){document.product_form.price.value = 30000*subtitle + $add}
		   else if(qty_code == 600){document.product_form.price.value = 42000*subtitle + $add}
		   else if(qty_code == 800){document.product_form.price.value = 53000*subtitle + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 63000*subtitle + $add}
     }
		} //
		else if(color_code == "양면"){
      if(design == "원본파일접수" || design == "재주문"){
		   if(qty_code == 200){document.product_form.price.value = 16000*subtitle + $add}
		   else if(qty_code == 400){document.product_form.price.value = 31000*subtitle + $add}
		   else if(qty_code == 600){document.product_form.price.value = 45000*subtitle + $add}
		   else if(qty_code == 800){document.product_form.price.value = 58000*subtitle + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 70000*subtitle + $add}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 200){document.product_form.price.value = 21000*subtitle + $add}
		   else if(qty_code == 400){document.product_form.price.value = 36000*subtitle + $add}
		   else if(qty_code == 600){document.product_form.price.value = 50000*subtitle + $add}
		   else if(qty_code == 800){document.product_form.price.value = 63000*subtitle + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 75000*subtitle + $add}
     }
		} //   
  } //
 } // end
//-->
</SCRIPT>

<?php include_once "footer.php";?>
