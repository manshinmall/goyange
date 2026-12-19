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

<? include "sticker_cata.php"; ?>


     <table border=0 width=655 valign=top cellpadding=0 cellspacing=0>
       <TR><TD background="img/up.gif" width=655 height=36></TR>
       <TR><TD background="img/mu_middle.gif" align=center>
          <img src="img/sticker_round.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>
     
<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=paper_code value='90아트'>
            <input type=hidden name=product_num value='1'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=620 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <a href="sticker.php?cata=sticker&chu1000=<?=$chu1000?>">스티커</a> >> <b>귀돌이스티커</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>  
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
       <td bgcolor="ffffff" style="padding-left:5px">
           <input type=hidden name=kind_code value='귀돌이Sticker'><b>귀돌이스티커</b>
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>사이즈</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="size_code" onChange="javascript:CostChange();cm();">
                 <option value='null'>:::::선택하세요:::::</option>
                 <option value='50x20'>50x20mm</option>
                 <option value='50x25'>50x25mm</option>
                 <option value='50x30'>50x30mm</option>
                 <option value='50x35'>50x35mm</option>
                 <option value='55x17'>55x17mm</option>
                 <option value='55x25'>55x25mm</option>
                 <option value='55x30'>55x30mm</option>
                 <option value='55x35'>55x35mm</option>
                 <option value='55x40'>55x40mm</option>
                 <option value='60x30'>60x30mm</option>
                 <option value='60x35'>60x35mm</option>
                 <option value='60x40'>60x40mm</option>
                 <option value='60x45'>60x45mm</option>
                 <option value='65x30'>65x30mm</option>
                 <option value='65x35'>65x35mm</option>
                 <option value='65x40'>65x40mm</option>
                 <option value='65x45'>65x45mm</option>
                 <option value='70x35'>70x35mm</option>
                 <option value='70x40'>70x40mm</option>
                 <option value='70x45'>70x45mm</option>
                 <option value='70x50'>70x50mm</option>
                 <option value='75x35'>75x35mm</option>
                 <option value='75x40'>75x40mm</option>
                 <option value='75x45'>75x45mm</option>
                 <option value='75x50'>75x50mm</option>
                 <option value='80x40'>80x40mm</option>
                 <option value='80x45'>80x45mm</option>
                 <option value='80x50'>80x50mm</option>
                 <option value='80x55'>80x55mm</option>
                 <option value='80x60'>80x60mm</option>
                 <option value='84x114'>84x114mm</option>
                 <option value='85x40'>85x40mm</option>
                 <option value='85x45'>85x45mm</option>
                 <option value='85x50'>85x50mm</option>
                 <option value='85x55'>85x55mm</option>
                 <option value='85x60'>85x60mm</option>
                 <option value='85x65'>85x65mm</option>
                 <option value='90x45'>90x45mm</option>
                 <option value='90x50'>90x50mm</option>
                 <option value='90x55'>90x55mm</option>
                 <option value='90x60'>90x60mm</option>
                 <option value='90x65'>90x65mm</option>
                 <option value='90x70'>90x70mm</option>
                 <option value='90x75'>90x75mm</option>
                 <option value='95x45'>95x45mm</option>
                 <option value='95x50'>95x50mm</option>
                 <option value='95x55'>95x55mm</option>
                 <option value='95x60'>95x60mm</option>
                 <option value='95x65'>95x65mm</option>
                 <option value='95x70'>95x70mm</option>
                 <option value='95x75'>95x75mm</option>
                 <option value='95x80'>95x80mm</option>
                 <option value='100x50'>100x50mm</option>
                 <option value='100x55'>100x55mm</option>
                 <option value='100x60'>100x60mm</option>
                 <option value='100x65'>100x65mm</option>
                 <option value='100x70'>100x70mm</option>
                 <option value='100x75'>100x75mm</option>
                 <option value='100x80'>100x80mm</option>
                 <option value='104x35'>104x35mm</option>
                 <option value='20x20'>20x20mm</option>
                 <option value='21x21'>21x21mm</option>
                 <option value='22x22'>22x22mm</option>
                 <option value='23x23'>23x23mm</option>
                 <option value='24x24'>24x24mm</option>
                 <option value='25x25'>25x25mm</option>
                 <option value='26x26'>26x26mm</option>
                 <option value='27x27'>27x27mm</option>
                 <option value='28x28'>28x28mm</option>
                 <option value='29x29'>29x29mm</option>
                 <option value='30x30'>30x30mm</option>
                 <option value='31x31'>31x31mm</option>
                 <option value='32x32'>32x32mm</option>
                 <option value='33x33'>33x33mm</option>
                 <option value='34x34'>34x34mm</option>
                 <option value='35x35'>35x35mm</option>
                 <option value='36x36'>36x36mm</option>
                 <option value='37x37'>37x37mm</option>
                 <option value='38x38'>38x38mm</option>
                 <option value='39x39'>39x39mm</option>
                 <option value='40x40'>40x40mm</option>
                 <option value='41x41'>41x41mm</option>
                 <option value='42x42'>42x42mm</option>
                 <option value='43x43'>43x43mm</option>
                 <option value='44x44'>44x44mm</option>
                 <option value='45x45'>45x45mm</option>
                 <option value='46x46'>46x46mm</option>
						  </select>

        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>코팅유무</td>
           <td bgcolor="ffffff" style="padding-left:5px">
							<select name="color_code" onChange="javascript:qty_change();CostChange();cm();">
                 <option value='코팅'>코팅</option>
                 <option value='비코팅'>비코팅</option>
						  </select>

         <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제작수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="qty_code" onChange="javascript:CostChange();cm();">
                 <option value='1000'>1000</option>
                 <option value='2000'>2000</option>
							 </select> 매

          <tr> 
             <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>디자인비</td>
             <td bgcolor="ffffff" style="padding-left:5px"> <input type=hidden name=design value='무료'><b>무료</b>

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
            <textarea name="memo" rows="6" cols="38"  onChange="CheckStrLen('100',this);" onKeyUp="CheckStrLen('100',this);"></textarea>
        </td>
  </TABLE> <!--- t06 --->
