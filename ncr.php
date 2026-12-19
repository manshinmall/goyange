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
	if (product_form.color_code.value == "null"){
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
          <img src="img/ganyi.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style="margin:0px">
            <input type=hidden name=design value='무료'>
            <input type=hidden name=product_num value='1'>   
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=620 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <b>영수증/양식지(NCR)</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>
      
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
       <td bgcolor="ffffff" style="padding-left:5px">
							<select name="kind_code" onChange="javascript:size_change();paper_change();color_change();qty_change();CostChange();chImg();cm();">
          		  <option value="null" selected>:::::선택하세요:::::</option>
          			<option value="간이">간이영수증</option>
      	    		<option value="NCR">NCR지</option>
<script>
 function chImg(){
  if(document.product_form.kind_code.value == "간이") {document.images.img.src = "img/ganyi.gif" ; }
  else if(document.product_form.kind_code.value == "NCR") {document.images.img.src = "img/ncr.gif" ; }
  }
</script>
						  </select>       

      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>사이즈</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="size_code" onChange="javascript:paper_change();color_change();qty_change();CostChange();cm();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function size_change(){													  
														   if(document.product_form.kind_code.value == "간이"){
															  document.product_form.size_code.options[0].value = "48절";		document.product_form.size_code.options[0].text  = "48절";
															  document.product_form.size_code.options[1].value = "null";		document.product_form.size_code.options[1].text  = "------";
															  document.product_form.size_code.options[2].value = "null";		document.product_form.size_code.options[2].text  = "------";
															  document.product_form.size_code.options[3].value = "null";		document.product_form.size_code.options[3].text  = "------";
															  document.product_form.size_code.options[4].value = "null";		document.product_form.size_code.options[4].text  = "------";
															  document.product_form.size_code.value = "48절"
														   }
														   else if(document.product_form.kind_code.value == "NCR"){
															  document.product_form.size_code.options[0].value = "48절";		document.product_form.size_code.options[0].text  = "48절";
															  document.product_form.size_code.options[1].value = "32절";		document.product_form.size_code.options[1].text  = "32절";
															  document.product_form.size_code.options[2].value = "16절";		document.product_form.size_code.options[2].text  = "16절";
															  document.product_form.size_code.options[3].value = "A5";		  document.product_form.size_code.options[3].text  = "A5";
															  document.product_form.size_code.options[4].value = "A4";		  document.product_form.size_code.options[4].text  = "A4";
															  document.product_form.size_code.value = "48절"
														   }
													   }
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  </select>


      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>인쇄장수</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="paper_code" onChange="javascript:color_change();qty_change();CostChange();cm();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function paper_change(){													  
														   if(document.product_form.kind_code.value == "간이"){
															  document.product_form.paper_code.options[0].value = "70모조";		document.product_form.paper_code.options[0].text  = "70모조";
															  document.product_form.paper_code.options[1].value = "null";		  document.product_form.paper_code.options[1].text  = "------";
															  document.product_form.paper_code.value = "70모조"
														   }
														   else if(document.product_form.kind_code.value == "NCR"){
															  document.product_form.paper_code.options[0].value = "2매1조";		document.product_form.paper_code.options[0].text  = "2매 1조";
															  document.product_form.paper_code.options[1].value = "3매1조";		document.product_form.paper_code.options[1].text  = "3매 1조";
															  document.product_form.paper_code.value = "2매1조"
														   }
													   }
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  </select>
        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>색상</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="color_code" onChange="javascript:qty_change();CostChange();cm();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function color_change(){
                             if(document.product_form.kind_code.value == "간이" || document.product_form.kind_code.value == "NCR"){
															  document.product_form.color_code.options[0].value = "흑백";		document.product_form.color_code.options[0].text  = "흑백인쇄(1도)";
															  document.product_form.color_code.options[1].value = "2도인쇄";		document.product_form.color_code.options[1].text  = "2도인쇄";
															  document.product_form.color_code.value = "흑백"
                              } // 간이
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
														if (document.product_form.size_code.value == "48절")
														 {
															  document.product_form.qty_code.options[0].value	= "50";			  document.product_form.qty_code.options[0].text	= "50";
															  document.product_form.qty_code.options[1].value	= "100";			document.product_form.qty_code.options[1].text	= "100";
															  document.product_form.qty_code.options[2].value	= "150";			document.product_form.qty_code.options[2].text	= "150";
															  document.product_form.qty_code.options[3].value	= "200";			document.product_form.qty_code.options[3].text	= "200";
															  document.product_form.qty_code.options[4].value	= "250";			document.product_form.qty_code.options[4].text	= "250";
															  document.product_form.qty_code.options[5].value	= "300";			document.product_form.qty_code.options[5].text	= "300";
															  document.product_form.qty_code.options[6].value	= "null";			document.product_form.qty_code.options[6].text	= "------";
															  document.product_form.qty_code.options[7].value	= "null";			document.product_form.qty_code.options[7].text	= "------";
															  document.product_form.qty_code.options[8].value	= "null";			document.product_form.qty_code.options[8].text	= "------";
															  document.product_form.qty_code.options[9].value	= "null";		  document.product_form.qty_code.options[9].text	= "------";
															  document.product_form.qty_code.value = "50"
 													    }
														else if (document.product_form.size_code.value == "A4" || document.product_form.size_code.value == "16절")
														 {
															  document.product_form.qty_code.options[0].value	= "10";			document.product_form.qty_code.options[0].text	= "10";
															  document.product_form.qty_code.options[1].value	= "20";			document.product_form.qty_code.options[1].text	= "20";
															  document.product_form.qty_code.options[2].value	= "30";			document.product_form.qty_code.options[2].text	= "30";
															  document.product_form.qty_code.options[3].value	= "40";			document.product_form.qty_code.options[3].text	= "40";
															  document.product_form.qty_code.options[4].value	= "50";			document.product_form.qty_code.options[4].text	= "50";
															  document.product_form.qty_code.options[5].value	= "60";			document.product_form.qty_code.options[5].text	= "60";
															  document.product_form.qty_code.options[6].value	= "70";			document.product_form.qty_code.options[6].text	= "70";
															  document.product_form.qty_code.options[7].value	= "80";			document.product_form.qty_code.options[7].text	= "80";
															  document.product_form.qty_code.options[8].value	= "90";			document.product_form.qty_code.options[8].text	= "90";
															  document.product_form.qty_code.options[9].value	= "100";		document.product_form.qty_code.options[9].text	= "100";
															  document.product_form.qty_code.value = "10"
 													    }
														else if (document.product_form.size_code.value == "A5" || document.product_form.size_code.value == "32절")
														 {
															  document.product_form.qty_code.options[0].value	= "20";			document.product_form.qty_code.options[0].text	= "20";
															  document.product_form.qty_code.options[1].value	= "40";			document.product_form.qty_code.options[1].text	= "40";
															  document.product_form.qty_code.options[2].value	= "60";			document.product_form.qty_code.options[2].text	= "60";
															  document.product_form.qty_code.options[3].value	= "80";			document.product_form.qty_code.options[3].text	= "80";
															  document.product_form.qty_code.options[4].value	= "100";		document.product_form.qty_code.options[4].text	= "100";
															  document.product_form.qty_code.options[5].value	= "120";		document.product_form.qty_code.options[5].text	= "120";
															  document.product_form.qty_code.options[6].value	= "140";		document.product_form.qty_code.options[6].text	= "140";
															  document.product_form.qty_code.options[7].value	= "160";		document.product_form.qty_code.options[7].text	= "160";
															  document.product_form.qty_code.options[8].value	= "180";		document.product_form.qty_code.options[8].text	= "180";
															  document.product_form.qty_code.options[9].value	= "200";		document.product_form.qty_code.options[9].text	= "200";
															  document.product_form.qty_code.value = "20"
 													    }
													   } //
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
													</select> 권 (1권=100매철)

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
  var temp=Math.round(tmp/1000)*1000;
  document.product_form.price.value=String(temp).comma();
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

