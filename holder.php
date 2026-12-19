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
	if (product_form.kind_code.value == "null"){ 
	  alert ("재질을 선택하세요.") ;
	  product_form.kind_code.focus () ;
	  return false;
	}
	else if (product_form.color_code.value == "0"){
	  alert ("색상을 선택하세요.") ;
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

<?// include "sticker_cata.php"; ?>


     <table border=0 width=655 valign=top cellpadding=0 cellspacing=0>
       <TR><TD background="img/up.gif" width=655 height=36></TR>
       <TR><TD background="img/mu_middle.gif" align=center>
          <img src="img/proa_main_holder.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=paper_code value='PP'>
            <input type=hidden name=product_num value='1'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=620 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <b>PP홀더파일(L자형)</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>  
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
       <td bgcolor="ffffff" style="padding-left:5px">&nbsp;<b>L자 홀더화일(A4)</b>
             <input type=hidden name=kind_code value="L자홀더화일(A4)">

      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>색상</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="color_code" onChange="javascript:yangdan_change();qty_change();CostChange();cm();">
                 <option value="00">::::선택하세요::::</option>
                 <option value="투명">투명</option>
                 <option value="파란색">파란색</option>
                 <option value="녹색">녹색</option>
                 <option value="분홍색">분홍색</option>
                 <option value="노란색">노란색</option>
						  </select>

        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>인쇄유무</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="yangdan_code" onChange="javascript:qty_change();CostChange();cm();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function yangdan_change(){													  
														   if(document.product_form.color_code.value == "투명" || document.product_form.color_code.value == "파란색" || document.product_form.color_code.value == "녹색" || document.product_form.color_code.value == "분홍색" || document.product_form.color_code.value == "노란색")
														   {
															  document.product_form.yangdan_code.options[0].value = "인쇄없음";		  document.product_form.yangdan_code.options[0].text  = "인쇄없음";
															  document.product_form.yangdan_code.options[1].value = "1도인쇄";		  document.product_form.yangdan_code.options[1].text  = "1도인쇄";
															  document.product_form.yangdan_code.options[2].value = "금박인쇄";		  document.product_form.yangdan_code.options[2].text  = "금박인쇄";
															  document.product_form.yangdan_code.options[3].value = "UV칼라인쇄";		document.product_form.yangdan_code.options[3].text  = "UV칼라인쇄";
															  document.product_form.yangdan_code.value = "인쇄없음"
														   }
													   }
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>	  <option value="0">-------------</option>
											  	  <option value="0">-------------</option>
													  </select>

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>주문수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="qty_code" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change()
													  {
												   if(document.product_form.yangdan_code.value == "인쇄없음")
														 {
															  document.product_form.qty_code.options[0].value	= "50";			    document.product_form.qty_code.options[0].text	= "50";
															  document.product_form.qty_code.options[1].value	= "100";			  document.product_form.qty_code.options[1].text	= "100";
															  document.product_form.qty_code.options[2].value	= "200";			  document.product_form.qty_code.options[2].text	= "200";
															  document.product_form.qty_code.options[3].value	= "300";			  document.product_form.qty_code.options[3].text	= "300";
															  document.product_form.qty_code.options[4].value	= "300";			  document.product_form.qty_code.options[4].text	= "300";
															  document.product_form.qty_code.options[5].value	= "400";			  document.product_form.qty_code.options[5].text	= "400";
															  document.product_form.qty_code.options[6].value	= "500";			  document.product_form.qty_code.options[6].text	= "500";
															  document.product_form.qty_code.options[7].value	= "1000";			  document.product_form.qty_code.options[7].text	= "1000";
															  document.product_form.qty_code.options[8].value	= "0";			    document.product_form.qty_code.options[8].text	= "------";
															  document.product_form.qty_code.options[9].value	= "0";			    document.product_form.qty_code.options[9].text	= "------";
															  document.product_form.qty_code.options[10].value	= "0";			  document.product_form.qty_code.options[10].text	= "------";
															  document.product_form.qty_code.options[11].value	= "0";			  document.product_form.qty_code.options[11].text	= "------";
															  document.product_form.qty_code.options[12].value	= "0";			  document.product_form.qty_code.options[12].text	= "------";
															  document.product_form.qty_code.options[13].value	= "0";			  document.product_form.qty_code.options[13].text	= "------";
															  document.product_form.qty_code.options[14].value	= "0";			  document.product_form.qty_code.options[14].text	= "------";
															  document.product_form.qty_code.options[15].value	= "0";			  document.product_form.qty_code.options[15].text	= "------";
															  document.product_form.qty_code.value = "50"
 													    } 
												   else if(document.product_form.yangdan_code.value == "1도인쇄" || document.product_form.yangdan_code.value == "금박인쇄")
														 {
															  document.product_form.qty_code.options[0].value	= "50";			    document.product_form.qty_code.options[0].text	= "50";
															  document.product_form.qty_code.options[1].value	= "100";			  document.product_form.qty_code.options[1].text	= "100";
															  document.product_form.qty_code.options[2].value	= "200";			  document.product_form.qty_code.options[2].text	= "200";
															  document.product_form.qty_code.options[3].value	= "300";			  document.product_form.qty_code.options[3].text	= "300";
															  document.product_form.qty_code.options[4].value	= "400";			  document.product_form.qty_code.options[4].text	= "400";
															  document.product_form.qty_code.options[5].value	= "500";			  document.product_form.qty_code.options[5].text	= "500";
															  document.product_form.qty_code.options[6].value	= "600";			  document.product_form.qty_code.options[6].text	= "600";
															  document.product_form.qty_code.options[7].value	= "700";			  document.product_form.qty_code.options[7].text	= "700";
															  document.product_form.qty_code.options[8].value	= "800";			  document.product_form.qty_code.options[8].text	= "800";
															  document.product_form.qty_code.options[9].value	= "900";			  document.product_form.qty_code.options[9].text	= "900";
															  document.product_form.qty_code.options[10].value	= "1000";		  document.product_form.qty_code.options[10].text	= "1000";
															  document.product_form.qty_code.options[11].value	= "2000";		  document.product_form.qty_code.options[11].text	= "2000";
															  document.product_form.qty_code.options[12].value	= "3000";		  document.product_form.qty_code.options[12].text	= "3000";
															  document.product_form.qty_code.options[13].value	= "5000";		  document.product_form.qty_code.options[13].text	= "5000";
															  document.product_form.qty_code.options[14].value	= "10000";	  document.product_form.qty_code.options[14].text	= "10000";
															  document.product_form.qty_code.options[15].value	= "30000";	  document.product_form.qty_code.options[15].text	= "30000";
															  document.product_form.qty_code.value = "50"
 													    }
												   else if(document.product_form.yangdan_code.value == "UV칼라인쇄")
														 {
															  document.product_form.qty_code.options[0].value	= "1000";			  document.product_form.qty_code.options[0].text	= "1000";
															  document.product_form.qty_code.options[1].value	= "2000";			  document.product_form.qty_code.options[1].text	= "2000";
															  document.product_form.qty_code.options[2].value	= "3000";			  document.product_form.qty_code.options[2].text	= "3000";
															  document.product_form.qty_code.options[3].value	= "5000";			  document.product_form.qty_code.options[3].text	= "5000";
															  document.product_form.qty_code.options[4].value	= "10000";			document.product_form.qty_code.options[4].text	= "10000";
															  document.product_form.qty_code.options[5].value	= "30000";			document.product_form.qty_code.options[5].text	= "30000";
															  document.product_form.qty_code.options[6].value	= "50000";			document.product_form.qty_code.options[6].text	= "50000";
															  document.product_form.qty_code.options[7].value	= "0";			    document.product_form.qty_code.options[7].text	= "------";
															  document.product_form.qty_code.options[8].value	= "0";			    document.product_form.qty_code.options[8].text	= "------";
															  document.product_form.qty_code.options[9].value	= "0";			    document.product_form.qty_code.options[9].text	= "------";
															  document.product_form.qty_code.options[10].value	= "0";			  document.product_form.qty_code.options[10].text	= "------";
															  document.product_form.qty_code.options[11].value	= "0";			  document.product_form.qty_code.options[11].text	= "------";
															  document.product_form.qty_code.options[12].value	= "0";			  document.product_form.qty_code.options[12].text	= "------";
															  document.product_form.qty_code.options[13].value	= "0";			  document.product_form.qty_code.options[13].text	= "------";
															  document.product_form.qty_code.options[14].value	= "0";			  document.product_form.qty_code.options[14].text	= "------";
															  document.product_form.qty_code.options[15].value	= "0";			  document.product_form.qty_code.options[15].text	= "------";
															  document.product_form.qty_code.value = "1000"
 													    }
													   } //
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>       <option value="0">----</option>       <option value="0">----</option>
														<option value="0">----</option>       <option value="0">----</option>       <option value="0">----</option>
														<option value="0">----</option>       <option value="0">----</option>       <option value="0">----</option>
														<option value="0">----</option>
													</select> 개

                       <tr> 
                           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>디자인비</td>
                           <td bgcolor="ffffff" style="padding-left:5px"> <input type=hidden name=design value='무료'><b>무료</b>
                       <tr> 
                           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>배송비</td>
                           <td bgcolor="ffffff" style="padding-left:5px"><b>5만원이상 주문시 택배무료</b>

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
               <input type="text" name="price" value="0" size='9' readonly class='box1' style="border:0; font-weight:bold; color:green; cursor:pointer;">원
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

