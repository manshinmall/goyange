<?php include_once "header.php"; ?>
<?php
  $leftwidth=50; // 좌측여백
  $tablewidth=300; // 테이블 전체넓이
  $width=90; // 테이블 좌측 넓이
?>

<SCRIPT language="javascript">
<!--
function ShowProgress()
{
	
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

       <table border=0 width=824 height=500 valign=top cellpadding=0 cellspacing=0>
         <tr><td background='img/banner_bongtoo_mojo.gif' width=824 height=200></td></tr>
         <tr>
           <Td align=center valign=top>

<!--- 내용시작 ------->

<br>
<?php include __DIR__ . "/kakao_notice.php"; ?>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data">
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TABle border=2 width=760 height=280 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'><TR><TD align=center valign=middle>

  <TAble border=0 width=600 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>
      
  <table border=1 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
       <td bgcolor="ffffff" style="padding-left:5px">
							<select name="kind_code" onChange="javascript:paper_change();color_change();qty_change();CostChange();">
          		  <option value="null" selected>:::::선택하세요:::::</option>
          			<option value="소봉투(일반형)">소봉투(일반형)</option>
      	    		<option value="소봉투(쟈켓형)">소봉투(쟈켓형)</option>
						  </select>       
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>재질</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="paper_code" onChange="javascript:color_change();qty_change();CostChange();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function paper_change(){													  
														   if(document.product_form.kind_code.value == "소봉투(일반형)" || document.product_form.kind_code.value == "소봉투(쟈켓형)"){
															  document.product_form.paper_code.options[0].value = "100모조";		document.product_form.paper_code.options[0].text  = "100모조";
															  document.product_form.paper_code.options[1].value = "120모조";		document.product_form.paper_code.options[1].text  = "120모조";
															  document.product_form.paper_code.value = "100모조"
														   }
													   }
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  </select>
        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>색상</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="color_code" onChange="javascript:qty_change();CostChange();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function color_change(){													  
														   if(document.product_form.kind_code.value == "소봉투(일반형)"){
															  document.product_form.color_code.options[0].value = "흑백";		document.product_form.color_code.options[0].text  = "흑백인쇄(1도)";
															  document.product_form.color_code.options[1].value = "칼라";		document.product_form.color_code.options[1].text  = "칼라인쇄(4도)";
															  document.product_form.color_code.value = "흑백"
														   }
														   else if(document.product_form.kind_code.value == "소봉투(쟈켓형)"){
															  document.product_form.color_code.options[0].value = "칼라";		document.product_form.color_code.options[0].text  = "칼라인쇄(4도)";
															  document.product_form.color_code.value = "칼라"
														   }
													   }
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  </select>

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>주문수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="qty_code" onChange="javascript:CostChange();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change()
													  {
														if (document.product_form.paper_code.value == "100모조" || document.product_form.paper_code.value == "120모조")
														 {
															  document.product_form.qty_code.options[0].value	= "1000";			  document.product_form.qty_code.options[0].text	= "1000";
															  document.product_form.qty_code.options[1].value	= "2000";			  document.product_form.qty_code.options[1].text	= "2000";
															  document.product_form.qty_code.options[2].value	= "3000";			  document.product_form.qty_code.options[2].text	= "3000";
															  document.product_form.qty_code.value = "1000"
 													    }
													   } //
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
													</select> 매

        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>가격
           <td bgcolor="ffffff" style="padding-left:5px"> 
               <input type="text" name="price" value="0" size='9' readonly  class='box1'>원
  </table>

      </TD>
      <TD width=50>&nbsp;&nbsp;</TD>
      <TD valign=top>

<!--------------------------------- 첨부 메모 테이블 시작 ------------------------------------>
  <TABLE width="400" border="0" cellspacing="1" cellpadding="0" bgcolor="D3D3D3"> <!--- t06 --->
     <tr> 
        <td width=<?=$width?> height="70" bgcolor="FAFAFA" style="padding-left:10px"><li>파일첨부</td>
        <td bgcolor="ffffff">&nbsp;
	          <input type="file" name="upfile" size="29" maxlength='60' style="BORDER-BOTTOM: 1px solid; BORDER-LEFT: 1px solid; BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid;" ><br><br>
		        &nbsp;<b><font color="#CC6600">용량이 큰 파일</font></b>인 경우는
		                                       <br>&nbsp;<?php include "email_attach.php";?>으로  보내주세요.
		    </td>
     </tr>
<!--------------------------------- 메모시작 ------------------------------------>
     <tr> 
        <td width=<?=$width?> height=139 bgcolor="FAFAFA" style="padding-left:10px"><li>메모</td>
        <td bgcolor="ffffff">&nbsp; 글자 제한은 100자입니다. ^^<BR>&nbsp;
            <textarea name="memo" rows="5" cols="43"  onChange="CheckStrLen('100',this);" onKeyUp="CheckStrLen('100',this);"></textarea>
        </td>
  </TABLE> <!--- t06 --->
<!--------------------------------- 첨부 메모 테이블끝 ------------------------------------>
     
      </TD>
     </TR>
   </TAble>
<p align=center><input type="submit" value="주문하기" onClick="return ShowProgress();" style="width:120px;height:30px;"></p>
  </TD></TR></TABle>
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
  kind_code	= document.product_form.kind_code.value;
  paper_code	= document.product_form.paper_code.value;
  color_code	= document.product_form.color_code.value;
  qty_code	= document.product_form.qty_code.value;

 if(kind_code == "소봉투(일반형)"){ 
  if(paper_code == "100모조"){ 
		if(color_code == "흑백"){
		   if(qty_code == 1000){document.product_form.price.value = 35000}
		   else if(qty_code == 2000){document.product_form.price.value = 67000}
		   else if(qty_code == 3000){document.product_form.price.value = 93000}
	    } 
		else if(color_code == "칼라"){
		   if(qty_code == 1000){document.product_form.price.value = 43000}
		   else if(qty_code == 2000){document.product_form.price.value = 81000}
		   else if(qty_code == 3000){document.product_form.price.value = 114000}
	    }
		} // 100모조

  if(paper_code == "120모조"){ 
		if(color_code == "흑백"){
		   if(qty_code == 1000){document.product_form.price.value = 39000}
		   else if(qty_code == 2000){document.product_form.price.value = 74000}
		   else if(qty_code == 3000){document.product_form.price.value = 99000}
	    } 
		else if(color_code == "칼라"){
		   if(qty_code == 1000){document.product_form.price.value = 45000}
		   else if(qty_code == 2000){document.product_form.price.value = 85000}
		   else if(qty_code == 3000){document.product_form.price.value = 120000}
	    }
		} // 120모조
  } // 일반형


 else if(kind_code == "소봉투(쟈켓형)"){ 
  if(paper_code == "100모조"){ 
		if(color_code == "칼라"){
		   if(qty_code == 1000){document.product_form.price.value = 45000}
		   else if(qty_code == 2000){document.product_form.price.value = 85000}
		   else if(qty_code == 3000){document.product_form.price.value = 120000}
	    } 
		} // 100모조

  if(paper_code == "120모조"){ 
		if(color_code == "칼라"){
		   if(qty_code == 1000){document.product_form.price.value = 48000}
		   else if(qty_code == 2000){document.product_form.price.value = 91000}
		   else if(qty_code == 3000){document.product_form.price.value = 129000}
	    } 
		} // 120모조
  } // 쟈켓형

  } // function

//-->
</SCRIPT>

<?php include_once "footer.php";?>
