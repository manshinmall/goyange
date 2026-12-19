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
	else if (product_form.qty_code.value == "null")
	{
	  alert ("수량을 선택하세요.") ;
	  product_form.qty_code.focus () ;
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







<!----- 간편주문스크립트 ------->
<script>
  function kim() {
	if (frm.hp.value == ""){ 
	  alert ("핸드폰번호를 입력하세요.") ;
	  frm.hp.focus () ;
	  return false;
  }
	if (frm.email.value == ""){ 
	  alert ("이메일을 입력하세요.") ;
	  frm.email.focus () ;
	  return false;
  }
	if (frm.memo.value == ""){ 
	  alert ("문의내용을 입력하세요.") ;
	  frm.memo.focus () ;
	  return false;
  }
 }  
</script>

<script>
// 광고문구 지우기
 var DeleteFlag = true //true를 줘서 textarea박스안 클릭시 빈값으로 만들어주고 다시  DeleteFlag를 false로 설정
 function textDelete() {
  var str=frm.memo
  if(DeleteFlag) {
   str.value = ""; DeleteFlag = false;
  }
 }
</script>



<script language="JavaScript1.2">
//Highlight form element- ⓒ Dynamic Drive (www.dynamicdrive.com)
//For full source code, 100's more DHTML scripts, and TOS,
//visit http://www.dynamicdrive.com

var highlightcolor="white"

var ns6=document.getElementById&&!document.all
var previous=''
var eventobj

//Regular expression to highlight only form elements
var intended=/INPUT|TEXTAREA|SELECT|OPTION/

//Function to check whether element clicked is form element
function checkel(which){
if (which.style&&intended.test(which.tagName)){
if (ns6&&eventobj.nodeType==3)
eventobj=eventobj.parentNode.parentNode
return true
}
else
return false
}

//Function to highlight form element
function highlight(e){
eventobj=ns6? e.target : event.srcElement
if (previous!=''){
if (checkel(previous))
previous.style.backgroundColor=''
previous=eventobj
if (checkel(eventobj))
eventobj.style.backgroundColor=highlightcolor
}
else{
if (checkel(eventobj))
eventobj.style.backgroundColor=highlightcolor
previous=eventobj
}
}
</script>
<!-----// 간편주문스크립트 ------->


           <Td align=center valign=top>

<!--- 내용시작 ------->

     <table border=0 width=655 valign=top cellpadding=0 cellspacing=0>
       <TR><TD background="img/up.gif" width=655 height=36></TR>
       <TR><TD background="img/mu_middle.gif" align=center>
          <img src="img/proa_main_coupon.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=design value='디자인의뢰'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=620 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <b>상품권</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>  
      
  <table border=0 width=<?=$tablewidth?> cellspacing="1" cellpadding="0" bgcolor="D3D3D3">
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
       <td bgcolor="ffffff" style="padding-left:5px"><input type=hidden name=kind_code value='상품권'><b>상품권</b> (크기: 148x65mm)</b>
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>종이재질</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="paper_code" onChange="javascript:yangdan_change();qty_change();CostChange();cm();">
          		  <option value="null" selected>:::::선택하세요:::::</option>
          			<option value="일반코팅">일반코팅지</option>
      	    		<option value="일반비코팅">일반비코팅지</option>
      	    		<option value="휘라레">휘라레지</option>
      	    		<option value="누보지">누보지</option>
      	    		<option value="스타화이트">스타드림(화이트)</option>
      	    		<option value="키칼라">키칼라</option>
      	    		<option value="컨셉">컨셉</option>
      	    		<option value="그레이스">그레이스</option>
      	    		<option value="빌리지">빌리지</option>
      	    		<option value="팝셋">팝셋화이트펄</option>
      	    		<option value="머쉬">머쉬멜로우</option>
      	    		<option value="유포">유포지</option>
      	    		<option value="다이니티">다이니티</option>
						  </select>
<a href="#" ONCLICK="window.open('paper.php','재질보기','width=680,height=600,toolbar=no,resizable=no,scrollbars=yes,left=300,top=50')"><b>?</b></a>
        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>단/양면</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="color_code" onChange="javascript:qty_change();CostChange();cm();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function yangdan_change(){													  
														   if(document.product_form.paper_code.value == "일반코팅"){
															  document.product_form.color_code.options[0].value = "단면";		document.product_form.color_code.options[0].text  = "단면";
															  document.product_form.color_code.options[1].value = "양면";		document.product_form.color_code.options[1].text  = "양면";
															  document.product_form.color_code.value = "단면"
														   }
														   else if(document.product_form.paper_code.value == "일반비코팅"){
															  document.product_form.color_code.options[0].value = "단면";		document.product_form.color_code.options[0].text  = "단면";
															  document.product_form.color_code.options[1].value = "양면";		document.product_form.color_code.options[1].text  = "양면";
															  document.product_form.color_code.value = "단면"
														   }
														   else if(document.product_form.paper_code.value == "휘라레"){
															  document.product_form.color_code.options[0].value = "단면";		document.product_form.color_code.options[0].text  = "단면";
															  document.product_form.color_code.options[1].value = "양면";		document.product_form.color_code.options[1].text  = "양면";
															  document.product_form.color_code.value = "단면"
														   }
														   else if(document.product_form.paper_code.value == "누보지" || document.product_form.paper_code.value == "스타화이트" || document.product_form.paper_code.value == "키칼라" || document.product_form.paper_code.value == "그레이스" ||
														           document.product_form.paper_code.value == "팝셋" || document.product_form.paper_code.value == "머쉬" || document.product_form.paper_code.value == "유포" || document.product_form.paper_code.value == "다이니티" ||
														           document.product_form.paper_code.value == "컨셉" || document.product_form.paper_code.value == "빌리지"){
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
													<select name="product_num" onChange="javascript:CostChange();cm();">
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
							 <select name="qty_code" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change()
													  {
														if (document.product_form.paper_code.value == "일반코팅" || document.product_form.paper_code.value == "일반비코팅")
														 {
															  document.product_form.qty_code.options[0].value	= "200";			  document.product_form.qty_code.options[0].text	= "200";
															  document.product_form.qty_code.options[1].value	= "500";			  document.product_form.qty_code.options[1].text	= "500";
															  document.product_form.qty_code.options[2].value	= "1000";			  document.product_form.qty_code.options[2].text	= "1000";
															  document.product_form.qty_code.value = "200"
 													    }
														else if (document.product_form.paper_code.value == "휘라레" || document.product_form.paper_code.value == "누보지")
														 {
															  document.product_form.qty_code.options[0].value	= "200";			  document.product_form.qty_code.options[0].text	= "200";
															  document.product_form.qty_code.options[1].value	= "400";			  document.product_form.qty_code.options[1].text	= "400";
															  document.product_form.qty_code.options[2].value	= "600";			  document.product_form.qty_code.options[2].text	= "600";
															  document.product_form.qty_code.value = "200"
 													    }
														   else if(document.product_form.paper_code.value == "누보지" || document.product_form.paper_code.value == "스타화이트" || document.product_form.paper_code.value == "키칼라" || document.product_form.paper_code.value == "그레이스" ||
														           document.product_form.paper_code.value == "팝셋" || document.product_form.paper_code.value == "머쉬" || document.product_form.paper_code.value == "유포" || document.product_form.paper_code.value == "다이니티" ||
														           document.product_form.paper_code.value == "컨셉" || document.product_form.paper_code.value == "빌리지")
														 {
															  document.product_form.qty_code.options[0].value	= "200";			  document.product_form.qty_code.options[0].text	= "200";
															  document.product_form.qty_code.options[1].value	= "400";			  document.product_form.qty_code.options[1].text	= "400";
															  document.product_form.qty_code.options[2].value	= "600";			  document.product_form.qty_code.options[2].text	= "600";
															  document.product_form.qty_code.value = "200"
 													    }
													   }
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
													</select> 매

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
  var tmp=parseInt(price); 
  document.product_form.price.value=String(tmp).comma();
 }
</script>
<!----// 가격에 콤마넣기 ------------------------->

        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>가격
           <td bgcolor="ffffff" style="padding-left:5px"> 
               <input type="text" name="price" value="0" size='8' readonly class='box1' style="border:0; font-weight:bold; color:green; cursor:pointer;">원
        <tr> 
           <td bgcolor="ffffff" style="padding-left:5px" colspan="2" height="60"> <br>
               ※ 기타 크기의 상품권을 원하시면 문의주세요.<br><br>
               ※ 상품권용 봉투도 제작가능합니다.<br><br>
               ※ 대량 주문시 위 견적과 별도로 추가할인<br>&nbsp;&nbsp;&nbsp;&nbsp;적용되니 문의주시기 바랍니다.<br><br>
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
		                                       <br>&nbsp;<b><font color="#CC6600">smoney@paran.com</font></b>으로  보내주세요.
		    </td>
     </tr>
<!--------------------------------- 메모시작 ------------------------------------>
     <tr> 
        <td width=<?=$width?> height=210 bgcolor="FAFAFA" style="padding-left:10px"><li>메모</td>
        <td bgcolor="ffffff">&nbsp; 글자 제한은 100자입니다. ^^<BR>&nbsp;
            <textarea name="memo" rows="13" cols="38"  onChange="CheckStrLen('100',this);" onKeyUp="CheckStrLen('100',this);"></textarea>
        </td>
  </TABLE> <!--- t06 --->
<!--------------------------------- 첨부 메모 테이블끝 ------------------------------------>
     
      </TD>
     </TR>
   </TAble>
<p align=center><input type="submit" value="주문하기" onClick="return ShowProgress();" style="width:120px;height:30px;"></p>

</FORM></div>


<br><br>
<img src="img/proa_estimate_ask_img.gif">


<!----- 간편주문스크립트
<table width="650" style="border:5px solid #009900" cellspacing="1" cellpadding="1" onMouseOver="this.style.backgroundColor=''" onMouseOut="this.style.backgroundColor='#EEF6DD'">
  <tr><td height="5"></td></tr>
  <tr><td align="center"><INPUT TYPE="button" VALUE="간편 견적 문의" style="font-weight:bold; color:white; font-size:14px; width:190px;height:35px;border:4px solid #66CC33;background-color:#336600;"></td></tr>
  <tr><td height="5"></td></tr>
  <tr><td>

<div class="m-panel-box"><h3>간편 견적 문의</h3><FORM class="m-est" name=frm action='estimate_post.php?cata=namecard_chinese' method='post' onsubmit="return kim();" onKeyUp="highlight(event)" onClick="highlight(event)">
 <input type="hidden" name="name" value="상품권">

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
      <td colspan="3"><textarea class="input_login" name=memo cols=63 rows=3 style="border:1px solid #c8c8c8;" onfocus="textDelete();">주문하실 상품권 재질 / 단면,양면 / 수량 등을 적어주시면 이메일(또는 핸드폰문자)로 빠른 답변드리겠습니다.</textarea>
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
// 간편주문스크립트 ------->


<?// include "sample.php"; ?>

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

  if(paper_code == "일반코팅" || paper_code == "일반비코팅"){ 
		if(color_code == "단면"){
		   if(qty_code == 200){document.product_form.price.value = 20000*subtitle}
		   else if(qty_code == 500){document.product_form.price.value = 28000*subtitle}
		   else if(qty_code == 1000){document.product_form.price.value = 38000*subtitle}
		} 
		else if(color_code == "양면"){
		   if(qty_code == 200){document.product_form.price.value = 28000*subtitle}
		   else if(qty_code == 500){document.product_form.price.value = 38000*subtitle}
		   else if(qty_code == 1000){document.product_form.price.value = 50000*subtitle}
		} 
  } 
  else if(paper_code == "휘라레" || paper_code == "누보지"){ 
		if(color_code == "단면"){
		   if(qty_code == 200){document.product_form.price.value = 27000*subtitle}
		   else if(qty_code == 400){document.product_form.price.value = 40000*subtitle}
		   else if(qty_code == 600){document.product_form.price.value = 55000*subtitle}
		} 
		else if(color_code == "양면"){
		   if(qty_code == 200){document.product_form.price.value = 37000*subtitle}
		   else if(qty_code == 400){document.product_form.price.value = 53000*subtitle}
		   else if(qty_code == 600){document.product_form.price.value = 72000*subtitle}
		} 
  } 
  else if(paper_code == "스타화이트" || paper_code == "키칼라" || paper_code == "컨셉" || paper_code == "팝셋"){ 
		if(color_code == "단면"){
		   if(qty_code == 200){document.product_form.price.value = 35000*subtitle}
		   else if(qty_code == 400){document.product_form.price.value = 53000*subtitle}
		   else if(qty_code == 600){document.product_form.price.value = 73000*subtitle}
		} 
		else if(color_code == "양면"){
		   if(qty_code == 200){document.product_form.price.value = 40000*subtitle}
		   else if(qty_code == 400){document.product_form.price.value = 60000*subtitle}
		   else if(qty_code == 600){document.product_form.price.value = 83000*subtitle}
		} 
  } //
  else if(paper_code == "그레이스" || paper_code == "빌리지" || paper_code == "머쉬"){ 
		if(color_code == "단면"){
		   if(qty_code == 200){document.product_form.price.value = 27000*subtitle}
		   else if(qty_code == 400){document.product_form.price.value = 42000*subtitle}
		   else if(qty_code == 600){document.product_form.price.value = 55000*subtitle}
		} 
		else if(color_code == "양면"){
		   if(qty_code == 200){document.product_form.price.value = 35000*subtitle}
		   else if(qty_code == 400){document.product_form.price.value = 52000*subtitle}
		   else if(qty_code == 600){document.product_form.price.value = 68000*subtitle}
		} 
  } //
  else if(paper_code == "유포" || paper_code == "다이니티"){ 
		if(color_code == "단면"){
		   if(qty_code == 200){document.product_form.price.value = 33000*subtitle}
		   else if(qty_code == 400){document.product_form.price.value = 53000*subtitle}
		   else if(qty_code == 600){document.product_form.price.value = 77000*subtitle}
		} 
		else if(color_code == "양면"){
		   if(qty_code == 200){document.product_form.price.value = 38000*subtitle}
		   else if(qty_code == 400){document.product_form.price.value = 60000*subtitle}
		   else if(qty_code == 600){document.product_form.price.value = 80000*subtitle}
		} 
  } //
 } // end
//-->
</SCRIPT>




<? include_once "footer.php";?>