</FORM></div>





<!--가격표--->


     <TAble border=0 width=655 valign=top cellpadding=0 cellspacing=0>
      <TR><TD>
      
<table cellspacing="1" cellpadding="0" width="95%">
                      <tr>
                        <td height=20><b>※ L자형 홀더화일(A4)</b></td>
                      </tr>
                      <tr>
                        <td height=20>- 재질 : PP재질</td>
                      </tr>
                      <tr>
                        <td height=20>- 색상 : 투명 / 파란색 / 녹색 / 분홍색 / 노란색</td>
                      </tr>
                      <tr>
                        <td height=20>- 기본인쇄크기 : 12 x 5cm (초과 시 별도비용 발생합니다.) </td>
                      </tr>
                      <tr>
                        <td height=20>- 저렴한 가격 / 최고의 품질</td>
                      </tr>
                      <tr>
                        <td height=20>- <strong>디자인 편집비 무료!</strong></td>
                      </tr>
                      <tr>
<? if($_SESSION['chu1000'] == "printmong"){ ?>
                        <td height=20><font color=red>- 기타 사양은 문의주시면 바로 견적내어 드립니다. (<b>Tel. 010-4147-5796 | printmong@daum.net</b>)</font></td>
<?}else{?>
                        <td height=20><font color=red>- 기타 사양은 문의주시면 바로 견적내어 드립니다. (<b>Tel. 070-7676-4482 | 01075881808@daum.net</b>)</font></td>
<?}?>
                      </tr>                         
                    </table><br></td>
                  </tr>
                  <tr>
                    <td align="center"><table width="95%" height=450 cellpadding="0" cellspacing="1">
                      <tr height=40>
                        <td align="center" bgcolor="#D2D2D2" colspan=6><strong>L자형 홀더화일 (A4)</strong></td>
                      </tr>
                      <tr height=30>
                        <td align="center" bgcolor="#E6E6E6" colspan=2><strong>인쇄없음</strong></td>
                        <td align="center" bgcolor="#E6E6E6" colspan=2><strong>1도인쇄/금박인쇄</strong></td>
                        <td align="center" bgcolor="#E6E6E6" colspan=2><strong>UV칼라인쇄</strong></td>
                      </tr>
                      <tr height=30>
                        <td align="center" bgcolor="#E4E7FC" class="tdbr2">수량(개)</td>
                        <td align="center" bgcolor="#E4E7FC" class="tdbr2">가격(원)</td>
                        <td align="center" bgcolor="#E4E7FC" class="tdbr2">수량(개)</td>
                        <td align="center" bgcolor="#E4E7FC" class="tdbr2">가격(원)</td>
                        <td align="center" bgcolor="#E4E7FC" class="tdbr2">수량(개)</td>
                        <td align="center" bgcolor="#E4E7FC" class="tdbr2">가격(원)</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2">50</td>
                        <td align="center" class="tdbr2">7,500</td>
                        <td align="center" class="tdbr2">50</td>
                        <td align="center" class="tdbr2">70,000</td>
                        <td align="center" class="tdbr2">1,000</td>
                        <td align="center" class="tdbr2">420,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2">100</td>
                        <td align="center" class="tdbr2">15,000</td>
                        <td align="center" class="tdbr2">100</td>
                        <td align="center" class="tdbr2">90,000</td>
                        <td align="center" class="tdbr2">2,000</td>
                        <td align="center" class="tdbr2">650,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2">200</td>
                        <td align="center" class="tdbr2">30,000</td>
                        <td align="center" class="tdbr2">200</td>
                        <td align="center" class="tdbr2">120,000</td>
                        <td align="center" class="tdbr2">3,000</td>
                        <td align="center" class="tdbr2">825,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2">300</td>
                        <td align="center" class="tdbr2">45,000</td>
                        <td align="center" class="tdbr2">300</td>
                        <td align="center" class="tdbr2">150,000</td>
                        <td align="center" class="tdbr2">5,000</td>
                        <td align="center" class="tdbr2">1,075,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2">400</td>
                        <td align="center" class="tdbr2">60,000</td>
                        <td align="center" class="tdbr2">400</td>
                        <td align="center" class="tdbr2">160,000</td>
                        <td align="center" class="tdbr2">10,000</td>
                        <td align="center" class="tdbr2">1,800,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2">500</td>
                        <td align="center" class="tdbr2">75,000</td>
                        <td align="center" class="tdbr2">500</td>
                        <td align="center" class="tdbr2">170,000</td>
                        <td align="center" class="tdbr2">30,000</td>
                        <td align="center" class="tdbr2">4,440,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2">1,000</td>
                        <td align="center" class="tdbr2">150,000</td>
                        <td align="center" class="tdbr2">600</td>
                        <td align="center" class="tdbr2">180,000</td>
                        <td align="center" class="tdbr2">50,000</td>
                        <td align="center" class="tdbr2">7,100,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2">700</td>
                        <td align="center" class="tdbr2">196,000</td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2">800</td>
                        <td align="center" class="tdbr2">208,000</td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2">900</td>
                        <td align="center" class="tdbr2">225,000</td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2">1,000</td>
                        <td align="center" class="tdbr2">230,000</td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2">2,000</td>
                        <td align="center" class="tdbr2">420,000</td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2">3,000</td>
                        <td align="center" class="tdbr2">600,000</td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2">5,000</td>
                        <td align="center" class="tdbr2">850,000</td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2">10,000</td>
                        <td align="center" class="tdbr2">1,500,000</td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2">30,000</td>
                        <td align="center" class="tdbr2">4,200,000</td>
                        <td align="center" class="tdbr2"></td>
                        <td align="center" class="tdbr2"></td>
                      </tr>
                    </table></td>
                  </tr>
                  <tr><td height=10></td></tr>
                  <tr>
                    <td align="center"><table cellspacing="1" cellpadding="0" width="95%">
                      <tr>
                        <td align="right" ><font color=red>※ 세금계산서발행시 부가세별도 / 5만원이상 주문시 배송비 무료</font></td>
                      </tr>
                    </table></td>
                  </tr>
                </TAble>
