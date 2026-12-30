<?php include_once "header_note.php"; ?>
<?php
  $leftwidth=150; // 좌측여백
  $tablewidth=420; // 테이블 전체넓이
  $width=150; // 테이블 좌측 넓이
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

<!----------- Samplefive 효과주기 -------->
<script language="JavaScript1.2">

//Highlight image script- By Dynamic Drive
//For full source code and more DHTML scripts, visit http://www.dynamicdrive.com
//This credit MUST stay intact for use

function makevisible(cur,which){
strength=(which==0)? 1 : 0.6

if (cur.style.MozOpacity)
cur.style.MozOpacity=strength
else if (cur.filters)
cur.filters.alpha.opacity=strength*100
}

</script>
<!---------// Samplefive 효과주기 -------->

<!--- 내용시작 ------->
<!--테이블시작-->
  <TAble border=0 width=1024 bordercolor=#fgfgfg cellspacing='0' cellpadding='0' align=left>
    <TR>
      <TD width=60></TD>
      <TD valign=top>
<!--테이블1-->
<table><tr><td><img src="img/proa_note2_01.gif"></table>

<table>
  <tr><td>&nbsp;&nbsp;
    <a class="samplefive"><img src="myimg/proa_note_samplebanner_01.jpg" border="0" style="filter:alpha(opacity=50);-moz-opacity:0.6" onMouseover="makevisible(this,0)" onMouseout="makevisible(this,1)"></a>
    <a class="samplefive"><img src="myimg/proa_note_samplebanner_02.jpg" border="0" style="filter:alpha(opacity=50);-moz-opacity:0.6" onMouseover="makevisible(this,0)" onMouseout="makevisible(this,1)"></a>
    <a class="samplefive"><img src="myimg/proa_note_samplebanner_03.jpg" border="0" style="filter:alpha(opacity=50);-moz-opacity:0.6" onMouseover="makevisible(this,0)" onMouseout="makevisible(this,1)"></a>
    <a class="samplefive"><img src="myimg/proa_note_samplebanner_04.jpg" border="0" style="filter:alpha(opacity=50);-moz-opacity:0.6" onMouseover="makevisible(this,0)" onMouseout="makevisible(this,1)"></a>
    <a class="samplefive"><img src="myimg/proa_note_samplebanner_05.jpg" border="0" style="filter:alpha(opacity=50);-moz-opacity:0.6" onMouseover="makevisible(this,0)" onMouseout="makevisible(this,1)"></a>
</table>
<!--//테이블1-->

    <TR>
      <TD width=60></TD>
      <TD valign=top>


<!--테이블2-->
<?php include __DIR__ . "/kakao_notice.php"; ?>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=product_num value='1'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=100% bordercolor=#fgfgfg cellspacing='0' cellpadding='0' align=left>
    <TR>
       <td width=19></td>
       <td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <b>주문제작형 노트(공책)</b></b></td>
       <td width=80></td>
    </TR>
    <TR>
       <td width=19></td>
      <TD valign=top>
      
  <table border=1 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
        <tr>
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
           <td bgcolor="ffffff" style="padding-left:5px">
							<input type=hidden name=kind_code value='노트(공책)'><b>노트(공책)</b>

        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>사이즈</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="size_code" onChange="javascript:qty_change();CostChange();cm();">
                 <option value='null'>::::선택하세요::::</option>
                 <option value='16절(32P)'>16절(32페이지)</option>
                 <option value='16절(40P)'>16절(40페이지)</option>
						  </select>
        <tr> 
           <td width=<?=$width?> height="50" bgcolor="FAFAFA" style="padding-left:10px"><li>재질</td>
           <td bgcolor="ffffff" style="padding-left:5px" height=50>
                <input type=hidden name=paper_code value="200아트/75~80g">표지 : 180/200아트<br>속지 : 80모조(인쇄없음)
                <br><font color="#E60000">속지 인쇄시 하단 가격표 참조</font>
         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>주문수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="qty_code" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change() {
														if (document.product_form.size_code.value == "16절(32P)" || document.product_form.size_code.value == "16절(40P)" || document.product_form.size_code.value == "16절(48P)")
														 {
															  document.product_form.qty_code.options[0].value	= "500";			  document.product_form.qty_code.options[0].text	= "500";
															  document.product_form.qty_code.options[1].value	= "1000";			  document.product_form.qty_code.options[1].text	= "1000";
															  document.product_form.qty_code.options[2].value	= "2000";			  document.product_form.qty_code.options[2].text	= "2000";
															  document.product_form.qty_code.options[3].value	= "3000";			  document.product_form.qty_code.options[3].text	= "3000";
															  document.product_form.qty_code.options[4].value	= "4000";			  document.product_form.qty_code.options[4].text	= "4000";
															  document.product_form.qty_code.options[5].value	= "5000";			  document.product_form.qty_code.options[5].text	= "5000";
															  document.product_form.qty_code.value = "1000"
                             }
                            } // end
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>
              </select> 부
          <tr> 
             <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>기타</td>
             <td bgcolor="ffffff" style="padding-left:5px"> <input type=hidden name=design value='무료'><b>디자인편집비 무료</b>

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
      <TD valign=top>

