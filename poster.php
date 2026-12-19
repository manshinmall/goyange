<? include_once "header.php"; ?>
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

<?// include "jundan_cata.php"; ?>
       
       

     <table border=0 width=655 valign=top cellpadding=0 cellspacing=0>
       <TR><TD background="img/up.gif" width=655 height=36></TR>
       <TR><TD background="img/mu_middle.gif" align=center>
          <img src="img/proa_main_poster.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=620 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <b>포스터</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>  
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><img src="img/icon_q_order.gif"> 제품분류  
       <td bgcolor="ffffff" style="padding-left:5px"><input type=hidden name=kind_code value='포스터'><b>포스터</b>
            <input type=hidden name=product_num value='1'>
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><img src="img/icon_q_order.gif"> 사이즈</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="size_code" onChange="javascript:paper_change();qty_change();design_change();CostChange();cm();">
          		  <option value="null" selected>:::::선택하세요:::::</option>
          			<option value="A1">A1 (594x841mm)</option>
          			<option value="A2">A2 (420x594mm)</option>
						  </select>

<script>
 function chImg(){
  if(document.product_form.kind_code.value == "일반명함") {document.images.img.src = "http://www.goyang-e.com/goprint/img/main_namecard_gopum.gif" ; }
  else if(document.product_form.kind_code.value == "고품격명함") {document.images.img.src = "http://www.goyang-e.com/goprint/img/banner_namecard_nubo.gif" ; }
  }
