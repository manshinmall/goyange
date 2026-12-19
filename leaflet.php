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
	else if (product_form.design.value == "null")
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

     <table border=0 width=655 valign=top cellpadding=0 cellspacing=0>
       <TR><TD background="img/up.gif" width=655 height=36></TR>
       <TR><TD background="img/mu_middle.gif" align=center>
          <img src="img/leaflet.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=600 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <a href="leaflet.php"><b>리플렛</b></a></td></tr>
            <input type=hidden name=product_num value='1'>

    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>  
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류
       <td bgcolor="ffffff" style="padding-left:5px"><input type=hidden name=kind_code value='리플렛'><b>리플렛(3단접지물)</b>
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>사이즈</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="size_code" onChange="javascript:paper_change();qty_change();design_change();CostChange();cm();">
          		  <option value="null" selected>:::::선택하세요:::::</option>
          			<option value="A4">A4 (210x297mm)</option>
      	    		<option value="16절">16절 (184x258mm)</option>
						  </select>
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>종이재질</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="paper_code" onChange="javascript:qty_change();design_change();CostChange();cm();">
							    <SCRIPT LANGUAGE="JavaScript">
										  <!--
										  function paper_change(){													  
										   if(document.product_form.size_code.value == "A4" || document.product_form.size_code.value == "16절"){
 				  							  document.product_form.paper_code.options[0].value = "100아트";		document.product_form.paper_code.options[0].text  = "100아트지";
 				  							  document.product_form.paper_code.options[1].value = "120아트";		document.product_form.paper_code.options[1].text  = "120아트지";
 				  							  document.product_form.paper_code.options[2].value = "150아트";		document.product_form.paper_code.options[2].text  = "150아트지";
 				  							  document.product_form.paper_code.options[3].value = "180아트";		document.product_form.paper_code.options[3].text  = "180아트지";
 				  							  document.product_form.paper_code.options[4].value = "200아트";		document.product_form.paper_code.options[4].text  = "200아트지";
												  document.product_form.paper_code.value = "100아트"
										   }
									   }
										  //-->
								  </SCRIPT>
										  <option value="0">-------------</option>   <option value="0">-------------</option>    <option value="0">-------------</option>
										  <option value="0">-------------</option>   <option value="0">-------------</option>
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
														if (document.product_form.paper_code.value == "100아트") {
															  document.product_form.qty_code.options[0].value	= "4000";			  document.product_form.qty_code.options[0].text	= "4000";
															  document.product_form.qty_code.options[1].value	= "8000";			  document.product_form.qty_code.options[1].text	= "8000";
															  document.product_form.qty_code.options[2].value	= "12000";			document.product_form.qty_code.options[2].text	= "12000";
															  document.product_form.qty_code.options[3].value	= "16000";			document.product_form.qty_code.options[3].text	= "16000";
															  document.product_form.qty_code.options[4].value	= "20000";			document.product_form.qty_code.options[4].text	= "20000";
															  document.product_form.qty_code.options[5].value	= "null";			  document.product_form.qty_code.options[5].text	= "------";
															  document.product_form.qty_code.options[6].value	= "null";			  document.product_form.qty_code.options[6].text	= "------";
															  document.product_form.qty_code.options[7].value	= "null";			  document.product_form.qty_code.options[7].text	= "------";
															  document.product_form.qty_code.options[8].value	= "null";			  document.product_form.qty_code.options[8].text	= "------";
															  document.product_form.qty_code.options[9].value	= "null";			  document.product_form.qty_code.options[9].text	= "------";
															  document.product_form.qty_code.options[10].value	= "null";			document.product_form.qty_code.options[10].text	= "------";
															  document.product_form.qty_code.options[11].value	= "null";			document.product_form.qty_code.options[11].text	= "------";
															  document.product_form.qty_code.options[12].value	= "null";			document.product_form.qty_code.options[12].text	= "------";
															  document.product_form.qty_code.options[13].value	= "null";			document.product_form.qty_code.options[13].text	= "------";
															  document.product_form.qty_code.options[14].value	= "null";			document.product_form.qty_code.options[14].text	= "------";
															  document.product_form.qty_code.value = "4000"

 													  } else if (document.product_form.paper_code.value == "120아트" || document.product_form.paper_code.value == "150아트" ||
            													 document.product_form.paper_code.value == "180아트" || document.product_form.paper_code.value == "200아트")
            										{
															  document.product_form.qty_code.options[0].value	= "1000";			  document.product_form.qty_code.options[0].text	= "1000";
															  document.product_form.qty_code.options[1].value	= "2000";			  document.product_form.qty_code.options[1].text	= "2000";
															  document.product_form.qty_code.options[2].value	= "3000";			  document.product_form.qty_code.options[2].text	= "3000";
															  document.product_form.qty_code.options[3].value	= "4000";			  document.product_form.qty_code.options[3].text	= "4000";
															  document.product_form.qty_code.options[4].value	= "5000";			  document.product_form.qty_code.options[4].text	= "5000";
															  document.product_form.qty_code.options[5].value	= "6000";			  document.product_form.qty_code.options[5].text	= "6000";
															  document.product_form.qty_code.options[6].value	= "7000";			  document.product_form.qty_code.options[6].text	= "7000";
															  document.product_form.qty_code.options[7].value	= "8000";			  document.product_form.qty_code.options[7].text	= "8000";
															  document.product_form.qty_code.options[8].value	= "9000";			  document.product_form.qty_code.options[8].text	= "9000";
															  document.product_form.qty_code.options[9].value	= "10000";			  document.product_form.qty_code.options[9].text	= "10000";
															  document.product_form.qty_code.options[10].value	= "11000";			document.product_form.qty_code.options[10].text	= "11000";
															  document.product_form.qty_code.options[11].value	= "12000";			document.product_form.qty_code.options[11].text	= "12000";
															  document.product_form.qty_code.options[12].value	= "13000";			document.product_form.qty_code.options[12].text	= "13000";
															  document.product_form.qty_code.options[13].value	= "14000";			document.product_form.qty_code.options[13].text	= "14000";
															  document.product_form.qty_code.options[14].value	= "15000";			document.product_form.qty_code.options[14].text	= "15000";
															  document.product_form.qty_code.value = "1000"
 													    }
 													   } // A4

														if (document.product_form.size_code.value == "16절")
														 {
														if (document.product_form.paper_code.value == "100아트") {
															  document.product_form.qty_code.options[0].value	= "8000";			  document.product_form.qty_code.options[0].text	= "8000";
															  document.product_form.qty_code.options[1].value	= "16000";			document.product_form.qty_code.options[1].text	= "16000";
															  document.product_form.qty_code.options[2].value	= "24000";			document.product_form.qty_code.options[2].text	= "24000";
															  document.product_form.qty_code.options[3].value	= "32000";			document.product_form.qty_code.options[3].text	= "32000";
															  document.product_form.qty_code.options[4].value	= "40000";			document.product_form.qty_code.options[4].text	= "40000";
															  document.product_form.qty_code.options[5].value	= "null";			  document.product_form.qty_code.options[5].text	= "------";
															  document.product_form.qty_code.options[6].value	= "null";			  document.product_form.qty_code.options[6].text	= "------";
															  document.product_form.qty_code.options[7].value	= "null";			  document.product_form.qty_code.options[7].text	= "------";
															  document.product_form.qty_code.options[8].value	= "null";			  document.product_form.qty_code.options[8].text	= "------";
															  document.product_form.qty_code.options[9].value	= "null";			  document.product_form.qty_code.options[9].text	= "------";
															  document.product_form.qty_code.options[10].value	= "null";			document.product_form.qty_code.options[10].text	= "------";
															  document.product_form.qty_code.options[11].value	= "null";			document.product_form.qty_code.options[11].text	= "------";
															  document.product_form.qty_code.options[12].value	= "null";			document.product_form.qty_code.options[12].text	= "------";
															  document.product_form.qty_code.options[13].value	= "null";			document.product_form.qty_code.options[13].text	= "------";
															  document.product_form.qty_code.options[14].value	= "null";			document.product_form.qty_code.options[14].text	= "------";
															  document.product_form.qty_code.value = "8000"

 													  } else if (document.product_form.paper_code.value == "120아트" || document.product_form.paper_code.value == "150아트" ||
            													 document.product_form.paper_code.value == "180아트" || document.product_form.paper_code.value == "200아트")
            										{
															  document.product_form.qty_code.options[0].value	= "1000";			  document.product_form.qty_code.options[0].text	= "1000";
															  document.product_form.qty_code.options[1].value	= "2000";			  document.product_form.qty_code.options[1].text	= "2000";
															  document.product_form.qty_code.options[2].value	= "3000";			  document.product_form.qty_code.options[2].text	= "3000";
															  document.product_form.qty_code.options[3].value	= "4000";			  document.product_form.qty_code.options[3].text	= "4000";
															  document.product_form.qty_code.options[4].value	= "5000";			  document.product_form.qty_code.options[4].text	= "5000";
															  document.product_form.qty_code.options[5].value	= "6000";			  document.product_form.qty_code.options[5].text	= "6000";
															  document.product_form.qty_code.options[6].value	= "7000";			  document.product_form.qty_code.options[6].text	= "7000";
															  document.product_form.qty_code.options[7].value	= "8000";			  document.product_form.qty_code.options[7].text	= "8000";
															  document.product_form.qty_code.options[8].value	= "9000";			  document.product_form.qty_code.options[8].text	= "9000";
															  document.product_form.qty_code.options[9].value	= "10000";			  document.product_form.qty_code.options[9].text	= "10000";
															  document.product_form.qty_code.options[10].value	= "11000";			document.product_form.qty_code.options[10].text	= "11000";
															  document.product_form.qty_code.options[11].value	= "12000";			document.product_form.qty_code.options[11].text	= "12000";
															  document.product_form.qty_code.options[12].value	= "13000";			document.product_form.qty_code.options[12].text	= "13000";
															  document.product_form.qty_code.options[13].value	= "14000";			document.product_form.qty_code.options[13].text	= "14000";
															  document.product_form.qty_code.options[14].value	= "15000";			document.product_form.qty_code.options[14].text	= "15000";
															  document.product_form.qty_code.value = "1000"
 													    }
 													   } // 16절

													  } // function
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
													</select> 매

                       <tr> 
                           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>디자인여부 </td>
                           <td bgcolor="ffffff" style="padding-left:5px">
													<select name="design" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function design_change() {
														if (document.product_form.size_code.value == "A4" || document.product_form.size_code.value == "16절")
														 {
															  document.product_form.design.options[0].value	= "디자인의뢰";	  document.product_form.design.options[0].text	= "디자인의뢰";
															  document.product_form.design.options[1].value	= "재주문";			  document.product_form.design.options[1].text	= "재주문";
															  document.product_form.design.value = "디자인의뢰"
                             }
                            } // end
													  //-->
													  </SCRIPT>
													  <option value="null">-------------</option>	  <option value="null">-------------</option>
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

