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
	  alert ("제품분류를 선택하세요.") ;
	  product_form.kind_code.focus () ;
	  return false;
	}
	else if (product_form.paper_code.value == "null"){ 
	  alert ("재질을 선택하세요.") ;
	  product_form.paper_code.focus () ;
	  return false;
	}
	else if (product_form.color_code.value == "null"){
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
          <img src="img/bongtoo_small.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=product_num value='1'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>
            <input type=hidden name=design value='무료'>
  <TAble border=0 width=620 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <b>소봉투</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>
      
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
       <td bgcolor="ffffff" style="padding-left:5px">
							<select name="kind_code" onChange="javascript:paper_change();color_change();qty_change();CostChange();chImg();cm();">
          		  <option value="null" selected>:::::선택하세요:::::</option>
          			<option value="소봉투(일반형)">소봉투(일반형)</option>
      	    		<option value="소봉투(쟈켓형)">소봉투(쟈켓형)</option>
<script>
 function chImg(){
  if(document.product_form.kind_code.value == "null") {document.images.img.src = "img/bongtoo_small.gif" ; }
  else if(document.product_form.paper_code.value == "100모조") {document.images.img.src = "img/bongtoo_small_mojo.gif" ; }
  else if(document.product_form.paper_code.value == "120모조") {document.images.img.src = "img/bongtoo_small_mojo.gif" ; }
  else if(document.product_form.paper_code.value == "줄레쟈크") {document.images.img.src = "img/bongtoo_small_lezaq.gif" ; }
  else if(document.product_form.paper_code.value == "체크레쟈크") {document.images.img.src = "img/bongtoo_small_check.gif" ; }
  }
</script>
						  </select>       
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>재질</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="paper_code" onChange="javascript:color_change();qty_change();CostChange();chImg();cm();"">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function paper_change(){													  
														   if(document.product_form.kind_code.value == "소봉투(일반형)" || document.product_form.kind_code.value == "소봉투(쟈켓형)"){
															  document.product_form.paper_code.options[0].value = "100모조";		document.product_form.paper_code.options[0].text  = "100모조";
															  document.product_form.paper_code.options[1].value = "120모조";		document.product_form.paper_code.options[1].text  = "120모조";
															  document.product_form.paper_code.options[2].value = "줄레쟈크";		document.product_form.paper_code.options[2].text  = "줄레쟈크";
															  document.product_form.paper_code.options[3].value = "체크레쟈크";		document.product_form.paper_code.options[3].text  = "체크레쟈크";
															  document.product_form.paper_code.value = "100모조"
														   }
													   }
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  </select>
        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>색상</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="color_code" onChange="javascript:qty_change();CostChange();cm();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function color_change(){
                             if(document.product_form.kind_code.value == "소봉투(일반형)"){
														   if(document.product_form.paper_code.value == "100모조" || document.product_form.paper_code.value == "120모조"){
															  document.product_form.color_code.options[0].value = "흑백";		document.product_form.color_code.options[0].text  = "흑백인쇄(1도)";
															  document.product_form.color_code.options[1].value = "칼라";		document.product_form.color_code.options[1].text  = "칼라인쇄(4도)";
															  document.product_form.color_code.value = "흑백"
														   }
														   else if(document.product_form.paper_code.value == "줄레쟈크" || document.product_form.paper_code.value == "체크레쟈크"){
															  document.product_form.color_code.options[0].value = "칼라";		document.product_form.color_code.options[0].text  = "칼라인쇄(4도)";
															  document.product_form.color_code.options[1].value = "null";		document.product_form.color_code.options[1].text  = "-----";
															  document.product_form.color_code.value = "칼라"
														   }
                              } // 일반형

                             else if(document.product_form.kind_code.value == "소봉투(쟈켓형)"){
														   if(document.product_form.paper_code.value == "100모조" || document.product_form.paper_code.value == "120모조"
														   || document.product_form.paper_code.value == "줄레쟈크" || document.product_form.paper_code.value == "체크레쟈크"){
															  document.product_form.color_code.options[0].value = "칼라";		document.product_form.color_code.options[0].text  = "칼라인쇄(4도)";
															  document.product_form.color_code.options[1].value = "null";		document.product_form.color_code.options[1].text  = "-----";
															  document.product_form.color_code.value = "칼라"
														   }
                              } // 쟈켓형                             
                              
													   } //
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  </select>

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>주문수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="qty_code" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change()
													  {
														if (document.product_form.paper_code.value == "100모조" || document.product_form.paper_code.value == "120모조"
														|| document.product_form.paper_code.value == "줄레쟈크" || document.product_form.paper_code.value == "체크레쟈크")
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
               <input type="text" name="price" value="0" size='7' readonly class='box1' style="border:0; font-weight:bold; color:green; cursor:pointer;">원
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





<br><br>

<? include "select_estimate_ask_img.php";?>

<!----- 간편주문스크립트
<table width="650" style="border:5px solid #009900" cellspacing="1" cellpadding="1" onMouseOver="this.style.backgroundColor=''" onMouseOut="this.style.backgroundColor='#EEF6DD'">
  <tr><td height="5"></td></tr>
  <tr><td align="center"><INPUT TYPE="button" VALUE="간편 견적 문의" style="font-weight:bold; color:white; font-size:14px; width:190px;height:35px;border:4px solid #66CC33;background-color:#336600;"></td></tr>
  <tr><td height="5"></td></tr>
  <tr><td>

<div class="m-panel-box"><h3>간편 견적 문의</h3><FORM class="m-est" name=frm action='estimate_post.php?cata=bongtoo_small' method='post' onsubmit="return kim();" onKeyUp="highlight(event)" onClick="highlight(event)">
 <input type="hidden" name="name" value="소봉투">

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
      <td colspan="3"><textarea class="input_login" name=memo cols=63 rows=3 style="border:1px solid #c8c8c8;" onfocus="textDelete();">주문하실 소봉투 재질 / 수량 / 흑백,칼라여부 등을 적어주시면 이메일(또는 핸드폰문자)로 빠른 답변드리겠습니다.</textarea>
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
		   if(qty_code == 1000){document.product_form.price.value = 38000}
		   else if(qty_code == 2000){document.product_form.price.value = 74000}
		   else if(qty_code == 3000){document.product_form.price.value = 108000}
	    } 
		else if(color_code == "칼라"){
		   if(qty_code == 1000){document.product_form.price.value = 44000}
		   else if(qty_code == 2000){document.product_form.price.value = 87000}
		   else if(qty_code == 3000){document.product_form.price.value = 130000}
	    }
		} // 100모조

  else if(paper_code == "120모조"){ 
		if(color_code == "흑백"){
		   if(qty_code == 1000){document.product_form.price.value = 40000}
		   else if(qty_code == 2000){document.product_form.price.value = 79000}
		   else if(qty_code == 3000){document.product_form.price.value = 117000}
	    } 
		else if(color_code == "칼라"){
		   if(qty_code == 1000){document.product_form.price.value = 46000}
		   else if(qty_code == 2000){document.product_form.price.value = 90000}
		   else if(qty_code == 3000){document.product_form.price.value = 133000}
	    }
		} // 120모조

  else if(paper_code == "줄레쟈크" || paper_code == "체크레쟈크"){ 
     if(color_code == "칼라"){
		   if(qty_code == 1000){document.product_form.price.value = 50000}
		   else if(qty_code == 2000){document.product_form.price.value = 98000}
		   else if(qty_code == 3000){document.product_form.price.value = 144000}
	    }
		} // 줄.체크레쟈크

  } // 일반형

 else if(kind_code == "소봉투(쟈켓형)"){ 
  if(paper_code == "100모조"){ 
		if(color_code == "칼라"){
		   if(qty_code == 1000){document.product_form.price.value = 45000}
		   else if(qty_code == 2000){document.product_form.price.value = 88000}
		   else if(qty_code == 3000){document.product_form.price.value = 130000}
	    } 
		} // 100모조

  else if(paper_code == "120모조"){ 
		if(color_code == "칼라"){
		   if(qty_code == 1000){document.product_form.price.value = 46000}
		   else if(qty_code == 2000){document.product_form.price.value = 90000}
		   else if(qty_code == 3000){document.product_form.price.value = 133000}
	    } 
		} // 120모조

  else if(paper_code == "줄레쟈크" || paper_code == "체크레쟈크"){ 
		if(color_code == "칼라"){
		   if(qty_code == 1000){document.product_form.price.value = 50000}
		   else if(qty_code == 2000){document.product_form.price.value = 98000}
		   else if(qty_code == 3000){document.product_form.price.value = 144000}
	    } 
		} // 120모조

  } // 쟈켓형
 } // function

//-->
</SCRIPT>

<? include_once "footer.php";?>