<!--------------------------------- 첨부 메모 테이블 시작 ------------------------------------>
  <TABLE width="<?=$tablewidth?>" border="0" cellspacing="1" cellpadding="0" bgcolor="D3D3D3"> <!--- t06 --->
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
        <td width=<?=$width?> height=129 bgcolor="FAFAFA" style="padding-left:10px"><li>메모</td>
        <td bgcolor="ffffff">&nbsp; 글자 제한은 100자입니다. ^^<BR>&nbsp;
            <textarea name="memo" rows="5" cols="38"  onChange="CheckStrLen('100',this);" onKeyUp="CheckStrLen('100',this);"></textarea>
        </td>
  </TABLE> <!--- t06 --->
<!--------------------------------- 첨부 메모 테이블끝 ------------------------------------>
     
      </TD>
     </TR>
</table>
<!--//테이블2-->




    <TR>
      <TD width=60></TD>
      <TD valign=top>

<!--테이블2_1-->
<table><tr><td width=450></td><td>
<br>
<p align=center><input type="submit" value="주문하기" onClick="return ShowProgress();" style="width:120px;height:30px;"></p>
</table>
</FORM></div>
<!--//테이블2_1-->




    <TR>
      <TD width=60></TD>
      <TD valign=top>

<!--테이블3-->
<table><tr><td>
<!--가격표--->

     <TAble border=0 width=850 valign=top cellpadding=0 cellspacing=0 align=left>
      <TR><TD>
      
<table width='100%' cellpadding="0" cellspacing="0" align=left>
                      <tr>
                        <td height=20><b>[16절노트]</b></td>
                      </tr>
                      <tr>
                        <td height=20>- 표지 - 200g아트지 / 속지 - 80g모조지 / 제본 - 중철/무선</td>
                      </tr>
                      <tr>
                        <td height=20>- 저렴한 가격 / 최고의 품질 <strong>디자인비 무료!</strong></td>
                      </tr>
                      <tr>
                        <td height=20><strong>- 속지는 원하는 내용대로 무료로 디자인해드립니다.</strong></td>
                      </tr>
                      <tr>
                        <td height=20><strong>- 주문접수이메일 : smoney@paran.com</strong> (이메일로 보내주시면 더욱 접수가 빠릅니다.)</td>
                      </tr>
                      <tr>
                        <td height=20><font color=red>- 기타 재질 및 사양은 문의주시면 바로 견적내어 드립니다. (<b>smoney@paran.com</b>)</font></td>
                      </tr>
<tr><td><table><tr><td><img src="myimg/proa_note_emailbanker.jpg"></table></td></tr>
</table><br></td></tr>
                  <tr>
                    <td align="center">