</FORM></div>

<br>
<? include "select_estimate_ask_img.php";?>


<!-------- 간편문의 내용
<br><br>
<table width="650" style="border:5px solid #009900" cellspacing="1" cellpadding="1" onMouseOver="this.style.backgroundColor=''" onMouseOut="this.style.backgroundColor='#EEF6DD'">
  <tr><td height="5"></td></tr>
  <tr><td align="center"><INPUT TYPE="button" VALUE="간편 견적 문의" style="font-weight:bold; color:white; font-size:14px; width:190px;height:35px;border:4px solid #66CC33;background-color:#336600;"></td></tr>
  <tr><td height="5"></td></tr>
  <tr><td>

<div class="m-panel-box"><h3>간편 견적 문의</h3><FORM class="m-est" name=frm action='estimate_post.php?cata=leaflet' method='post' onsubmit="return kim();" onKeyUp="highlight(event)" onClick="highlight(event)">
 <input type="hidden" name="name" value="리플렛">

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
//  subtitle	= document.product_form.product_num.value;   // 건수
  size_code	= document.product_form.size_code.value;
  paper_code	= document.product_form.paper_code.value;
  qty_code	= document.product_form.qty_code.value;
  design	= document.product_form.design.value;
  $cut = 20000 ; // 디자인비공제액
  $change = 80000 ; // 가격변동
  $100 = 0 ;
  $120 = 0 ;
  $150 = 10000 ;
  $180 = 20000 ;
  $200 = 30000 ;

  if(size_code == "A4"){ 
   if(paper_code == "100아트"){
      if(design == "재주문"){
		   if(qty_code == 4000){document.product_form.price.value = 142000-$cut+$change+$100}
		   else if(qty_code == 8000){document.product_form.price.value = 214000-$cut+$change+$100}
		   else if(qty_code == 12000){document.product_form.price.value = 291000-$cut+$change+$100}
		   else if(qty_code == 16000){document.product_form.price.value = 368000-$cut+$change+$100}
		   else if(qty_code == 20000){document.product_form.price.value = 445000-$cut+$change+$100}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 4000){document.product_form.price.value = 142000+$change+$100}
		   else if(qty_code == 8000){document.product_form.price.value = 214000+$change+$100}
		   else if(qty_code == 12000){document.product_form.price.value = 291000+$change+$100}
		   else if(qty_code == 16000){document.product_form.price.value = 368000+$change+$100}
		   else if(qty_code == 20000){document.product_form.price.value = 445000+$change+$100}
     }
   } // 100아트

   else if(paper_code == "120아트"){
      if(design == "재주문"){
		   if(qty_code == 1000){document.product_form.price.value = 234000-$cut+$change+$120}
		   else if(qty_code == 2000){document.product_form.price.value = 249000-$cut+$change+$120}
		   else if(qty_code == 3000){document.product_form.price.value = 279000-$cut+$change+$120}
		   else if(qty_code == 4000){document.product_form.price.value = 299000-$cut+$change+$120}
		   else if(qty_code == 5000){document.product_form.price.value = 380000-$cut+$change+$120}
		   else if(qty_code == 6000){document.product_form.price.value = 401000-$cut+$change+$120}
		   else if(qty_code == 7000){document.product_form.price.value = 420000-$cut+$change+$120}
		   else if(qty_code == 8000){document.product_form.price.value = 440000-$cut+$change+$120}
		   else if(qty_code == 9000){document.product_form.price.value = 528000-$cut+$change+$120}
		   else if(qty_code == 10000){document.product_form.price.value = 548000-$cut+$change+$120}
		   else if(qty_code == 11000){document.product_form.price.value = 568000-$cut+$change+$120}
		   else if(qty_code == 12000){document.product_form.price.value = 588000-$cut+$change+$120}
		   else if(qty_code == 13000){document.product_form.price.value = 634000-$cut+$change+$120}
		   else if(qty_code == 14000){document.product_form.price.value = 654000-$cut+$change+$120}
		   else if(qty_code == 15000){document.product_form.price.value = 674000-$cut+$change+$120}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 1000){document.product_form.price.value = 234000+$change+$120}
		   else if(qty_code == 2000){document.product_form.price.value = 249000+$change+$120}
		   else if(qty_code == 3000){document.product_form.price.value = 279000+$change+$120}
		   else if(qty_code == 4000){document.product_form.price.value = 299000+$change+$120}
		   else if(qty_code == 5000){document.product_form.price.value = 380000+$change+$120}
		   else if(qty_code == 6000){document.product_form.price.value = 401000+$change+$120}
		   else if(qty_code == 7000){document.product_form.price.value = 420000+$change+$120}
		   else if(qty_code == 8000){document.product_form.price.value = 440000+$change+$120}
		   else if(qty_code == 9000){document.product_form.price.value = 528000+$change+$120}
		   else if(qty_code == 10000){document.product_form.price.value = 548000+$change+$120}
		   else if(qty_code == 11000){document.product_form.price.value = 568000+$change+$120}
		   else if(qty_code == 12000){document.product_form.price.value = 588000+$change+$120}
		   else if(qty_code == 13000){document.product_form.price.value = 634000+$change+$120}
		   else if(qty_code == 14000){document.product_form.price.value = 654000+$change+$120}
		   else if(qty_code == 15000){document.product_form.price.value = 674000+$change+$120}
     }
   } // 120아트

   else if(paper_code == "150아트"){
      if(design == "재주문"){
		   if(qty_code == 1000){document.product_form.price.value = 236000-$cut+$change+$150}
		   else if(qty_code == 2000){document.product_form.price.value = 253000-$cut+$change+$150}
		   else if(qty_code == 3000){document.product_form.price.value = 285000-$cut+$change+$150}
		   else if(qty_code == 4000){document.product_form.price.value = 307000-$cut+$change+$150}
		   else if(qty_code == 5000){document.product_form.price.value = 390000-$cut+$change+$150}
		   else if(qty_code == 6000){document.product_form.price.value = 413000-$cut+$change+$150}
		   else if(qty_code == 7000){document.product_form.price.value = 434000-$cut+$change+$150}
		   else if(qty_code == 8000){document.product_form.price.value = 456000-$cut+$change+$150}
		   else if(qty_code == 9000){document.product_form.price.value = 546000-$cut+$change+$150}
		   else if(qty_code == 10000){document.product_form.price.value = 568000-$cut+$change+$150}
		   else if(qty_code == 11000){document.product_form.price.value = 590000-$cut+$change+$150}
		   else if(qty_code == 12000){document.product_form.price.value = 612000-$cut+$change+$150}
		   else if(qty_code == 13000){document.product_form.price.value = 660000-$cut+$change+$150}
		   else if(qty_code == 14000){document.product_form.price.value = 682000-$cut+$change+$150}
		   else if(qty_code == 15000){document.product_form.price.value = 704000-$cut+$change+$150}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 1000){document.product_form.price.value = 236000+$change+$150}
		   else if(qty_code == 2000){document.product_form.price.value = 253000+$change+$150}
		   else if(qty_code == 3000){document.product_form.price.value = 285000+$change+$150}
		   else if(qty_code == 4000){document.product_form.price.value = 307000+$change+$150}
		   else if(qty_code == 5000){document.product_form.price.value = 390000+$change+$150}
		   else if(qty_code == 6000){document.product_form.price.value = 413000+$change+$150}
		   else if(qty_code == 7000){document.product_form.price.value = 434000+$change+$150}
		   else if(qty_code == 8000){document.product_form.price.value = 456000+$change+$150}
		   else if(qty_code == 9000){document.product_form.price.value = 546000+$change+$150}
		   else if(qty_code == 10000){document.product_form.price.value = 568000+$change+$150}
		   else if(qty_code == 11000){document.product_form.price.value = 590000+$change+$150}
		   else if(qty_code == 12000){document.product_form.price.value = 612000+$change+$150}
		   else if(qty_code == 13000){document.product_form.price.value = 660000+$change+$150}
		   else if(qty_code == 14000){document.product_form.price.value = 682000+$change+$150}
		   else if(qty_code == 15000){document.product_form.price.value = 704000+$change+$150}
     }
   } // 150아트

   else if(paper_code == "180아트"){
      if(design == "재주문"){
		   if(qty_code == 1000){document.product_form.price.value = 239000-$cut+$change+$180}
		   else if(qty_code == 2000){document.product_form.price.value = 259000-$cut+$change+$180}
		   else if(qty_code == 3000){document.product_form.price.value = 294000-$cut+$change+$180}
		   else if(qty_code == 4000){document.product_form.price.value = 319000-$cut+$change+$180}
		   else if(qty_code == 5000){document.product_form.price.value = 405000-$cut+$change+$180}
		   else if(qty_code == 6000){document.product_form.price.value = 431000-$cut+$change+$180}
		   else if(qty_code == 7000){document.product_form.price.value = 455000-$cut+$change+$180}
		   else if(qty_code == 8000){document.product_form.price.value = 480000-$cut+$change+$180}
		   else if(qty_code == 9000){document.product_form.price.value = 573000-$cut+$change+$180}
		   else if(qty_code == 10000){document.product_form.price.value = 598000-$cut+$change+$180}
		   else if(qty_code == 11000){document.product_form.price.value = 623000-$cut+$change+$180}
		   else if(qty_code == 12000){document.product_form.price.value = 648000-$cut+$change+$180}
		   else if(qty_code == 13000){document.product_form.price.value = 699000-$cut+$change+$180}
		   else if(qty_code == 14000){document.product_form.price.value = 724000-$cut+$change+$180}
		   else if(qty_code == 15000){document.product_form.price.value = 749000-$cut+$change+$180}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 1000){document.product_form.price.value = 239000+$change+$180}
		   else if(qty_code == 2000){document.product_form.price.value = 259000+$change+$180}
		   else if(qty_code == 3000){document.product_form.price.value = 294000+$change+$180}
		   else if(qty_code == 4000){document.product_form.price.value = 319000+$change+$180}
		   else if(qty_code == 5000){document.product_form.price.value = 405000+$change+$180}
		   else if(qty_code == 6000){document.product_form.price.value = 431000+$change+$180}
		   else if(qty_code == 7000){document.product_form.price.value = 455000+$change+$180}
		   else if(qty_code == 8000){document.product_form.price.value = 480000+$change+$180}
		   else if(qty_code == 9000){document.product_form.price.value = 573000+$change+$180}
		   else if(qty_code == 10000){document.product_form.price.value = 598000+$change+$180}
		   else if(qty_code == 11000){document.product_form.price.value = 623000+$change+$180}
		   else if(qty_code == 12000){document.product_form.price.value = 648000+$change+$180}
		   else if(qty_code == 13000){document.product_form.price.value = 699000+$change+$180}
		   else if(qty_code == 14000){document.product_form.price.value = 724000+$change+$180}
		   else if(qty_code == 15000){document.product_form.price.value = 749000+$change+$180}
     }
   } // 180아트

   else if(paper_code == "200아트"){
      if(design == "재주문"){
		   if(qty_code == 1000){document.product_form.price.value = 241000-$cut+$change+$200}
		   else if(qty_code == 2000){document.product_form.price.value = 263000-$cut+$change+$200}
		   else if(qty_code == 3000){document.product_form.price.value = 300000-$cut+$change+$200}
		   else if(qty_code == 4000){document.product_form.price.value = 327000-$cut+$change+$200}
		   else if(qty_code == 5000){document.product_form.price.value = 415000-$cut+$change+$200}
		   else if(qty_code == 6000){document.product_form.price.value = 443000-$cut+$change+$200}
		   else if(qty_code == 7000){document.product_form.price.value = 469000-$cut+$change+$200}
		   else if(qty_code == 8000){document.product_form.price.value = 480000-$cut+$change+$200}
		   else if(qty_code == 9000){document.product_form.price.value = 591000-$cut+$change+$200}
		   else if(qty_code == 10000){document.product_form.price.value = 618000-$cut+$change+$200}
		   else if(qty_code == 11000){document.product_form.price.value = 645000-$cut+$change+$200}
		   else if(qty_code == 12000){document.product_form.price.value = 672000-$cut+$change+$200}
		   else if(qty_code == 13000){document.product_form.price.value = 725000-$cut+$change+$200}
		   else if(qty_code == 14000){document.product_form.price.value = 752000-$cut+$change+$200}
		   else if(qty_code == 15000){document.product_form.price.value = 779000-$cut+$change+$200}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 1000){document.product_form.price.value = 241000+$change+$200}
		   else if(qty_code == 2000){document.product_form.price.value = 263000+$change+$200}
		   else if(qty_code == 3000){document.product_form.price.value = 300000+$change+$200}
		   else if(qty_code == 4000){document.product_form.price.value = 327000+$change+$200}
		   else if(qty_code == 5000){document.product_form.price.value = 415000+$change+$200}
		   else if(qty_code == 6000){document.product_form.price.value = 443000+$change+$200}
		   else if(qty_code == 7000){document.product_form.price.value = 469000+$change+$200}
		   else if(qty_code == 8000){document.product_form.price.value = 480000+$change+$200}
		   else if(qty_code == 9000){document.product_form.price.value = 591000+$change+$200}
		   else if(qty_code == 10000){document.product_form.price.value = 618000+$change+$200}
		   else if(qty_code == 11000){document.product_form.price.value = 645000+$change+$200}
		   else if(qty_code == 12000){document.product_form.price.value = 672000+$change+$200}
		   else if(qty_code == 13000){document.product_form.price.value = 725000+$change+$200}
		   else if(qty_code == 14000){document.product_form.price.value = 752000+$change+$200}
		   else if(qty_code == 15000){document.product_form.price.value = 779000+$change+$200}
     }
   } // 200아트
  } // A4


  if(size_code == "16절"){ 
   if(paper_code == "100아트"){
      if(design == "재주문"){
		   if(qty_code == 8000){document.product_form.price.value = 159000-$cut+$change+$100}
		   else if(qty_code == 8000*2){document.product_form.price.value = 246000-$cut+$change+$100}
		   else if(qty_code == 8000*3){document.product_form.price.value = 339000-$cut+$change+$100}
		   else if(qty_code == 8000*4){document.product_form.price.value = 432000-$cut+$change+$100}
		   else if(qty_code == 8000*5){document.product_form.price.value = 525000-$cut+$change+$100}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 8000){document.product_form.price.value = 159000+$change+$100}
		   else if(qty_code == 8000*2){document.product_form.price.value = 246000+$change+$100}
		   else if(qty_code == 8000*3){document.product_form.price.value = 339000+$change+$100}
		   else if(qty_code == 8000*4){document.product_form.price.value = 432000+$change+$100}
		   else if(qty_code == 8000*5){document.product_form.price.value = 525000+$change+$100}
     }
   } // 100아트

   else if(paper_code == "120아트"){
      if(design == "재주문"){
		   if(qty_code == 1000){document.product_form.price.value = 228000-$cut+$change+$120}
		   else if(qty_code == 2000){document.product_form.price.value = 237000-$cut+$change+$120}
		   else if(qty_code == 3000){document.product_form.price.value = 256000-$cut+$change+$120}
		   else if(qty_code == 4000){document.product_form.price.value = 265000-$cut+$change+$120}
		   else if(qty_code == 5000){document.product_form.price.value = 294000-$cut+$change+$120}
		   else if(qty_code == 6000){document.product_form.price.value = 309000-$cut+$change+$120}
		   else if(qty_code == 7000){document.product_form.price.value = 317000-$cut+$change+$120}
		   else if(qty_code == 8000){document.product_form.price.value = 326000-$cut+$change+$120}
		   else if(qty_code == 9000){document.product_form.price.value = 415000-$cut+$change+$120}
		   else if(qty_code == 10000){document.product_form.price.value = 433000-$cut+$change+$120}
		   else if(qty_code == 11000){document.product_form.price.value = 448000-$cut+$change+$120}
		   else if(qty_code == 12000){document.product_form.price.value = 461000-$cut+$change+$120}
		   else if(qty_code == 13000){document.product_form.price.value = 476000-$cut+$change+$120}
		   else if(qty_code == 14000){document.product_form.price.value = 489000-$cut+$change+$120}
		   else if(qty_code == 15000){document.product_form.price.value = 503000-$cut+$change+$120}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 1000){document.product_form.price.value = 228000+$change+$120}
		   else if(qty_code == 2000){document.product_form.price.value = 237000+$change+$120}
		   else if(qty_code == 3000){document.product_form.price.value = 256000+$change+$120}
		   else if(qty_code == 4000){document.product_form.price.value = 265000+$change+$120}
		   else if(qty_code == 5000){document.product_form.price.value = 294000+$change+$120}
		   else if(qty_code == 6000){document.product_form.price.value = 309000+$change+$120}
		   else if(qty_code == 7000){document.product_form.price.value = 317000+$change+$120}
		   else if(qty_code == 8000){document.product_form.price.value = 326000+$change+$120}
		   else if(qty_code == 9000){document.product_form.price.value = 415000+$change+$120}
		   else if(qty_code == 10000){document.product_form.price.value = 433000+$change+$120}
		   else if(qty_code == 11000){document.product_form.price.value = 448000+$change+$120}
		   else if(qty_code == 12000){document.product_form.price.value = 461000+$change+$120}
		   else if(qty_code == 13000){document.product_form.price.value = 476000+$change+$120}
		   else if(qty_code == 14000){document.product_form.price.value = 489000+$change+$120}
		   else if(qty_code == 15000){document.product_form.price.value = 503000+$change+$120}
     }
   } // 120아트

   else if(paper_code == "150아트"){
      if(design == "재주문"){
		   if(qty_code == 1000){document.product_form.price.value = 230000-$cut+$change+$150}
		   else if(qty_code == 2000){document.product_form.price.value = 241000-$cut+$change+$150}
		   else if(qty_code == 3000){document.product_form.price.value = 262000-$cut+$change+$150}
		   else if(qty_code == 4000){document.product_form.price.value = 273000-$cut+$change+$150}
		   else if(qty_code == 5000){document.product_form.price.value = 304000-$cut+$change+$150}
		   else if(qty_code == 6000){document.product_form.price.value = 321000-$cut+$change+$150}
		   else if(qty_code == 7000){document.product_form.price.value = 331000-$cut+$change+$150}
		   else if(qty_code == 8000){document.product_form.price.value = 342000-$cut+$change+$150}
		   else if(qty_code == 9000){document.product_form.price.value = 433000-$cut+$change+$150}
		   else if(qty_code == 10000){document.product_form.price.value = 453000-$cut+$change+$150}
		   else if(qty_code == 11000){document.product_form.price.value = 470000-$cut+$change+$150}
		   else if(qty_code == 12000){document.product_form.price.value = 485000-$cut+$change+$150}
		   else if(qty_code == 13000){document.product_form.price.value = 502000-$cut+$change+$150}
		   else if(qty_code == 14000){document.product_form.price.value = 517000-$cut+$change+$150}
		   else if(qty_code == 15000){document.product_form.price.value = 533000-$cut+$change+$150}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 1000){document.product_form.price.value = 230000+$change+$150}
		   else if(qty_code == 2000){document.product_form.price.value = 241000+$change+$150}
		   else if(qty_code == 3000){document.product_form.price.value = 262000+$change+$150}
		   else if(qty_code == 4000){document.product_form.price.value = 273000+$change+$150}
		   else if(qty_code == 5000){document.product_form.price.value = 304000+$change+$150}
		   else if(qty_code == 6000){document.product_form.price.value = 321000+$change+$150}
		   else if(qty_code == 7000){document.product_form.price.value = 331000+$change+$150}
		   else if(qty_code == 8000){document.product_form.price.value = 342000+$change+$150}
		   else if(qty_code == 9000){document.product_form.price.value = 433000+$change+$150}
		   else if(qty_code == 10000){document.product_form.price.value = 453000+$change+$150}
		   else if(qty_code == 11000){document.product_form.price.value = 470000+$change+$150}
		   else if(qty_code == 12000){document.product_form.price.value = 485000+$change+$150}
		   else if(qty_code == 13000){document.product_form.price.value = 502000+$change+$150}
		   else if(qty_code == 14000){document.product_form.price.value = 517000+$change+$150}
		   else if(qty_code == 15000){document.product_form.price.value = 533000+$change+$150}
     }
   } // 150아트

   else if(paper_code == "180아트"){
      if(design == "재주문"){
		   if(qty_code == 1000){document.product_form.price.value = 232000-$cut+$change+$180}
		   else if(qty_code == 2000){document.product_form.price.value = 245000-$cut+$change+$180}
		   else if(qty_code == 3000){document.product_form.price.value = 268000-$cut+$change+$180}
		   else if(qty_code == 4000){document.product_form.price.value = 281000-$cut+$change+$180}
		   else if(qty_code == 5000){document.product_form.price.value = 314000-$cut+$change+$180}
		   else if(qty_code == 6000){document.product_form.price.value = 333000-$cut+$change+$180}
		   else if(qty_code == 7000){document.product_form.price.value = 345000-$cut+$change+$180}
		   else if(qty_code == 8000){document.product_form.price.value = 358000-$cut+$change+$180}
		   else if(qty_code == 9000){document.product_form.price.value = 451000-$cut+$change+$180}
		   else if(qty_code == 10000){document.product_form.price.value = 473000-$cut+$change+$180}
		   else if(qty_code == 11000){document.product_form.price.value = 492000-$cut+$change+$180}
		   else if(qty_code == 12000){document.product_form.price.value = 509000-$cut+$change+$180}
		   else if(qty_code == 13000){document.product_form.price.value = 528000-$cut+$change+$180}
		   else if(qty_code == 14000){document.product_form.price.value = 545000-$cut+$change+$180}
		   else if(qty_code == 15000){document.product_form.price.value = 563000-$cut+$change+$180}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 1000){document.product_form.price.value = 232000+$change+$180}
		   else if(qty_code == 2000){document.product_form.price.value = 245000+$change+$180}
		   else if(qty_code == 3000){document.product_form.price.value = 268000+$change+$180}
		   else if(qty_code == 4000){document.product_form.price.value = 281000+$change+$180}
		   else if(qty_code == 5000){document.product_form.price.value = 314000+$change+$180}
		   else if(qty_code == 6000){document.product_form.price.value = 333000+$change+$180}
		   else if(qty_code == 7000){document.product_form.price.value = 345000+$change+$180}
		   else if(qty_code == 8000){document.product_form.price.value = 358000+$change+$180}
		   else if(qty_code == 9000){document.product_form.price.value = 451000+$change+$180}
		   else if(qty_code == 10000){document.product_form.price.value = 473000+$change+$180}
		   else if(qty_code == 11000){document.product_form.price.value = 492000+$change+$180}
		   else if(qty_code == 12000){document.product_form.price.value = 509000+$change+$180}
		   else if(qty_code == 13000){document.product_form.price.value = 528000+$change+$180}
		   else if(qty_code == 14000){document.product_form.price.value = 545000+$change+$180}
		   else if(qty_code == 15000){document.product_form.price.value = 563000+$change+$180}
     }
   } // 180아트

   else if(paper_code == "200아트"){
      if(design == "재주문"){
		   if(qty_code == 1000){document.product_form.price.value = 235000-$cut+$change+$200}
		   else if(qty_code == 2000){document.product_form.price.value = 251000-$cut+$change+$200}
		   else if(qty_code == 3000){document.product_form.price.value = 277000-$cut+$change+$200}
		   else if(qty_code == 4000){document.product_form.price.value = 295000-$cut+$change+$200}
		   else if(qty_code == 5000){document.product_form.price.value = 329000-$cut+$change+$200}
		   else if(qty_code == 6000){document.product_form.price.value = 315000-$cut+$change+$200}
		   else if(qty_code == 7000){document.product_form.price.value = 366000-$cut+$change+$200}
		   else if(qty_code == 8000){document.product_form.price.value = 382000-$cut+$change+$200}
		   else if(qty_code == 9000){document.product_form.price.value = 478000-$cut+$change+$200}
		   else if(qty_code == 10000){document.product_form.price.value = 503000-$cut+$change+$200}
		   else if(qty_code == 11000){document.product_form.price.value = 525000-$cut+$change+$200}
		   else if(qty_code == 12000){document.product_form.price.value = 545000-$cut+$change+$200}
		   else if(qty_code == 13000){document.product_form.price.value = 567000-$cut+$change+$200}
		   else if(qty_code == 14000){document.product_form.price.value = 587000-$cut+$change+$200}
		   else if(qty_code == 15000){document.product_form.price.value = 608000-$cut+$change+$200}

     } else if (design == "디자인의뢰"){
		   if(qty_code == 1000){document.product_form.price.value = 235000+$change+$200}
		   else if(qty_code == 2000){document.product_form.price.value = 251000+$change+$200}
		   else if(qty_code == 3000){document.product_form.price.value = 277000+$change+$200}
		   else if(qty_code == 4000){document.product_form.price.value = 295000+$change+$200}
		   else if(qty_code == 5000){document.product_form.price.value = 329000+$change+$200}
		   else if(qty_code == 6000){document.product_form.price.value = 315000+$change+$200}
		   else if(qty_code == 7000){document.product_form.price.value = 366000+$change+$200}
		   else if(qty_code == 8000){document.product_form.price.value = 382000+$change+$200}
		   else if(qty_code == 9000){document.product_form.price.value = 478000+$change+$200}
		   else if(qty_code == 10000){document.product_form.price.value = 503000+$change+$200}
		   else if(qty_code == 11000){document.product_form.price.value = 525000+$change+$200}
		   else if(qty_code == 12000){document.product_form.price.value = 545000+$change+$200}
		   else if(qty_code == 13000){document.product_form.price.value = 567000+$change+$200}
		   else if(qty_code == 14000){document.product_form.price.value = 587000+$change+$200}
		   else if(qty_code == 15000){document.product_form.price.value = 608000+$change+$200}
     }
   } // 200아트
  } // A4

 } // end
//-->
</SCRIPT>

<? include_once "footer.php";?>
