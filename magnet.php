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
	if (product_form.kind_code.value == "null"){ 
	  alert ("제품분류를 선택하세요.") ;
	  product_form.kind_code.focus () ;
	  return false;
	}
	if (product_form.size_code.value == "null"){ 
	  alert ("사이즈를 선택하세요.") ;
	  product_form.size_code.focus () ;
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

           <Td align=center valign=top>

<!--- 내용시작 ------->

     <table border=0 width=655 valign=top cellpadding=0 cellspacing=0>
       <TR><TD background="img/up.gif" width=655 height=36></TR>
       <TR><TD background="img/mu_middle.gif" align=center>
          <img src="img/magnet.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>
     
<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
       <input type=hidden name=product_num value='1'>
       <input type=hidden name=paper_code value='아트지'>
       <input type=hidden name=color_code value='단면'>
       <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=600 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <b>자석스티커</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>
      
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
       <td bgcolor="ffffff" style="padding-left:5px">
							<select name="kind_code" onChange="javascript:size_change();qty_change();CostChange();chImg();cm();">
                 <option value='null'>::::선택하세요::::</option>
                 <option value='종이자석'>종이자석(부분자석)</option>
                 <option value='자석 Sticker'>자석스티커(전체자석)</option>
<script>
 function chImg(){
  if(document.product_form.kind_code.value == "종이자석") {document.images.img.src = "img/magnet.gif" ; }
  else if(document.product_form.kind_code.value == "자석 Sticker") {document.images.img.src = "img/magnet_sticker.gif" ; }
  }
</script>
						  </select>

        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>사이즈</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="size_code" onChange="javascript:qty_change();CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function size_change() {
														if (document.product_form.kind_code.value == "종이자석")
														 {
															  document.product_form.size_code.options[0].value	= "90x70";			document.product_form.size_code.options[0].text	= "90x70mm";
															  document.product_form.size_code.options[1].value	= "90x80";			document.product_form.size_code.options[1].text	= "90x80mm";
															  document.product_form.size_code.options[2].value	= "90x90";			document.product_form.size_code.options[2].text	= "90x90mm";
															  document.product_form.size_code.options[3].value	= "90x100";			document.product_form.size_code.options[3].text	= "90x100mm";
															  document.product_form.size_code.options[4].value	= "90x110";			document.product_form.size_code.options[4].text	= "90x110mm";
															  document.product_form.size_code.options[5].value	= "90x120";			document.product_form.size_code.options[5].text	= "90x120mm";
															  document.product_form.size_code.options[6].value	= "90x130";			document.product_form.size_code.options[6].text	= "90x130mm";
															  document.product_form.size_code.value = "90x70"
                             }
														else if (document.product_form.kind_code.value == "자석 Sticker")
														 {
															  document.product_form.size_code.options[0].value	= "55x38";			document.product_form.size_code.options[0].text	= "55x38mm";
															  document.product_form.size_code.options[1].value	= "60x40";			document.product_form.size_code.options[1].text	= "60x40mm";
															  document.product_form.size_code.options[2].value	= "65x45";			document.product_form.size_code.options[2].text	= "65x45mm";
															  document.product_form.size_code.options[3].value	= "80x55";			document.product_form.size_code.options[3].text	= "80x55mm";
															  document.product_form.size_code.options[4].value	= "90x65";			document.product_form.size_code.options[4].text	= "90x65mm";
															  document.product_form.size_code.options[5].value	= "45x45";			document.product_form.size_code.options[5].text	= "45x45mm";
															  document.product_form.size_code.options[6].value	= "50x50";			document.product_form.size_code.options[6].text	= "50x50mm";
															  document.product_form.size_code.options[7].value	= "55x55";			document.product_form.size_code.options[7].text	= "55x55mm";
															  document.product_form.size_code.options[8].value	= "65x65";			document.product_form.size_code.options[8].text	= "65x65mm";
															  document.product_form.size_code.options[9].value	= "75x75";			document.product_form.size_code.options[9].text	= "75x75mm";
															  document.product_form.size_code.options[10].value	= "90x90";			document.product_form.size_code.options[10].text	= "90x90mm";
															  document.product_form.size_code.value = "55x38"
                             }
                            } // end
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	        <option value="0">-------------</option>	  <option value="0">-------------</option>
													  <option value="0">-------------</option>	        <option value="0">-------------</option>	  <option value="0">-------------</option>
													  <option value="0">-------------</option>	        <option value="0">-------------</option>	  <option value="0">-------------</option>
													  <option value="0">-------------</option>	        <option value="0">-------------</option>	  <option value="0">-------------</option>
						  </select>
        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>기타</td>
           <td bgcolor="ffffff" style="padding-left:5px">
               <input type=hidden name=design value='무료'><b>모양비무료</b>
         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>주문수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="qty_code" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change() {
														if (document.product_form.kind_code.value == "종이자석")
														 {
															  document.product_form.qty_code.options[0].value	= "5000";			document.product_form.qty_code.options[0].text	= "5000";
															  document.product_form.qty_code.options[1].value	= "10000";		document.product_form.qty_code.options[1].text	= "10000";
															  document.product_form.qty_code.options[2].value	= "20000";		document.product_form.qty_code.options[2].text	= "20000";
															  document.product_form.qty_code.options[3].value	= "----";			document.product_form.qty_code.options[3].text	= "-------------";
															  document.product_form.qty_code.options[4].value	= "----";			document.product_form.qty_code.options[4].text	= "-------------";
															  document.product_form.qty_code.options[5].value	= "----";		  document.product_form.qty_code.options[5].text	= "-------------";
															  document.product_form.qty_code.options[6].value	= "----";		  document.product_form.qty_code.options[6].text	= "-------------";
															  document.product_form.qty_code.value = "5000"
                             }
														else if (document.product_form.kind_code.value == "자석 Sticker")
														 {
															  document.product_form.qty_code.options[0].value	= "1000";			document.product_form.qty_code.options[0].text	= "1000";
															  document.product_form.qty_code.options[1].value	= "2000";			document.product_form.qty_code.options[1].text	= "2000";
															  document.product_form.qty_code.options[2].value	= "3000";			document.product_form.qty_code.options[2].text	= "3000";
															  document.product_form.qty_code.options[3].value	= "4000";			document.product_form.qty_code.options[3].text	= "4000";
															  document.product_form.qty_code.options[4].value	= "5000";			document.product_form.qty_code.options[4].text	= "5000";
															  document.product_form.qty_code.options[5].value	= "10000";		document.product_form.qty_code.options[5].text	= "10000";
															  document.product_form.qty_code.options[6].value	= "20000";		document.product_form.qty_code.options[6].text	= "20000";
															  document.product_form.qty_code.value = "1000"
                             }
                            } // end
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	        <option value="0">-------------</option>	  <option value="0">-------------</option>
													  <option value="0">-------------</option>	        <option value="0">-------------</option>	  <option value="0">-------------</option>
													  <option value="0">-------------</option>
						   </select> 개

        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>가격
           <td bgcolor="ffffff" style="padding-left:5px"> 
               <input type="text" name="price" value="0" size='7' readonly class='box1' style="border:0; font-weight:bold; color:green; cursor:pointer;">원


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