<table width="100%"  height="200" cellpadding="0" cellspacing="1">
                      <tr>
                        <td width="104" align="center" bgcolor="#D2D2D2"></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지 32페이지 </strong></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지 40페이지 </strong></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지 48페이지 </strong></td>
                      </tr>
                      <tr>
                        <td align="center" bgcolor="#E6E6E6"></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지인쇄없음 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지인쇄없음 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지인쇄없음 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">500부 </span></td>
                        <td align="right" class="tdbr2">340,000 </td>
                        <td align="right" class="tdbr2">390,000 </td>
                        <td align="right" class="tdbr2">350,000 </td>
                        <td align="right" class="tdbr2">420,000 </td>
                        <td align="right" class="tdbr2">370,000 </td>
                        <td align="right" class="tdbr2">440,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">1000부</span> </td>
                        <td align="right" class="tdbr2">410,000</td>
                        <td align="right" class="tdbr2">470,000</td>
                        <td align="right" class="tdbr2">430,000</td>
                        <td align="right" class="tdbr2">520,000</td>
                        <td align="right" class="tdbr2">460,000</td>
                        <td align="right" class="tdbr2">550,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">2000부</span> </td>
                        <td align="right" class="tdbr2">590,000</td>
                        <td align="right" class="tdbr2">700,000</td>
                        <td align="right" class="tdbr2">650,000</td>
                        <td align="right" class="tdbr2">770,000</td>
                        <td align="right" class="tdbr2">700,000</td>
                        <td align="right" class="tdbr2">850,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">3000부 </span></td>
                        <td align="right" class="tdbr2">780,000</td>
                        <td align="right" class="tdbr2">930,000</td>
                        <td align="right" class="tdbr2">860,000</td>
                        <td align="right" class="tdbr2">1,050,000</td>
                        <td align="right" class="tdbr2">940,000</td>
                        <td align="right" class="tdbr2">1,150,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">4000부</span> </td>
                        <td align="right" class="tdbr2">960,000</td>
                        <td align="right" class="tdbr2">1,160,000</td>
                        <td align="right" class="tdbr2">1,070,000</td>
                        <td align="right" class="tdbr2">1,300,000</td>
                        <td align="right" class="tdbr2">1,170,000</td>
                        <td align="right" class="tdbr2">1,450,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">5000부 </span></td>
                        <td align="right" class="tdbr2">1,200,000</td>
                        <td align="right" class="tdbr2">1,430,000</td>
                        <td align="right" class="tdbr2">1,330,000</td>
                        <td align="right" class="tdbr2">1,620,000</td>
                        <td align="right" class="tdbr2">1,460,000</td>
                        <td align="right" class="tdbr2">1,800,000</td>
                      </tr>
</table></td>
                  </tr>
                  <tr>
                    <td align="center">&nbsp;</td>
                  </tr>
                  <tr>
                    <td align="center">
<table width="100%" height="200" cellpadding="0" cellspacing="1">
                      <tr>
                        <td width="104" align="center" bgcolor="#D2D2D2"></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지 64페이지 </strong></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지 80페이지 </strong></td>
                        <td colspan="2" align="center" bgcolor="#D2D2D2"><strong>속지 100페이지 </strong></td>
                      </tr>
                      <tr>
                        <td align="center" bgcolor="#E6E6E6"></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지인쇄없음 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지인쇄없음 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지인쇄없음 </strong></td>
                        <td align="center" bgcolor="#E6E6E6"><strong>속지흑백인쇄 </strong></td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">500부 </span></td>
                        <td align="right" class="tdbr2">420,000 </td>
                        <td align="right" class="tdbr2">490,000 </td>
                        <td align="right" class="tdbr2">450,000 </td>
                        <td align="right" class="tdbr2">540,000 </td>
                        <td align="right" class="tdbr2">500,000 </td>
                        <td align="right" class="tdbr2">610,000 </td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">1000부</span> </td>
                        <td align="right" class="tdbr2">540,000</td>
                        <td align="right" class="tdbr2">650,000</td>
                        <td align="right" class="tdbr2">600,000</td>
                        <td align="right" class="tdbr2">750,000</td>
                        <td align="right" class="tdbr2">680,000</td>
                        <td align="right" class="tdbr2">850,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">2000부</span> </td>
                        <td align="right" class="tdbr2">860,000</td>
                        <td align="right" class="tdbr2">1,050,000</td>
                        <td align="right" class="tdbr2">960,000</td>
                        <td align="right" class="tdbr2">1,220,000</td>
                        <td align="right" class="tdbr2">1,120,000</td>
                        <td align="right" class="tdbr2">1,420,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">3000부</span> </td>
                        <td align="right" class="tdbr2">1,170,000</td>
                        <td align="right" class="tdbr2">1,450,000</td>
                        <td align="right" class="tdbr2">1,330,000</td>
                        <td align="right" class="tdbr2">1,690,000</td>
                        <td align="right" class="tdbr2">1,570,000</td>
                        <td align="right" class="tdbr2">1,990,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">4000부 </span></td>
                        <td align="right" class="tdbr2">1,490,000</td>
                        <td align="right" class="tdbr2">1,850,000</td>
                        <td align="right" class="tdbr2">1,700,000</td>
                        <td align="right" class="tdbr2">2,160,000</td>
                        <td align="right" class="tdbr2">2,010,000</td>
                        <td align="right" class="tdbr2">2,580,000</td>
                      </tr>
                      <tr>
                        <td align="center" class="tdbr2"><span class="style2">5000부</span> </td>
                        <td align="right" class="tdbr2">1,850,000</td>
                        <td align="right" class="tdbr2">2,290,000</td>
                        <td align="right" class="tdbr2">2,110,000</td>
                        <td align="right" class="tdbr2">2,680,000</td>
                        <td align="right" class="tdbr2">2,510,000</td>
                        <td align="right" class="tdbr2">3,200,000</td>
                      </tr>
