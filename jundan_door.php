<? include_once "header.php"; ?>
<?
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
	if (product_form.size_code.value == "null"){ 
	  alert ("사이즈를 선택하세요.") ;
	  product_form.size_code.focus () ;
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

<? include "jundan_cata.php"; ?>


     <table border=0 width=655 valign=top cellpadding=0 cellspacing=0>
       <TR><TD background="img/up.gif" width=655 height=36></TR>
       <TR><TD background="img/mu_middle.gif" align=center>
          <img src="img/jundan_door.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>
            
  <TAble border=0 width=600 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <a href="jundan.php?cata=jundan">전단지</a> >> <b>문고리전단지</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>  
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
       <td bgcolor="ffffff" style="padding-left:5px"><input type=hidden name=kind_code value='문고리전단'><b>문고리전단지</b>
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>사이즈</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="size_code" onChange="javascript:yangdan_change();qty_change();design_change();CostChange();cm();">
          		  <option value="null" selected>:::::선택하세요:::::</option>
          			<option value="16절">16절</option>
      	    		<option value="A4">A4</option>
						  </select>
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>종이재질</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="paper_code" onChange="javascript:qty_change();design_change();CostChange();cm();">
                  <option value='150아트'>150아트지</option>
						  </select>
        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>단/양면</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="color_code" onChange="javascript:qty_change();design_change();CostChange();cm();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function yangdan_change(){													  
														   if(document.product_form.size_code.value == "A4"){
															  document.product_form.color_code.options[0].value = "단면";		document.product_form.color_code.options[0].text  = "단면";
															  document.product_form.color_code.options[1].value = "양면";		document.product_form.color_code.options[1].text  = "양면";
															  document.product_form.color_code.value = "단면"
														   }
														   else if(document.product_form.size_code.value == "16절"){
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
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제작수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="qty_code" onChange="javascript:design_change();CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change()
													  {
														if (document.product_form.size_code.value == "A4")
														 {
															  document.product_form.qty_code.options[0].value	= "4000";			  document.product_form.qty_code.options[0].text	= "4000";
															  document.product_form.qty_code.options[1].value	= "8000";			  document.product_form.qty_code.options[1].text	= "8000";
															  document.product_form.qty_code.options[2].value	= "12000";			document.product_form.qty_code.options[2].text	= "12000";
															  document.product_form.qty_code.options[3].value	= "16000";			document.product_form.qty_code.options[3].text	= "16000";
															  document.product_form.qty_code.options[4].value	= "20000";			document.product_form.qty_code.options[4].text	= "20000";
															  document.product_form.qty_code.value = "4000"
 													    }
														else if (document.product_form.size_code.value == "16절")
														 {
															  document.product_form.qty_code.options[0].value	= "8000";			  document.product_form.qty_code.options[0].text	= "8000";
															  document.product_form.qty_code.options[1].value	= "16000";			document.product_form.qty_code.options[1].text	= "16000";
															  document.product_form.qty_code.options[2].value	= "24000";			document.product_form.qty_code.options[2].text	= "24000";
															  document.product_form.qty_code.options[3].value	= "32000";			document.product_form.qty_code.options[3].text	= "32000";
															  document.product_form.qty_code.options[4].value	= "40000";			document.product_form.qty_code.options[4].text	= "40000";
															  document.product_form.qty_code.value = "8000"
 													    }
													   } //
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>			<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>

													</select> 매

                       <tr> 
                           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>디자인여부 </td>
                           <td bgcolor="ffffff" style="padding-left:5px">
													<select name="design" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function design_change() {
														if (document.product_form.color_code.value == "단면")
														 {
															  document.product_form.design.options[0].value	= "재주문";			      document.product_form.design.options[0].text	= "재주문";
															  document.product_form.design.options[1].value	= "디자인의뢰";			  document.product_form.design.options[1].text	= "디자인의뢰";
															  document.product_form.design.value = "디자인의뢰"
                             }
														else if (document.product_form.color_code.value == "양면")
														 {
															  document.product_form.design.options[0].value	= "재주문";			      document.product_form.design.options[0].text	= "재주문";
															  document.product_form.design.options[1].value	= "디자인의뢰";			  document.product_form.design.options[1].text	= "디자인의뢰";
															  document.product_form.design.value = "디자인의뢰"
                             }
                            } // end
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>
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
	          <input type="file" name="upfile" size="25" maxlength='60' style="BORDER-BOTTOM: 1px solid; BORDER-LEFT: 1px solid; BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid;" ><br><br>
		        &nbsp;<b><font color="#CC6600">용량이 큰 파일</font></b>인 경우는
		                                       <br>&nbsp;<? include "email_attach.php";?>으로  보내주세요.
		    </td>
     </tr>
<!--------------------------------- 메모시작 ------------------------------------>
     <tr> 
        <td width=<?=$width?> height=139 bgcolor="FAFAFA" style="padding-left:10px"><li>메모</td>
        <td bgcolor="ffffff">&nbsp; 글자 제한은 100자입니다. ^^<BR>&nbsp;
            <textarea name="memo" rows="5" cols="38"  onChange="CheckStrLen('100',this);" onKeyUp="CheckStrLen('100',this);"></textarea>
        </td>
  </TABLE> <!--- t06 --->
<!--------------------------------- 첨부 메모 테이블끝 ------------------------------------>
     
      </TD>
     </TR>
   </TAble>
<p align=center><input type="submit" value="주문하기" onClick="return ShowProgress();" style="width:120px;height:30px;"></p>

</FORM>


<br><br>
<img src="img/moongori_150821.jpg">
<img src="img/moongori_131001.gif">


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
//  subtitle	= document.product_form.product_num.value;   // 건수
  size_code	= document.product_form.size_code.value;
  paper_code	= document.product_form.paper_code.value;
  color_code	= document.product_form.color_code.value;
  qty_code	= document.product_form.qty_code.value;
  design	= document.product_form.design.value;

  if(size_code == "A4"){ 
		if(color_code == "단면"){
      if(design == "재주문"){
		   if(qty_code == 4000){document.product_form.price.value = 186000}
		   else if(qty_code == 8000){document.product_form.price.value = 316000}
		   else if(qty_code == 12000){document.product_form.price.value = 446000}
		   else if(qty_code == 16000){document.product_form.price.value = 570000}
		   else if(qty_code == 20000){document.product_form.price.value = 680000}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 4000){document.product_form.price.value = 206000}
		   else if(qty_code == 8000){document.product_form.price.value = 336000}
		   else if(qty_code == 12000){document.product_form.price.value = 466000}
		   else if(qty_code == 16000){document.product_form.price.value = 590000}
		   else if(qty_code == 20000){document.product_form.price.value = 700000}
     }
		} //
		else if(color_code == "양면"){
      if(design == "재주문"){
		   if(qty_code == 4000){document.product_form.price.value = 220000}
		   else if(qty_code == 8000){document.product_form.price.value = 372000}
		   else if(qty_code == 12000){document.product_form.price.value = 516000}
		   else if(qty_code == 16000){document.product_form.price.value = 657000}
		   else if(qty_code == 20000){document.product_form.price.value = 783000}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 4000){document.product_form.price.value = 240000}
		   else if(qty_code == 8000){document.product_form.price.value = 392000}
		   else if(qty_code == 12000){document.product_form.price.value = 536000}
		   else if(qty_code == 16000){document.product_form.price.value = 677000}
		   else if(qty_code == 20000){document.product_form.price.value = 803000}
     }
		} //   
  } // A4


  if(size_code == "16절"){ 
		if(color_code == "단면"){
      if(design == "재주문"){
		   if(qty_code == 8000){document.product_form.price.value = 211000}
		   else if(qty_code == 16000){document.product_form.price.value = 360000}
		   else if(qty_code == 24000){document.product_form.price.value = 509000}
		   else if(qty_code == 32000){document.product_form.price.value = 653000}
		   else if(qty_code == 40000){document.product_form.price.value = 788000}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 8000){document.product_form.price.value = 231000}
		   else if(qty_code == 16000){document.product_form.price.value = 380000}
		   else if(qty_code == 24000){document.product_form.price.value = 529000}
		   else if(qty_code == 32000){document.product_form.price.value = 673000}
		   else if(qty_code == 40000){document.product_form.price.value = 808000}
     }
		} //
		else if(color_code == "양면"){
      if(design == "재주문"){
		   if(qty_code == 8000){document.product_form.price.value = 239000}
		   else if(qty_code == 16000){document.product_form.price.value = 424000}
		   else if(qty_code == 24000){document.product_form.price.value = 577000}
		   else if(qty_code == 32000){document.product_form.price.value = 729000}
		   else if(qty_code == 40000){document.product_form.price.value = 873000}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 8000){document.product_form.price.value = 269000}
		   else if(qty_code == 16000){document.product_form.price.value = 454000}
		   else if(qty_code == 24000){document.product_form.price.value = 607000}
		   else if(qty_code == 32000){document.product_form.price.value = 759000}
		   else if(qty_code == 40000){document.product_form.price.value = 903000}
     }
		} //   
  } // 16절

 } // end
//-->
</SCRIPT>

<? include_once "footer.php";?>