<!--//가격표--->

<br><br>
<? include "select_estimate_ask_img.php";?>

<!-------- 간편문의 내용
<br><br>
<table width="650" style="border:5px solid #009900" cellspacing="1" cellpadding="1" onMouseOver="this.style.backgroundColor=''" onMouseOut="this.style.backgroundColor='#EEF6DD'">
  <tr><td height="5"></td></tr>
  <tr><td align="center"><INPUT TYPE="button" VALUE="간편 견적 문의" style="font-weight:bold; color:white; font-size:14px; width:190px;height:35px;border:4px solid #66CC33;background-color:#336600;"></td></tr>
  <tr><td height="5"></td></tr>
  <tr><td>

<div class="m-panel-box"><h3>간편 견적 문의</h3><FORM class="m-est" name=frm action='estimate_post.php?cata=note' method='post' onsubmit="return kim();" onKeyUp="highlight(event)" onClick="highlight(event)">
 <input type="hidden" name="name" value="홀더">

<TABLE border=0 cellpadding=0 cellspacing=0 align="center" width="500" style="margin:0 0 0 0" >
 <TR><TD>
  <table border=0 cellpadding=0 cellspacing=0 align="center" width="500" style="margin:0 0 0 0" >
   <tr height=28>
      <td width=80 class='bluebold'><li>핸드폰
      <td><input class="input_login" type=text name=hp size=15 style="height:20px; border:1px solid #c8c8c8;">
      <td width=80 class='bluebold'><li>이메일
      <td><input class="input_login" type=text name=email size=31 style="height:20px; border:1px solid #c8c8c8;">
   <tr height=28>
      <td width=80 class='bluebold'><li>문의내용
      <td colspan="3"><textarea class="input_login" name=memo cols=63 rows=5 style="border:1px solid #c8c8c8;" onfocus="textDelete();">문의내용을 적어주시면 이메일(또는 핸드폰문자)로 빠른 답변드리겠습니다.</textarea>
   </table>
 </TD>
 <TD>
  <center><input type="submit" value='견적문의하기' onclick="return validate();" style="width:110px;height:80px;border:4px solid #5AB227;background-color:#ffffff;"></center>
 </TD>
 </TR>
  </TABLE>