</table></td>
                  </tr>
                  <tr>
                    <td height=5></td>
                  </tr>
                  <tr>
                    <td align="center">
<table cellspacing="1" cellpadding="0" width="95%">
                      <tr>
                        <td align="right" >※세금계산서발행시 부가세별도 / 배송비별도 <font color=red>(단, 중철제본일때는 배송비 선불처리)</font></td>
                      </tr>
</table></td>
                  </tr>
</TAble>


<!--//가격표--->
</table>
<!--//테이블3-->

    <TR>
      <TD width=60></TD>
      <TD valign=top>

<!--테이블4-->
<table><tr><td>
<img src="img/proa_note_banner_02.gif">
</table>
<!--//테이블4-->

    <TR>
      <TD width=60></TD>
      <TD valign=top>

<!--테이블5-->
<table><tr><td>
<?php include "sample_note.php"; ?>
</table>
<!--//테이블5-->


    <TR>
      <TD width=60></TD>
      <TD valign=top>

<!--테이블6-->
<table><tr><td>
<!-------- 간편문의 내용 ----------->
<br><br>
<table width="850" style="border:5px solid #009900" cellspacing="1" cellpadding="1" onMouseOver="this.style.backgroundColor=''" onMouseOut="this.style.backgroundColor='#EEF6DD'">
  <tr><td height="5"></td></tr>
  <tr><td align="center"><INPUT TYPE="button" VALUE="간편 견적 문의" style="font-weight:bold; color:white; font-size:14px; width:190px;height:35px;border:4px solid #66CC33;background-color:#336600;"></td></tr>
  <tr><td height="5"></td></tr>
  <tr><td>

<div class="m-panel-box"><h3>간편 견적 문의</h3><FORM class="m-est" name=frm action='estimate_post.php?cata=note' method='post' onsubmit="return kim();" onKeyUp="highlight(event)" onClick="highlight(event)">
 <input type="hidden" name="name" value="노트">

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
<!---------// 간편문의 내용 ---------->
</table>
<!--//테이블6-->

  </td></tr></TAble> <!--테이블시작-->







</TD> <!-- header_note에서--->

<!--------------------------------- 가격계산 ------------------------------------>

<SCRIPT LANGUAGE="JavaScript">
<!--
function CostChange()  // ★★★★ 가격계산 ★★★★
{
  size_code	= document.product_form.size_code.value;
  qty_code	= document.product_form.qty_code.value;

 if(size_code == "16절(32P)") {
  if(qty_code == "500"){document.product_form.price.value = 340000 }
  if(qty_code == "1000"){document.product_form.price.value = 410000 }
  if(qty_code == "2000"){document.product_form.price.value = 590000 }
  if(qty_code == "3000"){document.product_form.price.value = 780000 }
  if(qty_code == "4000"){document.product_form.price.value = 960000 }
  if(qty_code == "5000"){document.product_form.price.value = 1200000 }
 } else if(size_code == "16절(40P)") {
  if(qty_code == "500"){document.product_form.price.value = 350000 }
  if(qty_code == "1000"){document.product_form.price.value = 430000 }
  if(qty_code == "2000"){document.product_form.price.value = 650000 }
  if(qty_code == "3000"){document.product_form.price.value = 860000 }
  if(qty_code == "4000"){document.product_form.price.value = 1070000 }
  if(qty_code == "5000"){document.product_form.price.value = 1330000 }
 }
} // function

//-->
</SCRIPT>

<?php include_once "footer.php";?>