<? include "sample.php"; ?>

<br><br>
<? include "select_estimate_ask_img.php";?>

<!-------- 간편문의 내용
<br><br>
<table width="650" style="border:5px solid #009900" cellspacing="1" cellpadding="1" onMouseOver="this.style.backgroundColor=''" onMouseOut="this.style.backgroundColor='#EEF6DD'">
  <tr><td height="5"></td></tr>
  <tr><td align="center"><INPUT TYPE="button" VALUE="간편 견적 문의" style="font-weight:bold; color:white; font-size:14px; width:190px;height:35px;border:4px solid #66CC33;background-color:#336600;"></td></tr>
  <tr><td height="5"></td></tr>
  <tr><td>

<div class="m-panel-box"><h3>간편 견적 문의</h3><FORM class="m-est" name=frm action='estimate_post.php?cata=magnet' method='post' onsubmit="return kim();" onKeyUp="highlight(event)" onClick="highlight(event)">
 <input type="hidden" name="name" value="자석스티커">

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
  qty_code	= document.product_form.qty_code.value;

 if(kind_code == "null") { document.product_form.price.value = 0 }

 if(kind_code == "종이자석") {
  if(size_code == "90x70"){
     if(qty_code == 5000){document.product_form.price.value = 60000}
     else if(qty_code == 10000){document.product_form.price.value = 100000}
     else if(qty_code == 20000){document.product_form.price.value = 180000}
     }
  else if(size_code == "90x80"){
     if(qty_code == 5000){document.product_form.price.value = 65000}
     else if(qty_code == 10000){document.product_form.price.value = 110000}
     else if(qty_code == 20000){document.product_form.price.value = 200000}
     }
  else if(size_code == "90x90"){
     if(qty_code == 5000){document.product_form.price.value = 70000}
     else if(qty_code == 10000){document.product_form.price.value = 120000}
     else if(qty_code == 20000){document.product_form.price.value = 220000}
     }
  else if(size_code == "90x100"){
     if(qty_code == 5000){document.product_form.price.value = 75000}
     else if(qty_code == 10000){document.product_form.price.value = 130000}
     else if(qty_code == 20000){document.product_form.price.value = 240000}
     }
  else if(size_code == "90x110"){
     if(qty_code == 5000){document.product_form.price.value = 80000}
     else if(qty_code == 10000){document.product_form.price.value = 140000}
     else if(qty_code == 20000){document.product_form.price.value = 260000}
     }
  else if(size_code == "90x120"){
     if(qty_code == 5000){document.product_form.price.value = 85000}
     else if(qty_code == 10000){document.product_form.price.value = 150000}
     else if(qty_code == 20000){document.product_form.price.value = 280000}
     }
  else if(size_code == "90x130"){
     if(qty_code == 5000){document.product_form.price.value = 90000}
     else if(qty_code == 10000){document.product_form.price.value = 160000}
     else if(qty_code == 20000){document.product_form.price.value = 300000}
     }
 } //종이자석


 if(kind_code == "자석 Sticker") {
  if(size_code == "55x38" || size_code == "45x45"){ // 15원 14원
     if(qty_code == 1000){document.product_form.price.value = 35000}
     else if(qty_code == 2000){document.product_form.price.value = 50000}
     else if(qty_code == 3000){document.product_form.price.value = 65000}
     else if(qty_code == 4000){document.product_form.price.value = 80000}
     else if(qty_code == 5000){document.product_form.price.value = 95000}
     else if(qty_code == 10000){document.product_form.price.value = 175000}
     else if(qty_code == 20000){document.product_form.price.value = 320000}
     }
  else if(size_code == "60x40" || size_code == "50x50"){ // 17원 16원
     if(qty_code == 1000){document.product_form.price.value = 37000}
     else if(qty_code == 2000){document.product_form.price.value = 54000}
     else if(qty_code == 3000){document.product_form.price.value = 71000}
     else if(qty_code == 4000){document.product_form.price.value = 88000}
     else if(qty_code == 5000){document.product_form.price.value = 105000}
     else if(qty_code == 10000){document.product_form.price.value = 190000}
     else if(qty_code == 20000){document.product_form.price.value = 360000}
     }
  else if(size_code == "65x45" || size_code == "55x55"){ // 21원 20원
     if(qty_code == 1000){document.product_form.price.value = 41000}
     else if(qty_code == 2000){document.product_form.price.value = 62000}
     else if(qty_code == 3000){document.product_form.price.value = 83000}
     else if(qty_code == 4000){document.product_form.price.value = 104000}
     else if(qty_code == 5000){document.product_form.price.value = 125000}
     else if(qty_code == 10000){document.product_form.price.value = 240000}
     else if(qty_code == 20000){document.product_form.price.value = 440000}
     }
  else if(size_code == "80x55" || size_code == "65x65"){ // 35원 34원
     if(qty_code == 1000){document.product_form.price.value = 55000}
     else if(qty_code == 2000){document.product_form.price.value = 90000}
     else if(qty_code == 3000){document.product_form.price.value = 125000}
     else if(qty_code == 4000){document.product_form.price.value = 160000}
     else if(qty_code == 5000){document.product_form.price.value = 195000}
     else if(qty_code == 10000){document.product_form.price.value = 370000}
     else if(qty_code == 20000){document.product_form.price.value = 720000}
     }
  else if(size_code == "90x65" || size_code == "75x75"){ // 45원 44원
     if(qty_code == 1000){document.product_form.price.value = 65000}
     else if(qty_code == 2000){document.product_form.price.value = 110000}
     else if(qty_code == 3000){document.product_form.price.value = 155000}
     else if(qty_code == 4000){document.product_form.price.value = 200000}
     else if(qty_code == 5000){document.product_form.price.value = 245000}
     else if(qty_code == 10000){document.product_form.price.value = 470000}
     else if(qty_code == 20000){document.product_form.price.value = 920000}
     }
  else if(size_code == "90x90"){ // 85원 80원 + 25000원
     if(qty_code == 1000){document.product_form.price.value = 110000}
     else if(qty_code == 2000){document.product_form.price.value = 195000}
     else if(qty_code == 3000){document.product_form.price.value = 280000}
     else if(qty_code == 4000){document.product_form.price.value = 365000}
     else if(qty_code == 5000){document.product_form.price.value = 450000}
     else if(qty_code == 10000){document.product_form.price.value = 830000}
     else if(qty_code == 20000){document.product_form.price.value = 1640000}
     }
 } // 자석 Sticker

} // function

//-->
</SCRIPT>

<? include_once "footer.php";?>