</script>

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><img src="img/icon_q_order.gif"> 종이재질 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="color_code">
														<option value="아트지">아트지</option>				<option value="스노우지">스노우지</option>
 							 </select>

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><img src="img/icon_q_order.gif"> 종이두께 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="paper_code" onChange="javascript:design_change();CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function paper_change()
													  {
														if (document.product_form.size_code.value == "A1" || document.product_form.size_code.value == "A2")
														 {
															  document.product_form.paper_code.options[0].value	= "100g";			  document.product_form.paper_code.options[0].text	= "100g";
															  document.product_form.paper_code.options[1].value	= "150g";			  document.product_form.paper_code.options[1].text	= "150g";
															  document.product_form.paper_code.options[2].value	= "200g";			  document.product_form.paper_code.options[2].text	= "200g";
															  document.product_form.paper_code.options[3].value	= "300g";			  document.product_form.paper_code.options[3].text	= "300g";
															  document.product_form.paper_code.value = "100g"
 													    }
													   } //
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>
													</select> 

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><img src="img/icon_q_order.gif"> 제작수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="qty_code" onChange="javascript:design_change();CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change()
													  {
														if (document.product_form.size_code.value == "A1" || document.product_form.size_code.value == "A2")
														 {
															  document.product_form.qty_code.options[0].value	= "100";			  document.product_form.qty_code.options[0].text	= "100";
															  document.product_form.qty_code.options[1].value	= "200";			  document.product_form.qty_code.options[1].text	= "200";
															  document.product_form.qty_code.options[2].value	= "300";			  document.product_form.qty_code.options[2].text	= "300";
															  document.product_form.qty_code.options[3].value	= "400";			  document.product_form.qty_code.options[3].text	= "400";
															  document.product_form.qty_code.options[4].value	= "500";			  document.product_form.qty_code.options[4].text	= "500";
															  document.product_form.qty_code.options[5].value	= "600";			  document.product_form.qty_code.options[5].text	= "600";
															  document.product_form.qty_code.options[6].value	= "700";			  document.product_form.qty_code.options[6].text	= "700";
															  document.product_form.qty_code.options[7].value	= "800";			  document.product_form.qty_code.options[7].text	= "800";
															  document.product_form.qty_code.options[8].value	= "900";			  document.product_form.qty_code.options[8].text	= "900";
															  document.product_form.qty_code.options[9].value	= "1000";			  document.product_form.qty_code.options[9].text	= "1000";
															  document.product_form.qty_code.options[10].value	= "1500";			  document.product_form.qty_code.options[10].text	= "1500";
															  document.product_form.qty_code.options[11].value	= "2000";			  document.product_form.qty_code.options[11].text	= "2000";
															  document.product_form.qty_code.options[12].value	= "3000";			  document.product_form.qty_code.options[12].text	= "3000";
															  document.product_form.qty_code.options[13].value	= "4000";			  document.product_form.qty_code.options[13].text	= "4000";
															  document.product_form.qty_code.value = "100"
 													    }
													   } //
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
													</select> 매

                       <tr> 
                           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><img src="img/icon_q_order.gif"> 디자인여부 </td>
                           <td bgcolor="ffffff" style="padding-left:5px">
													<select name="design" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function design_change() {
															  document.product_form.design.options[0].value	= "원본접수";			document.product_form.design.options[0].text	= "원본접수";
															  document.product_form.design.options[1].value	= "디자인의뢰";	  document.product_form.design.options[1].text	= "디자인편집의뢰";
															  document.product_form.design.value = "원본접수"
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
               <b>※ 디자인의뢰시 계약금3만원 선입금</b>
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



<?// include "price_jundan100.php";?>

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
  paper_code	= document.product_form.paper_code.value;
  qty_code	= document.product_form.qty_code.value;
  design	= document.product_form.design.value;
  $add = 20000; // tiaojieyong
  $designbi = 50000;

  if(size_code == "A1"){ 
    if(paper_code == "100g"){ 
      if(design == "디자인의뢰"){
		   if(qty_code == 100){document.product_form.price.value = 102000 + $add + $designbi}
		   else if(qty_code == 200){document.product_form.price.value = 110000 + $add + $designbi}
		   else if(qty_code == 300){document.product_form.price.value = 123000 + $add + $designbi}
		   else if(qty_code == 400){document.product_form.price.value = 132000 + $add + $designbi}
		   else if(qty_code == 500){document.product_form.price.value = 140000 + $add + $designbi}
		   else if(qty_code == 600){document.product_form.price.value = 156000 + $add + $designbi}
		   else if(qty_code == 700){document.product_form.price.value = 172000 + $add + $designbi}
		   else if(qty_code == 800){document.product_form.price.value = 188000 + $add + $designbi}
		   else if(qty_code == 900){document.product_form.price.value = 199000 + $add + $designbi}
		   else if(qty_code == 1000){document.product_form.price.value = 210000 + $add + $designbi}
		   else if(qty_code == 1500){document.product_form.price.value = 265000 + $add + $designbi}
		   else if(qty_code == 2000){document.product_form.price.value = 320000 + $add + $designbi}
		   else if(qty_code == 3000){document.product_form.price.value = 435000 + $add + $designbi}
		   else if(qty_code == 4000){document.product_form.price.value = 540000 + $add + $designbi}

     } else if (design == "원본접수"){
		   if(qty_code == 100){document.product_form.price.value = 102000 + $add}
		   else if(qty_code == 200){document.product_form.price.value = 110000 + $add}
		   else if(qty_code == 300){document.product_form.price.value = 123000 + $add}
		   else if(qty_code == 400){document.product_form.price.value = 132000 + $add}
		   else if(qty_code == 500){document.product_form.price.value = 140000 + $add}
		   else if(qty_code == 600){document.product_form.price.value = 156000 + $add}
		   else if(qty_code == 700){document.product_form.price.value = 172000 + $add}
		   else if(qty_code == 800){document.product_form.price.value = 188000 + $add}
		   else if(qty_code == 900){document.product_form.price.value = 199000 + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 210000 + $add}
		   else if(qty_code == 1500){document.product_form.price.value = 265000 + $add}
		   else if(qty_code == 2000){document.product_form.price.value = 320000 + $add}
		   else if(qty_code == 3000){document.product_form.price.value = 435000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 540000 + $add}
     }
   } // 100g

    else if(paper_code == "150g"){ 
      if(design == "디자인의뢰"){
		   if(qty_code == 100){document.product_form.price.value = 110000 + $add + $designbi}
		   else if(qty_code == 200){document.product_form.price.value = 123000 + $add + $designbi}
		   else if(qty_code == 300){document.product_form.price.value = 140000 + $add + $designbi}
		   else if(qty_code == 400){document.product_form.price.value = 152000 + $add + $designbi}
		   else if(qty_code == 500){document.product_form.price.value = 165000 + $add + $designbi}
		   else if(qty_code == 600){document.product_form.price.value = 185000 + $add + $designbi}
		   else if(qty_code == 700){document.product_form.price.value = 205000 + $add + $designbi}
		   else if(qty_code == 800){document.product_form.price.value = 225000 + $add + $designbi}
		   else if(qty_code == 900){document.product_form.price.value = 245000 + $add + $designbi}
		   else if(qty_code == 1000){document.product_form.price.value = 256000 + $add + $designbi}
		   else if(qty_code == 1500){document.product_form.price.value = 337000 + $add + $designbi}
		   else if(qty_code == 2000){document.product_form.price.value = 415000 + $add + $designbi}
		   else if(qty_code == 3000){document.product_form.price.value = 555000 + $add + $designbi}
		   else if(qty_code == 4000){document.product_form.price.value = 700000 + $add + $designbi}

     } else if (design == "원본접수"){
		   if(qty_code == 100){document.product_form.price.value = 110000 + $add}
		   else if(qty_code == 200){document.product_form.price.value = 123000 + $add}
		   else if(qty_code == 300){document.product_form.price.value = 140000 + $add}
		   else if(qty_code == 400){document.product_form.price.value = 152000 + $add}
		   else if(qty_code == 500){document.product_form.price.value = 165000 + $add}
		   else if(qty_code == 600){document.product_form.price.value = 185000 + $add}
		   else if(qty_code == 700){document.product_form.price.value = 205000 + $add}
		   else if(qty_code == 800){document.product_form.price.value = 225000 + $add}
		   else if(qty_code == 900){document.product_form.price.value = 245000 + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 256000 + $add}
		   else if(qty_code == 1500){document.product_form.price.value = 337000 + $add}
		   else if(qty_code == 2000){document.product_form.price.value = 415000 + $add}
		   else if(qty_code == 3000){document.product_form.price.value = 555000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 700000 + $add}
     }
   } // 150g

    else if(paper_code == "200g"){ 
      if(design == "디자인의뢰"){
		   if(qty_code == 100){document.product_form.price.value = 120000 + $add + $designbi}
		   else if(qty_code == 200){document.product_form.price.value = 138000 + $add + $designbi}
		   else if(qty_code == 300){document.product_form.price.value = 160000 + $add + $designbi}
		   else if(qty_code == 400){document.product_form.price.value = 178000 + $add + $designbi}
		   else if(qty_code == 500){document.product_form.price.value = 195000 + $add + $designbi}
		   else if(qty_code == 600){document.product_form.price.value = 220000 + $add + $designbi}
		   else if(qty_code == 700){document.product_form.price.value = 245000 + $add + $designbi}
		   else if(qty_code == 800){document.product_form.price.value = 270000 + $add + $designbi}
		   else if(qty_code == 900){document.product_form.price.value = 295000 + $add + $designbi}
		   else if(qty_code == 1000){document.product_form.price.value = 311000 + $add + $designbi}
		   else if(qty_code == 1500){document.product_form.price.value = 418000 + $add + $designbi}
		   else if(qty_code == 2000){document.product_form.price.value = 520000 + $add + $designbi}
		   else if(qty_code == 3000){document.product_form.price.value = 700000 + $add + $designbi}
		   else if(qty_code == 4000){document.product_form.price.value = 900000 + $add + $designbi}

     } else if (design == "원본접수"){
		   if(qty_code == 100){document.product_form.price.value = 120000 + $add}
		   else if(qty_code == 200){document.product_form.price.value = 138000 + $add}
		   else if(qty_code == 300){document.product_form.price.value = 160000 + $add}
		   else if(qty_code == 400){document.product_form.price.value = 178000 + $add}
		   else if(qty_code == 500){document.product_form.price.value = 195000 + $add}
		   else if(qty_code == 600){document.product_form.price.value = 220000 + $add}
		   else if(qty_code == 700){document.product_form.price.value = 245000 + $add}
		   else if(qty_code == 800){document.product_form.price.value = 270000 + $add}
		   else if(qty_code == 900){document.product_form.price.value = 295000 + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 311000 + $add}
		   else if(qty_code == 1500){document.product_form.price.value = 418000 + $add}
		   else if(qty_code == 2000){document.product_form.price.value = 520000 + $add}
		   else if(qty_code == 3000){document.product_form.price.value = 700000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 900000 + $add}
     }
   } // 200g

    else if(paper_code == "300g"){ 
      if(design == "디자인의뢰"){
		   if(qty_code == 100){document.product_form.price.value = 147000 + $add + $designbi}
		   else if(qty_code == 200){document.product_form.price.value = 174000 + $add + $designbi}
		   else if(qty_code == 300){document.product_form.price.value = 206000 + $add + $designbi}
		   else if(qty_code == 400){document.product_form.price.value = 230000 + $add + $designbi}
		   else if(qty_code == 500){document.product_form.price.value = 255000 + $add + $designbi}
		   else if(qty_code == 600){document.product_form.price.value = 290000 + $add + $designbi}
		   else if(qty_code == 700){document.product_form.price.value = 330000 + $add + $designbi}
		   else if(qty_code == 800){document.product_form.price.value = 360000 + $add + $designbi}
		   else if(qty_code == 900){document.product_form.price.value = 390000 + $add + $designbi}
		   else if(qty_code == 1000){document.product_form.price.value = 420000 + $add + $designbi}
		   else if(qty_code == 1500){document.product_form.price.value = 560000 + $add + $designbi}
		   else if(qty_code == 2000){document.product_form.price.value = 700000 + $add + $designbi}
		   else if(qty_code == 3000){document.product_form.price.value = 1000000 + $add + $designbi}
		   else if(qty_code == 4000){document.product_form.price.value = 1300000 + $add + $designbi}

     } else if (design == "원본접수"){
		   if(qty_code == 100){document.product_form.price.value = 147000 + $add}
		   else if(qty_code == 200){document.product_form.price.value = 174000 + $add}
		   else if(qty_code == 300){document.product_form.price.value = 206000 + $add}
		   else if(qty_code == 400){document.product_form.price.value = 230000 + $add}
		   else if(qty_code == 500){document.product_form.price.value = 255000 + $add}
		   else if(qty_code == 600){document.product_form.price.value = 290000 + $add}
		   else if(qty_code == 700){document.product_form.price.value = 330000 + $add}
		   else if(qty_code == 800){document.product_form.price.value = 360000 + $add}
		   else if(qty_code == 900){document.product_form.price.value = 390000 + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 420000 + $add}
		   else if(qty_code == 1500){document.product_form.price.value = 560000 + $add}
		   else if(qty_code == 2000){document.product_form.price.value = 700000 + $add}
		   else if(qty_code == 3000){document.product_form.price.value = 1000000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 1300000 + $add}
     }
   } // 300g
  } // A1



  else if(size_code == "A2"){ 
    if(paper_code == "100g"){ 
      if(design == "디자인의뢰"){
		   if(qty_code == 100){document.product_form.price.value = 88000 + $add + $designbi}
		   else if(qty_code == 200){document.product_form.price.value = 93000 + $add + $designbi}
		   else if(qty_code == 300){document.product_form.price.value = 97000 + $add + $designbi}
		   else if(qty_code == 400){document.product_form.price.value = 102000 + $add + $designbi}
		   else if(qty_code == 500){document.product_form.price.value = 110000 + $add + $designbi}
		   else if(qty_code == 600){document.product_form.price.value = 115000 + $add + $designbi}
		   else if(qty_code == 700){document.product_form.price.value = 119000 + $add + $designbi}
		   else if(qty_code == 800){document.product_form.price.value = 124000 + $add + $designbi}
		   else if(qty_code == 900){document.product_form.price.value = 128000 + $add + $designbi}
		   else if(qty_code == 1000){document.product_form.price.value = 132000 + $add + $designbi}
		   else if(qty_code == 1500){document.product_form.price.value = 170000 + $add + $designbi}
		   else if(qty_code == 2000){document.product_form.price.value = 200000 + $add + $designbi}
		   else if(qty_code == 3000){document.product_form.price.value = 255000 + $add + $designbi}
		   else if(qty_code == 4000){document.product_form.price.value = 315000 + $add + $designbi}

     } else if (design == "원본접수"){
		   if(qty_code == 100){document.product_form.price.value = 88000 + $add}
		   else if(qty_code == 200){document.product_form.price.value = 93000 + $add}
		   else if(qty_code == 300){document.product_form.price.value = 97000 + $add}
		   else if(qty_code == 400){document.product_form.price.value = 102000 + $add}
		   else if(qty_code == 500){document.product_form.price.value = 110000 + $add}
		   else if(qty_code == 600){document.product_form.price.value = 115000 + $add}
		   else if(qty_code == 700){document.product_form.price.value = 119000 + $add}
		   else if(qty_code == 800){document.product_form.price.value = 124000 + $add}
		   else if(qty_code == 900){document.product_form.price.value = 128000 + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 132000 + $add}
		   else if(qty_code == 1500){document.product_form.price.value = 170000 + $add}
		   else if(qty_code == 2000){document.product_form.price.value = 200000 + $add}
		   else if(qty_code == 3000){document.product_form.price.value = 255000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 315000 + $add}
     }
   } // 100g

    else if(paper_code == "150g"){ 
      if(design == "디자인의뢰"){
		   if(qty_code == 100){document.product_form.price.value = 95000 + $add + $designbi}
		   else if(qty_code == 200){document.product_form.price.value = 102000 + $add + $designbi}
		   else if(qty_code == 300){document.product_form.price.value = 108000 + $add + $designbi}
		   else if(qty_code == 400){document.product_form.price.value = 115000 + $add + $designbi}
		   else if(qty_code == 500){document.product_form.price.value = 125000 + $add + $designbi}
		   else if(qty_code == 600){document.product_form.price.value = 130000 + $add + $designbi}
		   else if(qty_code == 700){document.product_form.price.value = 137000 + $add + $designbi}
		   else if(qty_code == 800){document.product_form.price.value = 143000 + $add + $designbi}
		   else if(qty_code == 900){document.product_form.price.value = 149000 + $add + $designbi}
		   else if(qty_code == 1000){document.product_form.price.value = 156000 + $add + $designbi}
		   else if(qty_code == 1500){document.product_form.price.value = 206000 + $add + $designbi}
		   else if(qty_code == 2000){document.product_form.price.value = 240000 + $add + $designbi}
		   else if(qty_code == 3000){document.product_form.price.value = 328000 + $add + $designbi}
		   else if(qty_code == 4000){document.product_form.price.value = 398000 + $add + $designbi}

     } else if (design == "원본접수"){
		   if(qty_code == 100){document.product_form.price.value = 95000 + $add}
		   else if(qty_code == 200){document.product_form.price.value = 102000 + $add}
		   else if(qty_code == 300){document.product_form.price.value = 108000 + $add}
		   else if(qty_code == 400){document.product_form.price.value = 115000 + $add}
		   else if(qty_code == 500){document.product_form.price.value = 125000 + $add}
		   else if(qty_code == 600){document.product_form.price.value = 130000 + $add}
		   else if(qty_code == 700){document.product_form.price.value = 137000 + $add}
		   else if(qty_code == 800){document.product_form.price.value = 143000 + $add}
		   else if(qty_code == 900){document.product_form.price.value = 149000 + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 156000 + $add}
		   else if(qty_code == 1500){document.product_form.price.value = 206000 + $add}
		   else if(qty_code == 2000){document.product_form.price.value = 240000 + $add}
		   else if(qty_code == 3000){document.product_form.price.value = 328000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 398000 + $add}
     }
   } // 150g

    else if(paper_code == "200g"){ 
      if(design == "디자인의뢰"){
		   if(qty_code == 100){document.product_form.price.value = 102000 + $add + $designbi}
		   else if(qty_code == 200){document.product_form.price.value = 112000 + $add + $designbi}
		   else if(qty_code == 300){document.product_form.price.value = 120000 + $add + $designbi}
		   else if(qty_code == 400){document.product_form.price.value = 130000 + $add + $designbi}
		   else if(qty_code == 500){document.product_form.price.value = 142000 + $add + $designbi}
		   else if(qty_code == 600){document.product_form.price.value = 150000 + $add + $designbi}
		   else if(qty_code == 700){document.product_form.price.value = 160000 + $add + $designbi}
		   else if(qty_code == 800){document.product_form.price.value = 170000 + $add + $designbi}
		   else if(qty_code == 900){document.product_form.price.value = 180000 + $add + $designbi}
		   else if(qty_code == 1000){document.product_form.price.value = 190000 + $add + $designbi}
		   else if(qty_code == 1500){document.product_form.price.value = 245000 + $add + $designbi}
		   else if(qty_code == 2000){document.product_form.price.value = 300000 + $add + $designbi}
		   else if(qty_code == 3000){document.product_form.price.value = 400000 + $add + $designbi}
		   else if(qty_code == 4000){document.product_form.price.value = 500000 + $add + $designbi}

     } else if (design == "원본접수"){
		   if(qty_code == 100){document.product_form.price.value = 102000 + $add}
		   else if(qty_code == 200){document.product_form.price.value = 112000 + $add}
		   else if(qty_code == 300){document.product_form.price.value = 120000 + $add}
		   else if(qty_code == 400){document.product_form.price.value = 130000 + $add}
		   else if(qty_code == 500){document.product_form.price.value = 142000 + $add}
		   else if(qty_code == 600){document.product_form.price.value = 150000 + $add}
		   else if(qty_code == 700){document.product_form.price.value = 160000 + $add}
		   else if(qty_code == 800){document.product_form.price.value = 170000 + $add}
		   else if(qty_code == 900){document.product_form.price.value = 180000 + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 190000 + $add}
		   else if(qty_code == 1500){document.product_form.price.value = 245000 + $add}
		   else if(qty_code == 2000){document.product_form.price.value = 300000 + $add}
		   else if(qty_code == 3000){document.product_form.price.value = 400000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 500000 + $add}
     }
   } // 200g

    else if(paper_code == "300g"){ 
      if(design == "디자인의뢰"){
		   if(qty_code == 100){document.product_form.price.value = 125000 + $add + $designbi}
		   else if(qty_code == 200){document.product_form.price.value = 138000 + $add + $designbi}
		   else if(qty_code == 300){document.product_form.price.value = 152000 + $add + $designbi}
		   else if(qty_code == 400){document.product_form.price.value = 165000 + $add + $designbi}
		   else if(qty_code == 500){document.product_form.price.value = 184000 + $add + $designbi}
		   else if(qty_code == 600){document.product_form.price.value = 197000 + $add + $designbi}
		   else if(qty_code == 700){document.product_form.price.value = 210000 + $add + $designbi}
		   else if(qty_code == 800){document.product_form.price.value = 224000 + $add + $designbi}
		   else if(qty_code == 900){document.product_form.price.value = 237000 + $add + $designbi}
		   else if(qty_code == 1000){document.product_form.price.value = 250000 + $add + $designbi}
		   else if(qty_code == 1500){document.product_form.price.value = 340000 + $add + $designbi}
		   else if(qty_code == 2000){document.product_form.price.value = 415000 + $add + $designbi}
		   else if(qty_code == 3000){document.product_form.price.value = 560000 + $add + $designbi}
		   else if(qty_code == 4000){document.product_form.price.value = 700000 + $add + $designbi}

     } else if (design == "원본접수"){
		   if(qty_code == 100){document.product_form.price.value = 125000 + $add}
		   else if(qty_code == 200){document.product_form.price.value = 138000 + $add}
		   else if(qty_code == 300){document.product_form.price.value = 152000 + $add}
		   else if(qty_code == 400){document.product_form.price.value = 165000 + $add}
		   else if(qty_code == 500){document.product_form.price.value = 184000 + $add}
		   else if(qty_code == 600){document.product_form.price.value = 197000 + $add}
		   else if(qty_code == 700){document.product_form.price.value = 210000 + $add}
		   else if(qty_code == 800){document.product_form.price.value = 224000 + $add}
		   else if(qty_code == 900){document.product_form.price.value = 237000 + $add}
		   else if(qty_code == 1000){document.product_form.price.value = 250000 + $add}
		   else if(qty_code == 1500){document.product_form.price.value = 340000 + $add}
		   else if(qty_code == 2000){document.product_form.price.value = 415000 + $add}
		   else if(qty_code == 3000){document.product_form.price.value = 560000 + $add}
		   else if(qty_code == 4000){document.product_form.price.value = 700000 + $add}
     }
   } // 300g


  } // A2



 } // end
//-->
</SCRIPT>

<? include_once "footer.php";?>