</FORM>

</td></tr>
</table>
// 간편문의 내용 ---------->


<div id="Layer29" style="position:absolute;top:620px;left:680px;width:330px;height:300px;z-index:1;overflow:auto">
  <img src="img/holder_01.gif">
</div>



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
  color_code	= document.product_form.color_code.value;
  yangdan_code	= document.product_form.yangdan_code.value;
  qty_code	= document.product_form.qty_code.value;

  if(color_code == "투명" || color_code == "파란색" || color_code == "녹색" || color_code == "분홍색" || color_code == "노란색"){ 
     if(yangdan_code == "인쇄없음") {
		   if(qty_code == 50){document.product_form.price.value = 7500}
		   if(qty_code == 100){document.product_form.price.value = 15000}
		   if(qty_code == 200){document.product_form.price.value = 30000}
		   if(qty_code == 300){document.product_form.price.value = 45000}
		   if(qty_code == 400){document.product_form.price.value = 60000}
		   if(qty_code == 500){document.product_form.price.value = 75000}
		   if(qty_code == 600){document.product_form.price.value = 90000}
		   if(qty_code == 700){document.product_form.price.value = 105000}
		   if(qty_code == 800){document.product_form.price.value = 120000}
		   if(qty_code == 900){document.product_form.price.value = 135000}
		   if(qty_code == 1000){document.product_form.price.value = 150000}
      }
     else if(yangdan_code == "1도인쇄" || yangdan_code == "금박인쇄") {
		   if(qty_code == 50){document.product_form.price.value = 70000}
		   if(qty_code == 100){document.product_form.price.value = 90000}
		   if(qty_code == 200){document.product_form.price.value = 120000}
		   if(qty_code == 300){document.product_form.price.value = 150000}
		   if(qty_code == 400){document.product_form.price.value = 160000}
		   if(qty_code == 500){document.product_form.price.value = 170000}
		   if(qty_code == 600){document.product_form.price.value = 180000}
		   if(qty_code == 700){document.product_form.price.value = 196000}
		   if(qty_code == 800){document.product_form.price.value = 208000}
		   if(qty_code == 900){document.product_form.price.value = 225000}
		   if(qty_code == 1000){document.product_form.price.value = 230000}
		   if(qty_code == 2000){document.product_form.price.value = 420000}
		   if(qty_code == 3000){document.product_form.price.value = 600000}
		   if(qty_code == 5000){document.product_form.price.value = 850000}
		   if(qty_code == 10000){document.product_form.price.value = 1500000}
		   if(qty_code == 30000){document.product_form.price.value = 4200000}
      } 
     else if(yangdan_code == "UV칼라인쇄") {
		   if(qty_code == 1000){document.product_form.price.value = 420000}
		   if(qty_code == 2000){document.product_form.price.value = 650000}
		   if(qty_code == 3000){document.product_form.price.value = 825000}
		   if(qty_code == 5000){document.product_form.price.value = 1075000}
		   if(qty_code == 10000){document.product_form.price.value = 1800000}
		   if(qty_code == 30000){document.product_form.price.value = 4440000}
		   if(qty_code == 50000){document.product_form.price.value = 7100000}
      } 
   } // color_code
  } // function

//-->
</SCRIPT>

<? include_once "footer.php";?>
