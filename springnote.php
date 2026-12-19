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
          <img src="img/springnote.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>
     
<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=product_num value='1'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=600 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <b>주문제작형 스프링노트(종합장)</b></b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>
      
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
       <td bgcolor="ffffff" style="padding-left:5px">
							<input type=hidden name=kind_code value='스프링노트'><b>스프링노트</b>

        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>사이즈</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="size_code" onChange="javascript:qty_change();CostChange();cm();">
                 <option value='null'>::::선택하세요::::</option>
                 <option value='186x260'>16절(186x260mm)</option>
						  </select>
        <tr> 
           <td width=<?=$width?> height="50" bgcolor="FAFAFA" style="padding-left:10px"><li>재질</td>
           <td bgcolor="ffffff" style="padding-left:5px" height=50>
                <input type=hidden name=paper_code value="300art/80g">표지 : 250~300아트(단면코팅)<br>
                                속지 : 80모조(흑백인쇄)<br>
                                속지매수 : 40매 (추가가능)
         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>주문수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="qty_code" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change() {
														if (document.product_form.size_code.value == "186x260")
														 {
															  document.product_form.qty_code.options[0].value	= "100";			  document.product_form.qty_code.options[0].text	= "100";
															  document.product_form.qty_code.options[1].value	= "200";			  document.product_form.qty_code.options[1].text	= "200";
															  document.product_form.qty_code.options[2].value	= "300";			  document.product_form.qty_code.options[2].text	= "300";
															  document.product_form.qty_code.options[3].value	= "400";			  document.product_form.qty_code.options[3].text	= "400";
															  document.product_form.qty_code.options[4].value	= "500";			  document.product_form.qty_code.options[4].text	= "500";
															  document.product_form.qty_code.options[5].value	= "1000";			  document.product_form.qty_code.options[5].text	= "1000";
															  document.product_form.qty_code.options[6].value	= "2000";			  document.product_form.qty_code.options[6].text	= "2000";
															  document.product_form.qty_code.value = "100"
                             }
                            } // end
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  <option value="0">-------------</option>
              </select> 부
          <tr> 
             <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>기타</td>
             <td bgcolor="ffffff" style="padding-left:5px"> <input type=hidden name=design value='무료'><br>
             - 디자인편집비 무료<br>
             - 코팅비무료<br>
             - 배송비무료
             <br><br>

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
               <input type="text" name="price" value="0" size='8' readonly class='box1' style="border:0; font-weight:bold; color:green; cursor:pointer;">원 (VAT별도)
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
                        <td height=20><b>※ 주문제작형 스프링노트(16절)</b></td>
                      </tr>
                      <tr>
                        <td height=20>- 표지 - 250~300g스노우지 / 속지 - 80g모조지 / 제본 - 트윈와이어링제본</td>
                      </tr>
                      <tr>
                        <td height=20>- 두꺼운 하드보드 표지(합지 또는 싸바리작업)를 원하실 경우 별도 견적 문의 바랍니다.</td>
                      </tr>
                      <tr>
                        <td height=20>- 표지 기본사양은 비코팅입니다. 표지코팅이 필요하신 분은 미리 말씀해주셔야 합니다.</td>
                      </tr>
                      <tr>
                        <td height=20>- 저렴한 가격 / 최고의 품질</td>
                      </tr>
                      <tr>
                        <td height=20>- <strong>표지 디자인비 무료!</strong></td>
                      </tr>
                      <tr>
                        <td height=20><strong>- 속지는 원하는 내용대로 무료로 디자인해드립니다.</strong></td>
                      </tr>
                      <tr>
<? if($_SESSION['chu1000'] == "printmong"){ ?>
                        <td height=20><font color=red>- 기타 재질 및 사양은 문의주시면 바로 견적내어 드립니다. (<b>Tel. 010-4147-5796 | printmong@daum.net</b>)</font></td>
<?} else if($_SESSION['chu1000'] == "hunminprint"){ ?>
                        <td height=20><font color=red>- 기타 재질 및 사양은 문의주시면 바로 견적내어 드립니다. (<b>Tel. 010-9782-2378 | ahn4462@naver.com</b>)</font></td>
<?}else{?>
                        <td height=20><font color=red>- 기타 재질 및 사양은 문의주시면 바로 견적내어 드립니다. <br>&nbsp;&nbsp;(<b>Tel. 070-8729-4482 / 010-7588-1808 / 01075881808@daum.net</b>)</font></td>
<?}?>
                      </tr>
<tr><td height=5></td></tr>
<tr><td align=center>&nbsp;&nbsp;&nbsp;&nbsp;
<object classid="clsid:d27cdb6e-ae6d-11cf-96b8-444553540000" codebase="http://fpdownload.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=8,0,0,0" width=620 height=50 id="main" align="middle">
  <param name="allowScriptAccess" value="sameDomain">
  <param name="movie" value="img/proa_shouce_textflash.swf">
  <param name="quality" value="high">
  <embed src="img/proa_shouce_textflash.swf" quality="high" width=620 height=50 name="main" align="middle" allowScriptAccess="sameDomain" type="application/x-shockwave-flash" pluginspage="http://www.macromedia.com/go/getflashplayer">
