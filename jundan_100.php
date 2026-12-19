<? include_once "header.php"; ?>
<div class="m-shop-head"><div><h1>일반합판전단지</h1><p>여러 건을 한 판에 · 저렴한 인쇄</p></div><div class="m-crumb"><a href="main.htm?chu1000=<?=$chu1000?>">HOME</a> &gt; 일반합판전단지</div></div>

<?
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>


<!--------- 간편문의 스크립트 ---------->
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
<!--------- 간편문의 스크립트 ---------->




<SCRIPT language="javascript">
<!--
function ShowProgress()
{

// 가격콤마삭제
  var nocomma = document.product_form.price.value.replace(/,/gi,''); // 불러온 값중에서 컴마를 제거 
  var price = nocomma;
  document.product_form.price.value=price;

	
// 입력폼 체크 시작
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
          <img src="img/jundan_100.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=620 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <a href="jundan.php?cata=jundan">전단지</a> >> <b>일반전단지</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>  
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><img src="img/icon_q_order.gif"> 제품분류  
       <td bgcolor="ffffff" style="padding-left:5px"><input type=hidden name=kind_code value='합판전단100아트'><b>합판전단 (100아트지)</b>
            <input type=hidden name=paper_code value='100아트지'>
            <input type=hidden name=product_num value='1'>
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><img src="img/icon_q_order.gif"> 사이즈</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="size_code" onChange="javascript:yangdan_change();qty_change();design_change();CostChange();cm();">
          		  <option value="null" selected>:::::선택하세요:::::</option>
          			<option value="A3">A3 (297x422mm)</option>
          			<option value="A4">A4 (210x297mm)</option>
      	    		<option value="A5">A5 (147.5x210mm)</option>
      	    		<option value="8절">8절 (258x370mm)</option>
      	    		<option value="16절">16절 (184x258mm)</option>
      	    		<option value="32절">32절 (128x184mm)</option>
      	    		<option value="64절">64절 (91x128mm)</option>
						  </select>

<script>
 function chImg(){
  if(document.product_form.kind_code.value == "일반명함") {document.images.img.src = "http://www.goyang-e.com/goprint/img/main_namecard_gopum.gif" ; }
  else if(document.product_form.kind_code.value == "고품격명함") {document.images.img.src = "http://www.goyang-e.com/goprint/img/banner_namecard_nubo.gif" ; }
  }
</script>

        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><img src="img/icon_q_order.gif"> 단/양면</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="color_code" onChange="javascript:qty_change();design_change();CostChange();cm();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function yangdan_change(){													  
														   if(document.product_form.size_code.value == "A3" || document.product_form.size_code.value == "A4" ||
	  													    document.product_form.size_code.value == "A5" ){
															  document.product_form.color_code.options[0].value = "단면";		document.product_form.color_code.options[0].text  = "단면";
															  document.product_form.color_code.options[1].value = "양면";		document.product_form.color_code.options[1].text  = "양면";
															  document.product_form.color_code.value = "단면"
														   }
														   else if(document.product_form.size_code.value == "8절" || document.product_form.size_code.value == "16절" ||
	  													         document.product_form.size_code.value == "32절" || document.product_form.size_code.value == "64절"
 			                           ){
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
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><img src="img/icon_q_order.gif"> 제작수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="qty_code" onChange="javascript:design_change();CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change()
													  {
														if (document.product_form.size_code.value == "A3")
														 {
															  document.product_form.qty_code.options[0].value	= "2000";			  document.product_form.qty_code.options[0].text	= "2000";
															  document.product_form.qty_code.options[1].value	= "4000";			  document.product_form.qty_code.options[1].text	= "4000";
															  document.product_form.qty_code.options[2].value	= "6000";			  document.product_form.qty_code.options[2].text	= "6000";
															  document.product_form.qty_code.options[3].value	= "8000";			  document.product_form.qty_code.options[3].text	= "8000";
															  document.product_form.qty_code.options[4].value	= "10000";			document.product_form.qty_code.options[4].text	= "10000";
															  document.product_form.qty_code.value = "2000"
 													    }
														else if (document.product_form.size_code.value == "A4")
														 {
															  document.product_form.qty_code.options[0].value	= "4000";			  document.product_form.qty_code.options[0].text	= "4000";
															  document.product_form.qty_code.options[1].value	= "8000";			  document.product_form.qty_code.options[1].text	= "8000";
															  document.product_form.qty_code.options[2].value	= "12000";			document.product_form.qty_code.options[2].text	= "12000";
															  document.product_form.qty_code.options[3].value	= "16000";			document.product_form.qty_code.options[3].text	= "16000";
															  document.product_form.qty_code.options[4].value	= "20000";			document.product_form.qty_code.options[4].text	= "20000";
															  document.product_form.qty_code.value = "4000"
 													    }
														else if (document.product_form.size_code.value == "A5")
														 {
															  document.product_form.qty_code.options[0].value	= "8000";			  document.product_form.qty_code.options[0].text	= "8000";
															  document.product_form.qty_code.options[1].value	= "16000";			document.product_form.qty_code.options[1].text	= "16000";
															  document.product_form.qty_code.options[2].value	= "24000";			document.product_form.qty_code.options[2].text	= "24000";
															  document.product_form.qty_code.options[3].value	= "32000";			document.product_form.qty_code.options[3].text	= "32000";
															  document.product_form.qty_code.options[4].value	= "40000";			document.product_form.qty_code.options[4].text	= "40000";
															  document.product_form.qty_code.value = "8000"
 													    }
														else if (document.product_form.size_code.value == "8절")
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
														else if (document.product_form.size_code.value == "32절")
														 {
															  document.product_form.qty_code.options[0].value	= "16000";			document.product_form.qty_code.options[0].text	= "16000";
															  document.product_form.qty_code.options[1].value	= "32000";			document.product_form.qty_code.options[1].text	= "32000";
															  document.product_form.qty_code.options[2].value	= "48000";			document.product_form.qty_code.options[2].text	= "48000";
															  document.product_form.qty_code.options[3].value	= "64000";			document.product_form.qty_code.options[3].text	= "64000";
															  document.product_form.qty_code.options[4].value	= "80000";			document.product_form.qty_code.options[4].text	= "80000";
															  document.product_form.qty_code.value = "16000"
 													    }
														else if (document.product_form.size_code.value == "64절")
														 {
															  document.product_form.qty_code.options[0].value	= "32000";			document.product_form.qty_code.options[0].text	= "32000";
															  document.product_form.qty_code.options[1].value	= "64000";			document.product_form.qty_code.options[1].text	= "64000";
															  document.product_form.qty_code.options[2].value	= "96000";			document.product_form.qty_code.options[2].text	= "96000";
															  document.product_form.qty_code.options[3].value	= "128000";			document.product_form.qty_code.options[3].text	= "128000";
															  document.product_form.qty_code.options[4].value	= "160000";			document.product_form.qty_code.options[4].text	= "160000";
															  document.product_form.qty_code.value = "32000"
 													    }
													   } //
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
													</select> 매

                       <tr> 
                           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><img src="img/icon_q_order.gif"> 디자인여부 </td>
                           <td bgcolor="ffffff" style="padding-left:5px">
													<select name="design" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function design_change() {
														if (document.product_form.color_code.value == "단면")
														 {
															  document.product_form.design.options[0].value	= "디자인의뢰";	  document.product_form.design.options[0].text	= "디자인의뢰";
															  document.product_form.design.options[1].value	= "재주문";			  document.product_form.design.options[1].text	= "재주문";
															  document.product_form.design.value = "디자인의뢰"
                             }
														else if (document.product_form.color_code.value == "양면")
														 {
															  document.product_form.design.options[0].value	= "디자인의뢰";	  document.product_form.design.options[0].text	= "디자인의뢰";
															  document.product_form.design.options[1].value	= "재주문";			  document.product_form.design.options[1].text	= "재주문";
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
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><img src="img/icon_q_order.gif"> 가격
           <td bgcolor="ffffff" style="padding-left:5px">
               <img src="img/icon_price.gif"> <input type="text" name="price" value="0" size='8' readonly class='box1' style="border:0; font-weight:bold; color:green; cursor:pointer;">원
        <tr> 
           <td bgcolor="ffffff" style="padding-left:5px" colspan=2 height="30">
               <b>※ 디자인의뢰시 선입금원칙(최소 2만원~)</b>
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



<? include "price_jundan100.php";?>

<? include "select_estimate_ask_img.php";?>

<!-------- 간편문의 내용
<br>
<table width="650" style="border:5px solid #009900" cellspacing="1" cellpadding="1" onMouseOver="this.style.backgroundColor=''" onMouseOut="this.style.backgroundColor='#EEF6DD'">
  <tr><td height="5"></td></tr>
  <tr><td align="center"><INPUT TYPE="button" VALUE="간편 견적 문의" style="font-weight:bold; color:white; font-size:14px; width:190px;height:35px;border:4px solid #66CC33;background-color:#336600;"></td></tr>
  <tr><td height="5"></td></tr>
  <tr><td>

<div class="m-panel-box"><h3>간편 견적 문의</h3><FORM class="m-est" name=frm action='estimate_post.php?cata=jundan_100' method='post' onsubmit="return kim();" onKeyUp="highlight(event)" onClick="highlight(event)">
 <input type="hidden" name="name" value="합판전단지">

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


<!---// 내용시작끝 ------->

<br>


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
  color_code	= document.product_form.color_code.value;
  qty_code	= document.product_form.qty_code.value;
  design	= document.product_form.design.value;

  <?if($_SESSION['chu1000'] == "hunminprint"){?>
     $add = 10000;
  <?}else{?>
     $add = 0;
  <?}?>

  if(size_code == "A3"){ 
		if(color_code == "단면"){
      if(design == "재주문"){
		   if(qty_code == 2000){document.product_form.price.value = 100000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 170000 + $add}
		   else if(qty_code == 6000){document.product_form.price.value = 250000 + $add}
		   else if(qty_code == 8000){document.product_form.price.value = 320000 + $add}
		   else if(qty_code == 10000){document.product_form.price.value = 390000 + $add}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 2000){document.product_form.price.value = 130000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 200000 + $add}
		   else if(qty_code == 6000){document.product_form.price.value = 280000 + $add}
		   else if(qty_code == 8000){document.product_form.price.value = 350000 + $add}
		   else if(qty_code == 10000){document.product_form.price.value = 420000 + $add}
     }
		} //
		else if(color_code == "양면"){
      if(design == "재주문"){
		   if(qty_code == 2000){document.product_form.price.value = 130000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 210000 + $add}
		   else if(qty_code == 6000){document.product_form.price.value = 300000 + $add}
		   else if(qty_code == 8000){document.product_form.price.value = 380000 + $add}
		   else if(qty_code == 10000){document.product_form.price.value = 465000 + $add}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 2000){document.product_form.price.value = 160000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 240000 + $add}
		   else if(qty_code == 6000){document.product_form.price.value = 330000 + $add}
		   else if(qty_code == 8000){document.product_form.price.value = 410000 + $add}
		   else if(qty_code == 10000){document.product_form.price.value = 495000 + $add}
     }
		} //
  } // A3

  else if(size_code == "A4"){
		if(color_code == "단면"){  // 38,000원
      if(design == "재주문"){
		   if(qty_code == 2000){document.product_form.price.value = 55000 + $add}
	     else if(qty_code == 4000){document.product_form.price.value = 65000 + $add}
		   else if(qty_code == 8000){document.product_form.price.value = 130000 + $add}
		   else if(qty_code == 12000){document.product_form.price.value = 195000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 260000 + $add}
		   else if(qty_code == 20000){document.product_form.price.value = 325000 + $add}

     } else if (design == "디자인의뢰"){ 
		   if(qty_code == 2000){document.product_form.price.value = 70000 + $add}
	     else if(qty_code == 4000){document.product_form.price.value = 80000 + $add}
		   else if(qty_code == 8000){document.product_form.price.value = 145000 + $add}
		   else if(qty_code == 12000){document.product_form.price.value = 210000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 275000 + $add}
		   else if(qty_code == 20000){document.product_form.price.value = 340000 + $add}
     }
		} //
		else if(color_code == "양면"){  // 47,000원
      if(design == "재주문"){
		   if(qty_code == 2000){document.product_form.price.value = 70000 + $add}
	     else if(qty_code == 4000){document.product_form.price.value = 85000 + $add}
		   else if(qty_code == 8000){document.product_form.price.value = 170000 + $add}
		   else if(qty_code == 12000){document.product_form.price.value = 255000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 340000 + $add}
		   else if(qty_code == 20000){document.product_form.price.value = 425000 + $add}

     } else if (design == "디자인의뢰"){ 
		   if(qty_code == 2000){document.product_form.price.value = 90000 + $add}
	     else if(qty_code == 4000){document.product_form.price.value = 100000 + $add}
		   else if(qty_code == 8000){document.product_form.price.value = 180000 + $add}
		   else if(qty_code == 12000){document.product_form.price.value = 260000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 340000 + $add}
		   else if(qty_code == 20000){document.product_form.price.value = 420000 + $add}
     }
		} 
  } // A4

  else if(size_code == "A5"){
		if(color_code == "단면"){  // 38,000원
      if(design == "재주문"){
		   if(qty_code == 8000){document.product_form.price.value = 60000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 120000 + $add}
		   else if(qty_code == 24000){document.product_form.price.value = 180000 + $add}
		   else if(qty_code == 32000){document.product_form.price.value = 240000 + $add}
		   else if(qty_code == 40000){document.product_form.price.value = 300000 + $add}

     } else if (design == "디자인의뢰"){ 
		   if(qty_code == 8000){document.product_form.price.value = 80000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 140000 + $add}
		   else if(qty_code == 24000){document.product_form.price.value = 200000 + $add}
		   else if(qty_code == 32000){document.product_form.price.value = 260000 + $add}
		   else if(qty_code == 40000){document.product_form.price.value = 320000 + $add}
     }
		} //
		else if(color_code == "양면"){  // 47,000원
      if(design == "재주문"){
		   if(qty_code == 8000){document.product_form.price.value = 80000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 160000 + $add}
		   else if(qty_code == 24000){document.product_form.price.value = 240000 + $add}
		   else if(qty_code == 32000){document.product_form.price.value = 320000 + $add}
		   else if(qty_code == 40000){document.product_form.price.value = 400000 + $add}

     } else if (design == "디자인의뢰"){ 
		   if(qty_code == 8000){document.product_form.price.value = 100000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 180000 + $add}
		   else if(qty_code == 24000){document.product_form.price.value = 260000 + $add}
		   else if(qty_code == 32000){document.product_form.price.value = 340000 + $add}
		   else if(qty_code == 40000){document.product_form.price.value = 420000 + $add}
     }
		} 
  } // A5

  else if(size_code == "8절"){
		if(color_code == "단면"){  // 55,000원
      if(design == "재주문"){
		   if(qty_code == 4000){document.product_form.price.value = 100000 + $add}
		   else if(qty_code == 8000){document.product_form.price.value = 180000 + $add}
		   else if(qty_code == 12000){document.product_form.price.value = 260000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 340000 + $add}
		   else if(qty_code == 20000){document.product_form.price.value = 420000 + $add}

     } else if (design == "디자인의뢰"){ 
		   if(qty_code == 4000){document.product_form.price.value = 140000 + $add}
		   else if(qty_code == 8000){document.product_form.price.value = 280000 + $add}
		   else if(qty_code == 12000){document.product_form.price.value = 300000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 420000 + $add}
		   else if(qty_code == 20000){document.product_form.price.value = 540000 + $add}
     }
		} //
		else if(color_code == "양면"){  // 75,000원
      if(design == "재주문"){
		   if(qty_code == 4000){document.product_form.price.value = 130000 + $add}
		   else if(qty_code == 8000){document.product_form.price.value = 260000 + $add}
		   else if(qty_code == 12000){document.product_form.price.value = 390000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 520000 + $add}
		   else if(qty_code == 20000){document.product_form.price.value = 650000 + $add}

     } else if (design == "디자인의뢰"){ 
		   if(qty_code == 4000){document.product_form.price.value = 170000 + $add}
		   else if(qty_code == 8000){document.product_form.price.value = 340000 + $add}
		   else if(qty_code == 12000){document.product_form.price.value = 510000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 680000 + $add}
		   else if(qty_code == 20000){document.product_form.price.value = 850000 + $add}
     }
		} 
  } // 8절

  else if(size_code == "16절"){
		if(color_code == "단면"){  // 48,000원
      if(design == "재주문"){
		   if(qty_code == 8000){document.product_form.price.value = 75000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 140000 + $add}
		   else if(qty_code == 24000){document.product_form.price.value = 210000 + $add}
		   else if(qty_code == 32000){document.product_form.price.value = 280000 + $add}
		   else if(qty_code == 40000){document.product_form.price.value = 350000 + $add}

     } else if (design == "디자인의뢰"){ 
		   if(qty_code == 8000){document.product_form.price.value = 95000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 170000 + $add}
		   else if(qty_code == 24000){document.product_form.price.value = 240000 + $add}
		   else if(qty_code == 32000){document.product_form.price.value = 310000 + $add}
		   else if(qty_code == 40000){document.product_form.price.value = 380000 + $add}
     }
		} //
		else if(color_code == "양면"){  // 59,000원
      if(design == "재주문"){
		   if(qty_code == 8000){document.product_form.price.value = 95000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 180000 + $add}
		   else if(qty_code == 24000){document.product_form.price.value = 270000 + $add}
		   else if(qty_code == 32000){document.product_form.price.value = 360000 + $add}
		   else if(qty_code == 40000){document.product_form.price.value = 450000 + $add}

     } else if (design == "디자인의뢰"){ 
		   if(qty_code == 8000){document.product_form.price.value = 115000 + $add}
		   else if(qty_code == 16000){document.product_form.price.value = 200000 + $add}
		   else if(qty_code == 24000){document.product_form.price.value = 290000 + $add}
		   else if(qty_code == 32000){document.product_form.price.value = 380000 + $add}
		   else if(qty_code == 40000){document.product_form.price.value = 470000 + $add}
     }
		} 
  } // 16절

  else if(size_code == "32절"){
		if(color_code == "단면"){  // 48,000원
      if(design == "재주문"){
		   if(qty_code == 16000){document.product_form.price.value = 70000 + $add}
		   else if(qty_code == 32000){document.product_form.price.value = 140000 + $add}
		   else if(qty_code == 48000){document.product_form.price.value = 210000 + $add}
		   else if(qty_code == 64000){document.product_form.price.value = 280000 + $add}
		   else if(qty_code == 80000){document.product_form.price.value = 350000 + $add}

     } else if (design == "디자인의뢰"){ 
		   if(qty_code == 16000){document.product_form.price.value = 90000 + $add}
		   else if(qty_code == 32000){document.product_form.price.value = 160000 + $add}
		   else if(qty_code == 48000){document.product_form.price.value = 230000 + $add}
		   else if(qty_code == 64000){document.product_form.price.value = 300000 + $add}
		   else if(qty_code == 80000){document.product_form.price.value = 370000 + $add}
     }
		} //
		else if(color_code == "양면"){  // 59,000원
      if(design == "재주문"){
		   if(qty_code == 16000){document.product_form.price.value = 90000 + $add}
		   else if(qty_code == 32000){document.product_form.price.value = 180000 + $add}
		   else if(qty_code == 48000){document.product_form.price.value = 270000 + $add}
		   else if(qty_code == 64000){document.product_form.price.value = 360000 + $add}
		   else if(qty_code == 80000){document.product_form.price.value = 450000 + $add}

     } else if (design == "디자인의뢰"){ 
		   if(qty_code == 16000){document.product_form.price.value = 110000 + $add}
		   else if(qty_code == 32000){document.product_form.price.value = 200000 + $add}
		   else if(qty_code == 48000){document.product_form.price.value = 290000 + $add}
		   else if(qty_code == 64000){document.product_form.price.value = 380000 + $add}
		   else if(qty_code == 80000){document.product_form.price.value = 470000 + $add}
     }
		} 
  } // 32절

  else if(size_code == "64절"){
		if(color_code == "단면"){  // 53,000원
      if(design == "재주문"){
		   if(qty_code == 32000){document.product_form.price.value = 75000 + $add}
		   else if(qty_code == 64000){document.product_form.price.value = 150000 + $add}
		   else if(qty_code == 96000){document.product_form.price.value = 225000 + $add}
		   else if(qty_code == 128000){document.product_form.price.value = 300000 + $add}
		   else if(qty_code == 160000){document.product_form.price.value = 375000 + $add}

     } else if (design == "디자인의뢰"){ 
		   if(qty_code == 32000){document.product_form.price.value = 95000 + $add}
		   else if(qty_code == 64000){document.product_form.price.value = 170000 + $add}
		   else if(qty_code == 96000){document.product_form.price.value = 245000 + $add}
		   else if(qty_code == 128000){document.product_form.price.value = 320000 + $add}
		   else if(qty_code == 160000){document.product_form.price.value = 395000 + $add}
     }
		} //
		else if(color_code == "양면"){  // 64,000원
      if(design == "재주문"){
		   if(qty_code == 32000){document.product_form.price.value = 95000 + $add}
		   else if(qty_code == 64000){document.product_form.price.value = 190000 + $add}
		   else if(qty_code == 96000){document.product_form.price.value = 285000 + $add}
		   else if(qty_code == 128000){document.product_form.price.value = 380000 + $add}
		   else if(qty_code == 160000){document.product_form.price.value = 475000 + $add}

     } else if (design == "디자인의뢰"){ 
		   if(qty_code == 32000){document.product_form.price.value = 115000 + $add}
		   else if(qty_code == 64000){document.product_form.price.value = 210000 + $add}
		   else if(qty_code == 96000){document.product_form.price.value = 305000 + $add}
		   else if(qty_code == 128000){document.product_form.price.value = 400000 + $add}
		   else if(qty_code == 160000){document.product_form.price.value = 495000 + $add}
     }
		} 
  } // 64절

 } // end
//-->
</SCRIPT>

<? include_once "footer.php";?>