<!--------------------------------- 첨부 메모 테이블끝 ------------------------------------>
     
      </TD>
     </TR>
   </TAble>
<p align=center><input type="submit" value="주문하기" onClick="return ShowProgress();" style="width:120px;height:30px;"></p>

</FORM>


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
  qty_code	= document.product_form.qty_code.value;

  <?if($_SESSION['chu1000'] == "printmong" || $_SESSION['chu1000'] == "hunminprint"){?>
     $add = 7000;
  <?}else{?>
     $add = 0;
  <?}?>

     if(size_code == "50x20" || size_code == "50x30" || size_code == "50x35" || size_code == "55x17" || size_code == "55x25"
      || size_code == "55x30" || size_code == "55x35")
      {
		   if(qty_code == 500){document.product_form.price.value = 17000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 20000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 37000 + $add}
      }
     else if(size_code == "50x25" || size_code == "55x40" || size_code == "60x30" || size_code == "60x35" || size_code == "60x40"
      || size_code == "60x45" || size_code == "65x30" || size_code == "65x35" || size_code == "65x40" || size_code == "65x45"
      || size_code == "75x35" || size_code == "75x40" || size_code == "75x45" || size_code == "23x23" || size_code == "24x24")
      {
		   if(qty_code == 500){document.product_form.price.value = 19000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 22000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 41000 + $add}
      }
     else if(size_code == "70x35" || size_code == "70x40" || size_code == "70x45" || size_code == "20x20")
      {
		   if(qty_code == 500){document.product_form.price.value = 20000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 23000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 43000 + $add}
      }
     else if(size_code == "70x50" || size_code == "75x35" || size_code == "75x40" || size_code == "75x45" || size_code == "85x40"
      || size_code == "85x55" || size_code == "21x21" || size_code == "25x25" || size_code == "26x26" || size_code == "27x27")
      {
		   if(qty_code == 500){document.product_form.price.value = 22000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 25500 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 47500 + $add}
      }
     else if(size_code == "90x45" || size_code == "90x50" || size_code == "90x55" || size_code == "95x45" || size_code == "95x50"
      || size_code == "28x28" || size_code == "29x29" || size_code == "30x30" || size_code == "31x31" || size_code == "32x32"
      || size_code == "33x33" || size_code == "34x34")
      {
		   if(qty_code == 500){document.product_form.price.value = 23000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 27000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 50000 + $add}
      }
     else if(size_code == "75x50" || size_code == "80x40" || size_code == "80x45" || size_code == "80x50" || size_code == "80x55" || size_code == "80x60"
      || size_code == "90x60" || size_code == "22x22" || size_code == "35x35" || size_code == "36x36" || size_code == "37x37"
      || size_code == "38x38" || size_code == "39x39" || size_code == "40x40" || size_code == "41x41" || size_code == "42x42"
      || size_code == "43x43" || size_code == "44x44" || size_code == "45x45" || size_code == "46x46")
      {
		   if(qty_code == 500){document.product_form.price.value = 24000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 28000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 52000 + $add}
      }
     else if(size_code == "85x45" || size_code == "85x50" || size_code == "90x70" || size_code == "95x65" || size_code == "100x50")
      {
		   if(qty_code == 500){document.product_form.price.value = 26000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 30000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 56000 + $add}
      }
     else if(size_code == "85x60" || size_code == "95x75" || size_code == "100x60" || size_code == "100x70")
      {
		   if(qty_code == 500){document.product_form.price.value = 28000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 32000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 60000 + $add}
      }
     else if(size_code == "85x65" || size_code == "90x65" || size_code == "95x55" || size_code == "104x35")
      {
		   if(qty_code == 500){document.product_form.price.value = 29000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 33000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 62000 + $add}
      }
     else if(size_code == "95x60")
      {
		   if(qty_code == 500){document.product_form.price.value = 30000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 35000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 65000 + $add}
      }
     else if(size_code == "90x75" || size_code == "95x70" || size_code == "95x80" || size_code == "100x55")
      {
		   if(qty_code == 500){document.product_form.price.value = 31000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 36000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 67000 + $add}
      }
     else if(size_code == "100x65" || size_code == "100x75")
      {
		   if(qty_code == 500){document.product_form.price.value = 32000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 37000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 69000 + $add}
      }
     else if(size_code == "100x80")
      {
		   if(qty_code == 500){document.product_form.price.value = 34000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 39000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 73000 + $add}
      }
     else if(size_code == "84x114")
      {
		   if(qty_code == 500){document.product_form.price.value = 37000 + $add}
		   if(qty_code == 1000){document.product_form.price.value = 43000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 80000 + $add}
      }
  } // function

//-->
</SCRIPT>

<? include_once "footer.php";?>
