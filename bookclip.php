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
          <img src="img/proa_main_bookclip.jpg" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>
     
<!--가격표--->

<br>

     <TAble border=0 width=655 valign=top cellpadding=0 cellspacing=0>
      <TR><TD>
      
<table cellspacing="1" cellpadding="0" width="95%">
                      <tr>
                        <td height=20><b>※ 책갈피</b></td>
                      </tr>
                      <tr>
                        <td height=20>- 인쇄도수 : 4도칼라인쇄</td>
                      </tr>
                      <tr>
                        <td height=20>- 재질 : PP600μ</td>
                      </tr>
                      <tr>
                        <td height=20>- 저렴한 가격 / 알찬 광고 효과</td>
                      </tr>
                      <tr>
                        <td height=20><strong>- 디자인편집은 무료입니다.</strong></td>
                      </tr>
                      <tr>
<? if($_SESSION['chu1000'] == "printmong"){ ?>
                        <td height=20><font color=red>- 주문상담 : <b>Tel. 010-4147-5796 | printmong@daum.net</b></font></td>
<?}else{?>
                        <td height=20><font color=red>- 주문상담 : <b>Tel. 070-7676-4482 | 01075881808@daum.net</b></font></td>
<?}?>
                      </tr>
                    </table><br></td>
                  </tr>
                  <tr>
                    <td align="center">


<table border="0" cellspacing="0" cellpadding="0" width="650">
<tr><td bgcolor='lightblue' height='30' align='center' colspan='2'><b>가격표</b></td></tr>
<tr>
  <td height='30' align='center'><b>500개</b></td>
    <td height='30' align='center'><b>60,000원</b></td>
</tr>
<tr><td colspan='2'><hr style="height: 1; color: lightblue"></td></tr>
<tr>
  <td height='30' align='center'><b>1000개</b></td>
    <td height='30' align='center'><b>80,000원</b></td>
</tr>
<tr><td colspan='2'><hr style="height: 1; color: lightblue"></td></tr>
<tr>
  <td height='30' align='center'><b>2000개</b></td>
    <td height='30' align='center'><b>140,000원</b></td>
</tr>
<tr><td colspan='2'><hr style="height: 1; color: lightblue"></td></tr>
<tr>
  <td height='30' align='center'><b>3000개</b></td>
    <td height='30' align='center'><b>200,000원</b></td>
</tr>
<tr><td colspan='2'><hr style="height: 1; color: lightblue"></td></tr>
<tr>
  <td height='30' align='center'><b>5000개</b></td>
    <td height='30' align='center'><b>300,000원</b></td>
</tr>
<tr><td colspan='2'><hr style="height:1px; color:lightblue"></td></tr>
</table></p>

<img src="img/bookclip_01.gif">

                    
                    </td>
                  </tr>
                  <tr>
                    <td align="center"><table cellspacing="1" cellpadding="0" width="95%">
                      <tr>
                        <td align="right" ><font color=red></font></td>
                      </tr>
                    </table></td>
                  </tr>
                </TAble>
<!--//가격표--->
<br>


<?// include "sample_note_springnote.php"; ?>

<!--<p align=center><img src="myimg/note_price.gif"></p>-->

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
 <input type="hidden" name="name" value="스프링노트">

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
</FORM></div>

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
  size_code	= document.product_form.size_code.value;
  qty_code	= document.product_form.qty_code.value;

 if(size_code == "186x260") {
  if(qty_code == "100"){document.product_form.price.value = 200000 }
  if(qty_code == "200"){document.product_form.price.value = 340000 }
  if(qty_code == "300"){document.product_form.price.value = 450000 }
  if(qty_code == "400"){document.product_form.price.value = 520000 }
  if(qty_code == "500"){document.product_form.price.value = 600000 }
  if(qty_code == "1000"){document.product_form.price.value = 1050000 }
  if(qty_code == "2000"){document.product_form.price.value = 1800000 }
 }
} // function

//-->
</SCRIPT>

<? include_once "footer.php";?>