</object>
</td></tr>

                    </table><br></td>
                  </tr>
                  <tr>
                    <td align="center"><table width="95%"  height="270" cellpadding="0" cellspacing="1">
                      <tr height=40>
                        <td width="85" align="center" bgcolor="#D2D2D2"></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>연습장 (속지40매)</strong></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>종합장(속지40매)</strong></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지10매추가 시 추가금액</strong></td>
                      </tr>
                      <tr height=30>
                        <td align="center" bgcolor="#E6E6E6"></td>
                        <td align="center" bgcolor="#E6E6E6" colspan=2><strong>속지인쇄없음</strong></td>
                        <td align="center" bgcolor="#E6E6E6" colspan=2><strong>속지인쇄있음</strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>연습장 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>종합장 </strong></td>
                      </tr>
<? if($_SESSION['chu1000'] == "printmong"){?>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">100권 </span></td>
                        <td align="center" class="tdbr2" colspan=2>180,000 <font color=blue>(권당 1,800원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>220,000 <font color=blue>(권당 2,200원)</font></td>
                        <td align="center" class="tdbr2">10,000 </td>
                        <td align="center" class="tdbr2">20,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">200권</span> </td>
                        <td align="center" class="tdbr2" colspan=2>320,000 <font color=blue>(권당 1,600원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>360,000 <font color=blue>(권당 1,800원)</font></td>
                        <td align="center" class="tdbr2">17,000 </td>
                        <td align="center" class="tdbr2">35,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">300권</span> </td>
                        <td align="center" class="tdbr2" colspan=2>393,000 <font color=blue>(권당 1,310원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>468,000 <font color=blue>(권당 1,560원)</font></td>
                        <td align="center" class="tdbr2">24,000 </td>
                        <td align="center" class="tdbr2">44,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">400권 </span></td>
                        <td align="center" class="tdbr2" colspan=2>440,000 <font color=blue>(권당 1,100원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>540,000 <font color=blue>(권당 1,350원)</font></td>
                        <td align="center" class="tdbr2">31,000 </td>
                        <td align="center" class="tdbr2">55,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">500권</span> </td>
                        <td align="center" class="tdbr2" colspan=2>495,000 <font color=blue>(권당 990원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>620,000 <font color=blue>(권당 1,240원)</font></td>
                        <td align="center" class="tdbr2">38,000 </td>
                        <td align="center" class="tdbr2">78,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">1000권 </span></td>
                        <td align="center" class="tdbr2" colspan=2>840,000 <font color=blue>(권당 840원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>1,070,000 <font color=blue>(권당 1,070원)</font></td>
                        <td align="center" class="tdbr2">70,000 </td>
                        <td align="center" class="tdbr2">120,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">2000권 </span></td>
                        <td align="center" class="tdbr2" colspan=2>1,360,000 <font color=blue>(권당 680원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>1,840,000 <font color=blue>(권당 920원)</font></td>
                        <td align="center" class="tdbr2">130,000</td>
                        <td align="center" class="tdbr2">200,000</font></td>
                      </tr>
<?}else{?>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">100권 </span></td>
                        <td align="center" class="tdbr2" colspan=2>160,000 <font color=blue>(권당 1,600원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>200,000 <font color=blue>(권당 2,000원)</font></td>
                        <td align="center" class="tdbr2">10,000 </td>
                        <td align="center" class="tdbr2">20,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">200권</span> </td>
                        <td align="center" class="tdbr2" colspan=2>290,000 <font color=blue>(권당 1,450원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>340,000 <font color=blue>(권당 1,700원)</font></td>
                        <td align="center" class="tdbr2">17,000 </td>
                        <td align="center" class="tdbr2">35,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">300권</span> </td>
                        <td align="center" class="tdbr2" colspan=2>375,000 <font color=blue>(권당 1,250원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>450,000 <font color=blue>(권당 1,500원)</font></td>
                        <td align="center" class="tdbr2">24,000 </td>
                        <td align="center" class="tdbr2">44,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">400권 </span></td>
                        <td align="center" class="tdbr2" colspan=2>420,000 <font color=blue>(권당 1,050원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>520,000 <font color=blue>(권당 1,300원)</font></td>
                        <td align="center" class="tdbr2">31,000 </td>
                        <td align="center" class="tdbr2">55,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">500권</span> </td>
                        <td align="center" class="tdbr2" colspan=2>475,000 <font color=blue>(권당 950원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>600,000 <font color=blue>(권당 1,200원)</font></td>
                        <td align="center" class="tdbr2">38,000 </td>
                        <td align="center" class="tdbr2">78,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">1000권 </span></td>
                        <td align="center" class="tdbr2" colspan=2>820,000 <font color=blue>(권당 820원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>1,050,000 <font color=blue>(권당 1,050원)</font></td>
                        <td align="center" class="tdbr2">70,000 </td>
                        <td align="center" class="tdbr2">120,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">2000권 </span></td>
                        <td align="center" class="tdbr2" colspan=2>1,340,000 <font color=blue>(권당 670원)</font></td>
                        <td align="center" class="tdbr2" colspan=2>1,800,000 <font color=blue>(권당 900원)</font></td>
                        <td align="center" class="tdbr2">130,000</td>
                        <td align="center" class="tdbr2">200,000</font></td>
                      </tr>
<?}?>
                    </table></td>
                  </tr>

                  <tr>
                    <td align="center"><table cellspacing="1" cellpadding="0" width="95%">
                      <tr>
                        <td align="right" ><font color=red>※ 현금영수증 또는 세금계산서발행 시 부가세별도</font></td>
                      </tr>
                    </table></td>
                  </tr>
                </TAble>
<!--//가격표--->
<br>

<img src="img/springnote_hardboard_01.gif">

<div id="Layer29" style="position:absolute;top:640px;left:700px;width:330px;height:300px;z-index:1;overflow:auto">
  <img src="img/springnote_02.gif">
</div>


<? include "sample_note_springnote.php"; ?>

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
