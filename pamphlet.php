<? include "header.php"; ?>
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
	if (product_form.size_code.value == "00")
	{ 
	  alert ("사이즈를 선택하세요.") ;
	  product_form.size_code.focus () ;
	  return false;
	}
	else if (product_form.page.value == "00")
	{
	  alert ("페이지수를 선택하세요.") ;
	  product_form.page.focus () ;
	  return false;
	}
	else if (product_form.paper.value == "00")
	{
	  alert ("표지를 선택하세요.") ;
	  product_form.paper.focus () ;
	  return false;
	}
	else if (product_form.paper2.value == "00")
	{
	  alert ("속지를 선택하세요.") ;
	  product_form.paper2.focus () ;
	  return false;
	}
	else if (product_form.shuliang.value == "00")
	{
	  alert ("수량을 선택하세요.") ;
	  product_form.shuliang.focus () ;
	  return false;
	}
	else if (product_form.design.value == "00")
	{
	  alert ("디자인여부를 선택하세요.") ;
	  product_form.design.focus () ;
	  return false;
	}
	else if (product_form.coting.value == "00")
	{
	  alert ("표지코팅여부를 선택하세요.") ;
	  product_form.coting.focus () ;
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


<script>
  function load1(z){
    var tmp = z.options[z.selectedIndex].value;
    assa.location.href = "iframe_pamphlet.php?tmp="+tmp;
  }
  function load2(z){
    var tmp = document.product_form.size_code.value;
    var tmp2 = z.options[z.selectedIndex].value;
    assa.location.href = "iframe_pamphlet.php?tmp="+tmp+"&tmp2="+tmp2;
  }
  function load3(z){
    var tmp = document.product_form.size_code.value;
    var tmp2 = document.product_form.page.value;
    var tmp3 = z.options[z.selectedIndex].value;
    assa.location.href = "iframe_pamphlet.php?tmp="+tmp+"&tmp2="+tmp2+"&tmp3="+tmp3;
  }
  function load4(z){
    var tmp = document.product_form.size_code.value;
    var tmp2 = document.product_form.page.value;
    var tmp3 = document.product_form.paper.value;
    var tmp4 = z.options[z.selectedIndex].value;
    assa.location.href = "iframe_pamphlet.php?tmp="+tmp+"&tmp2="+tmp2+"&tmp3="+tmp3+"&tmp4="+tmp4;
  }
  function load5(z){
    var tmp = document.product_form.size_code.value;
    var tmp2 = document.product_form.page.value;
    var tmp3 = document.product_form.paper.value;
    var tmp4 = document.product_form.paper2.value;
    var tmp5 = z.options[z.selectedIndex].value;
    assa.location.href = "iframe_pamphlet.php?tmp="+tmp+"&tmp2="+tmp2+"&tmp3="+tmp3+"&tmp4="+tmp4+"&tmp5="+tmp5;
  }
  function load6(z){
    var tmp = document.product_form.size_code.value;
    var tmp2 = document.product_form.page.value;
    var tmp3 = document.product_form.paper.value;
    var tmp4 = document.product_form.paper2.value;
    var tmp5 = document.product_form.shuliang.value;
    var tmp6 = z.options[z.selectedIndex].value;
    assa.location.href = "iframe_pamphlet.php?tmp="+tmp+"&tmp2="+tmp2+"&tmp3="+tmp3+"&tmp4="+tmp4+"&tmp5="+tmp5+"&tmp6="+tmp6;
  }
  function load7(z){
    var tmp = document.product_form.size_code.value;
    var tmp2 = document.product_form.page.value;
    var tmp3 = document.product_form.paper.value;
    var tmp4 = document.product_form.paper2.value;
    var tmp5 = document.product_form.shuliang.value;
    var tmp6 = document.product_form.design.value;
    var tmp7 = z.options[z.selectedIndex].value;
    assa.location.href = "iframe_pamphlet.php?tmp="+tmp+"&tmp2="+tmp2+"&tmp3="+tmp3+"&tmp4="+tmp4+"&tmp5="+tmp5+"&tmp6="+tmp6+"&tmp7="+tmp7;
  }
</script>


           <Td align=center valign=top>

<!--- 내용시작 ------->

     <table border=0 width=655 valign=top cellpadding=0 cellspacing=0>
       <TR><TD background="img/up.gif" width=655 height=36></TR>
       <TR><TD background="img/mu_middle.gif" align=center>
          <img src="img/phamplet.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=product_num value='1'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=600 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><img src="img/contents_img01.gif"> <a href="main.htm">메인화면</a> >> <b>카다록(팜플렛)</b></td></tr>

    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>  


  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류
       <td bgcolor="ffffff" style="padding-left:5px"><input type=hidden name=kind_code value='팜플렛'><b>팜플렛(카다록)</b>
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>사이즈</td>
         <td bgcolor="ffffff" style="padding-left:5px">
            <select name=size_code onChange="load1(this);design_change();coting_change()">
              <option value='00'>사이즈선택
            <?
               $query = "select distinct(size) from Go_price where bunru='카다록' and size != ''"; 
               $result = mysql_query($query, $connect); 
               while($data = mysql_fetch_array($result)){
            ?>
                <option value='<?=$data['size']?>'><?=$data['size']?>
            <? } ?>
            </select>

      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>페이지수</td>
         <td bgcolor="ffffff" style="padding-left:5px">
              <select name=page onClick="load2(this);design_change();coting_change()">
                <option value=''>선택
              </select>페이지

      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>표지재질</td>
         <td bgcolor="ffffff" style="padding-left:5px">
              <select name=paper onClick="load3(this);design_change();coting_change()">
                <option value=''>선택
              </select>

      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>속지재질</td>
         <td bgcolor="ffffff" style="padding-left:5px">
              <select name=paper2 onClick="load4(this);design_change();coting_change()">
                <option value=''>선택
              </select>

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제작수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
              <select name=shuliang onClick="load5(this);design_change()">
                <option value=''>선택
              </select>권

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>디자인여부 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="design" onClick="javascript:load6(this);coting_change()">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function design_change()
													  {
															  document.product_form.design.options[0].value	= "00";			        document.product_form.design.options[0].text	= "선택";
															  document.product_form.design.options[1].value	= "원본접수";			  document.product_form.design.options[1].text	= "원본파일접수";
															  document.product_form.design.options[2].value	= "디자인의뢰";			document.product_form.design.options[2].text	= "디자인의뢰";
															  document.product_form.design.value = "00"
													   }
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
													</select>

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>표지코팅 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="coting" onClick="javascript:load7(this)">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function coting_change()
													  {
															  document.product_form.coting.options[0].value	= "00";			        document.product_form.coting.options[0].text	= "선택";
															  document.product_form.coting.options[1].value	= "비코팅";			  document.product_form.coting.options[1].text	= "표지코팅안함";
															  document.product_form.coting.options[2].value	= "코팅";			document.product_form.coting.options[2].text	= "표지코팅";
															  document.product_form.coting.value = "00"
													   }
													  //-->
													  </SCRIPT>
														<option value="0">----</option>				<option value="0">----</option>				<option value="0">----</option>
													</select>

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

<div class="m-panel-box"><h3>간편 견적 문의</h3><FORM class="m-est" name=frm action='estimate_post.php?cata=pamphlet' method='post' onsubmit="return kim();" onKeyUp="highlight(event)" onClick="highlight(event)">
 <input type="hidden" name="name" value="카다록">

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


<iframe width=0 height=0 name="assa"></iframe>


<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>


<? include_once "footer.php";?>