</FORM></div>



<br><br>

<? include "select_estimate_ask_img.php";?>
<br>
<? include "sample.php"; ?>
<br>

<!----- 간편주문스크립트
<table width="650" style="border:5px solid #009900" cellspacing="1" cellpadding="1" onMouseOver="this.style.backgroundColor=''" onMouseOut="this.style.backgroundColor='#EEF6DD'">
  <tr><td height="5"></td></tr>
  <tr><td align="center"><INPUT TYPE="button" VALUE="간편 견적 문의" style="font-weight:bold; color:white; font-size:14px; width:190px;height:35px;border:4px solid #66CC33;background-color:#336600;"></td></tr>
  <tr><td height="5"></td></tr>
  <tr><td>

<div class="m-panel-box"><h3>간편 견적 문의</h3><FORM class="m-est" name=frm action='estimate_post.php?cata=ncr' method='post' onsubmit="return kim();" onKeyUp="highlight(event)" onClick="highlight(event)">
 <input type="hidden" name="name" value="NCR">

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
      <td colspan="3"><textarea class="input_login" name=memo cols=63 rows=3 style="border:1px solid #c8c8c8;" onfocus="textDelete();">문의내용을 적어주시면 이메일(또는 핸드폰문자)로 빠른 답변드리겠습니다.</textarea>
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
  size_code	= document.product_form.size_code.value;
  paper_code	= document.product_form.paper_code.value;
  color_code	= document.product_form.color_code.value;
  qty_code	= document.product_form.qty_code.value;
  $change = 0 ;

 if(kind_code == "간이"){ 
  if(size_code == "48절"){ 
		if(color_code == "흑백"){
		   if(qty_code == 50){document.product_form.price.value = 54000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 81600+$change}
		   else if(qty_code == 150){document.product_form.price.value = 96100+$change}
		   else if(qty_code == 200){document.product_form.price.value = 117000+$change}
		   else if(qty_code == 250){document.product_form.price.value = 148500+$change}
		   else if(qty_code == 300){document.product_form.price.value = 171000+$change}
	    } 
		else if(color_code == "2도인쇄"){
		   if(qty_code == 50){document.product_form.price.value = 72000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 99000+$change}
		   else if(qty_code == 150){document.product_form.price.value = 123000+$change}
		   else if(qty_code == 200){document.product_form.price.value = 144000+$change}
		   else if(qty_code == 250){document.product_form.price.value = 183000+$change}
		   else if(qty_code == 300){document.product_form.price.value = 204000+$change}
	    }
		} // 48절
  } // 간이

 if(kind_code == "NCR"){
  if(size_code == "16절"){
  	if(paper_code == "2매1조"){
		if(color_code == "흑백"){
		   if(qty_code == 10){document.product_form.price.value = 54000+$change}
		   else if(qty_code == 20){document.product_form.price.value = 70000+$change}
		   else if(qty_code == 30){document.product_form.price.value = 88000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 119000+$change}
		   else if(qty_code == 50){document.product_form.price.value = 138000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 156000+$change}
		   else if(qty_code == 70){document.product_form.price.value = 174000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 220000+$change}
		   else if(qty_code == 90){document.product_form.price.value = 241000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 259000+$change}
	    } 
		else if(color_code == "2도인쇄"){
		   if(qty_code == 10){document.product_form.price.value = 68000+$change}
		   else if(qty_code == 20){document.product_form.price.value = 86000+$change}
		   else if(qty_code == 30){document.product_form.price.value = 104000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 133000+$change}
		   else if(qty_code == 50){document.product_form.price.value = 154000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 172000+$change}
		   else if(qty_code == 70){document.product_form.price.value = 190000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 236000+$change}
		   else if(qty_code == 90){document.product_form.price.value = 255000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 273000+$change}
	    }
     } // 2매1조

  	else if(paper_code == "3매1조"){
		if(color_code == "흑백"){
		   if(qty_code == 10){document.product_form.price.value = 60000+$change}
		   else if(qty_code == 20){document.product_form.price.value = 86000+$change}
		   else if(qty_code == 30){document.product_form.price.value = 112000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 154000+$change}
		   else if(qty_code == 50){document.product_form.price.value = 182000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 208000+$change}
		   else if(qty_code == 70){document.product_form.price.value = 232000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 290000+$change}
		   else if(qty_code == 90){document.product_form.price.value = 318000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 344000+$change}
	    } 
		else if(color_code == "2도인쇄"){
		   if(qty_code == 10){document.product_form.price.value = 76000+$change}
		   else if(qty_code == 20){document.product_form.price.value = 102000+$change}
		   else if(qty_code == 30){document.product_form.price.value = 128000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 168000+$change}
		   else if(qty_code == 50){document.product_form.price.value = 196000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 222000+$change}
		   else if(qty_code == 70){document.product_form.price.value = 248000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 306000+$change}
		   else if(qty_code == 90){document.product_form.price.value = 334000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 352000+$change}
	    }
     } // 2매1조
		} // 48절


  else if(size_code == "32절"){
  	if(paper_code == "2매1조"){
		if(color_code == "흑백"){
		   if(qty_code == 20){document.product_form.price.value = 54000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 70000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 88000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 119000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 138000+$change}
		   else if(qty_code == 120){document.product_form.price.value = 156000+$change}
		   else if(qty_code == 140){document.product_form.price.value = 174000+$change}
		   else if(qty_code == 160){document.product_form.price.value = 220000+$change}
		   else if(qty_code == 180){document.product_form.price.value = 241000+$change}
		   else if(qty_code == 200){document.product_form.price.value = 259000+$change}
	    } 
		else if(color_code == "2도인쇄"){
		   if(qty_code == 20){document.product_form.price.value = 68000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 86000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 104000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 133000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 154000+$change}
		   else if(qty_code == 120){document.product_form.price.value = 172000+$change}
		   else if(qty_code == 140){document.product_form.price.value = 190000+$change}
		   else if(qty_code == 160){document.product_form.price.value = 236000+$change}
		   else if(qty_code == 180){document.product_form.price.value = 255000+$change}
		   else if(qty_code == 200){document.product_form.price.value = 273000+$change}
	    }
     } // 2매1조

  	else if(paper_code == "3매1조"){
		if(color_code == "흑백"){
		   if(qty_code == 20){document.product_form.price.value = 60000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 86000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 112000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 154000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 182000+$change}
		   else if(qty_code == 120){document.product_form.price.value = 208000+$change}
		   else if(qty_code == 140){document.product_form.price.value = 232000+$change}
		   else if(qty_code == 160){document.product_form.price.value = 290000+$change}
		   else if(qty_code == 180){document.product_form.price.value = 318000+$change}
		   else if(qty_code == 200){document.product_form.price.value = 344000+$change}
	    } 
		else if(color_code == "2도인쇄"){
		   if(qty_code == 20){document.product_form.price.value = 76000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 102000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 128000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 168000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 196000+$change}
		   else if(qty_code == 120){document.product_form.price.value = 222000+$change}
		   else if(qty_code == 140){document.product_form.price.value = 248000+$change}
		   else if(qty_code == 160){document.product_form.price.value = 306000+$change}
		   else if(qty_code == 180){document.product_form.price.value = 334000+$change}
		   else if(qty_code == 200){document.product_form.price.value = 352000+$change}
	    }
     } // 2매1조
		} // 32절


  else if(size_code == "A4"){
  	if(paper_code == "2매1조"){
		if(color_code == "흑백"){
		   if(qty_code == 10){document.product_form.price.value = 63000+$change}
		   else if(qty_code == 20){document.product_form.price.value = 91000+$change}
		   else if(qty_code == 30){document.product_form.price.value = 118000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 159000+$change}
		   else if(qty_code == 50){document.product_form.price.value = 172000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 217000+$change}
		   else if(qty_code == 70){document.product_form.price.value = 245000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 300000+$change}
		   else if(qty_code == 90){document.product_form.price.value = 330000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 358000+$change}
	    } 
		else if(color_code == "2도인쇄"){
		   if(qty_code == 10){document.product_form.price.value = 81000+$change}
		   else if(qty_code == 20){document.product_form.price.value = 120000+$change}
		   else if(qty_code == 30){document.product_form.price.value = 134000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 173000+$change}
		   else if(qty_code == 50){document.product_form.price.value = 188000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 232000+$change}
		   else if(qty_code == 70){document.product_form.price.value = 261000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 316000+$change}
		   else if(qty_code == 90){document.product_form.price.value = 345000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 374000+$change}
	    }
     } // 2매1조

  	else if(paper_code == "3매1조"){
		if(color_code == "흑백"){
		   if(qty_code == 10){document.product_form.price.value = 81000+$change}
		   else if(qty_code == 20){document.product_form.price.value = 123000+$change}
		   else if(qty_code == 30){document.product_form.price.value = 163000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 223000+$change}
		   else if(qty_code == 50){document.product_form.price.value = 239000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 308000+$change}
		   else if(qty_code == 70){document.product_form.price.value = 352000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 426000+$change}
		   else if(qty_code == 90){document.product_form.price.value = 471000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 513000+$change}
	    } 
		else if(color_code == "2도인쇄"){
		   if(qty_code == 10){document.product_form.price.value = 97000+$change}
		   else if(qty_code == 20){document.product_form.price.value = 139000+$change}
		   else if(qty_code == 30){document.product_form.price.value = 179000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 239000+$change}
		   else if(qty_code == 50){document.product_form.price.value = 254000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 324000+$change}
		   else if(qty_code == 70){document.product_form.price.value = 366000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 442000+$change}
		   else if(qty_code == 90){document.product_form.price.value = 487000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 529000+$change}
	    }
     } // 2매1조
		} // A4


  else if(size_code == "A5"){
  	if(paper_code == "2매1조"){
		if(color_code == "흑백"){
		   if(qty_code == 20){document.product_form.price.value = 63000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 91000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 118000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 159000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 172000+$change}
		   else if(qty_code == 120){document.product_form.price.value = 217000+$change}
		   else if(qty_code == 140){document.product_form.price.value = 245000+$change}
		   else if(qty_code == 160){document.product_form.price.value = 300000+$change}
		   else if(qty_code == 180){document.product_form.price.value = 330000+$change}
		   else if(qty_code == 200){document.product_form.price.value = 358000+$change}
	    } 
		else if(color_code == "2도인쇄"){
		   if(qty_code == 20){document.product_form.price.value = 81000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 120000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 134000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 173000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 188000+$change}
		   else if(qty_code == 120){document.product_form.price.value = 232000+$change}
		   else if(qty_code == 140){document.product_form.price.value = 261000+$change}
		   else if(qty_code == 160){document.product_form.price.value = 316000+$change}
		   else if(qty_code == 180){document.product_form.price.value = 345000+$change}
		   else if(qty_code == 200){document.product_form.price.value = 374000+$change}
	    }
     } // 2매1조

  	else if(paper_code == "3매1조"){
		if(color_code == "흑백"){
		   if(qty_code == 20){document.product_form.price.value = 81000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 123000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 163000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 223000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 239000+$change}
		   else if(qty_code == 120){document.product_form.price.value = 308000+$change}
		   else if(qty_code == 140){document.product_form.price.value = 362000+$change}
		   else if(qty_code == 160){document.product_form.price.value = 426000+$change}
		   else if(qty_code == 180){document.product_form.price.value = 471000+$change}
		   else if(qty_code == 200){document.product_form.price.value = 513000+$change}
	    } 
		else if(color_code == "2도인쇄"){
		   if(qty_code == 20){document.product_form.price.value = 97000+$change}
		   else if(qty_code == 40){document.product_form.price.value = 139000+$change}
		   else if(qty_code == 60){document.product_form.price.value = 179000+$change}
		   else if(qty_code == 80){document.product_form.price.value = 239000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 254000+$change}
		   else if(qty_code == 120){document.product_form.price.value = 324000+$change}
		   else if(qty_code == 140){document.product_form.price.value = 386000+$change}
		   else if(qty_code == 160){document.product_form.price.value = 442000+$change}
		   else if(qty_code == 180){document.product_form.price.value = 487000+$change}
		   else if(qty_code == 200){document.product_form.price.value = 529000+$change}
	    }
     } // 2매1조
		} // A5

  else if(size_code == "48절"){
  	if(paper_code == "2매1조"){
		if(color_code == "흑백"){
		   if(qty_code == 50){document.product_form.price.value = 68000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 94000+$change}
		   else if(qty_code == 150){document.product_form.price.value = 120000+$change}
		   else if(qty_code == 200){document.product_form.price.value = 146000+$change}
		   else if(qty_code == 250){document.product_form.price.value = 191000+$change}
		   else if(qty_code == 300){document.product_form.price.value = 217000+$change}
		   else if(qty_code == 350){document.product_form.price.value = 243000+$change}
		   else if(qty_code == 400){document.product_form.price.value = 271000+$change}
		   else if(qty_code == 450){document.product_form.price.value = 297000+$change}
		   else if(qty_code == 500){document.product_form.price.value = 323000+$change}
	    } 
		else if(color_code == "2도인쇄"){
		   if(qty_code == 50){document.product_form.price.value = 86000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 112000+$change}
		   else if(qty_code == 150){document.product_form.price.value = 138000+$change}
		   else if(qty_code == 200){document.product_form.price.value = 165000+$change}
		   else if(qty_code == 250){document.product_form.price.value = 209000+$change}
		   else if(qty_code == 300){document.product_form.price.value = 235000+$change}
		   else if(qty_code == 350){document.product_form.price.value = 262000+$change}
		   else if(qty_code == 400){document.product_form.price.value = 288000+$change}
		   else if(qty_code == 450){document.product_form.price.value = 314000+$change}
		   else if(qty_code == 500){document.product_form.price.value = 340000+$change}
	    }
     } // 2매1조

  	else if(paper_code == "3매1조"){
		if(color_code == "흑백"){
		   if(qty_code == 50){document.product_form.price.value = 82000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 123000+$change}
		   else if(qty_code == 150){document.product_form.price.value = 163000+$change}
		   else if(qty_code == 200){document.product_form.price.value = 204000+$change}
		   else if(qty_code == 250){document.product_form.price.value = 270000+$change}
		   else if(qty_code == 300){document.product_form.price.value = 310000+$change}
		   else if(qty_code == 350){document.product_form.price.value = 352000+$change}
		   else if(qty_code == 400){document.product_form.price.value = 392000+$change}
		   else if(qty_code == 450){document.product_form.price.value = 433000+$change}
		   else if(qty_code == 500){document.product_form.price.value = 473000+$change}
	    } 
		else if(color_code == "2도인쇄"){
		   if(qty_code == 50){document.product_form.price.value = 100000+$change}
		   else if(qty_code == 100){document.product_form.price.value = 140000+$change}
		   else if(qty_code == 150){document.product_form.price.value = 181000+$change}
		   else if(qty_code == 200){document.product_form.price.value = 221000+$change}
		   else if(qty_code == 250){document.product_form.price.value = 289000+$change}
		   else if(qty_code == 300){document.product_form.price.value = 329000+$change}
		   else if(qty_code == 350){document.product_form.price.value = 370000+$change}
		   else if(qty_code == 400){document.product_form.price.value = 410000+$change}
		   else if(qty_code == 450){document.product_form.price.value = 450000+$change}
		   else if(qty_code == 500){document.product_form.price.value = 491000+$change}
	    }
     } // 2매1조
		} // 48절

  } // NCR
 } // function
//-->
</SCRIPT>

<? include_once "footer.php";?>
