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
	if (product_form.kind_code.value == "null"){ 
	  alert ("재질을 선택하세요.") ;
	  product_form.kind_code.focus () ;
	  return false;
	}
	else if (product_form.size_code.value == "null"){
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
          <img src="img/sticker_parking.gif" name="img">
       <TR><TD background="img/down.gif" width=655 height=14>
       </TD></TR>
     </table>

<FORM id="product_form" name="product_form" method="post" enctype="multipart/form-data" style='margin:0px'>
            <input type=hidden name=paper_code value='투명데드롱'>
            <input type=hidden name=product_num value='1'>
            <input type=hidden name=chu1000 value='<?=$chu1000?>'>

  <TAble border=0 width=620 bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr><td align=right colspan=4 height=30><a href="main.htm">메인화면</a> >> <a href="sticker.php?cata=sticker&chu1000=<?=$chu1000?>">스티커</a> >> 주차스티커</b></td></tr>
    <TR>
      <TD width=<?=$leftwidth?>></TD>
      <TD valign=top>  
  <table border=0 width=<?=$tablewidth?> bordercolor=#fgfgfg cellspacing='0' cellpadding='0'>
    <tr>
       <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제품분류  
       <td bgcolor="ffffff" style="padding-left:5px">
							<select name="kind_code" onChange="javascript:size_change();qty_change();CostChange();chImg();cm();">
          		  <option value="null" selected>:::::선택하세요:::::</option>
          			<option value="주차Sticker(사각형)">주차스티커(사각형)</option>
          			<option value="주차Sticker(원형)">주차스티커(원형)</option>
          			<option value="주차Sticker(타원형)">주차스티커(타원형)</option>
<script>
 function chImg(){
  if(document.product_form.kind_code.value == "일반사각스티커") {document.images.img.src = "img/sticker_ilbansagak.gif" ; }
  else if(document.product_form.kind_code.value == "도무송스티커") {document.images.img.src = "img/sticker_domusongsagak.gif" ; }
  else if(document.product_form.kind_code.value == "null") {document.images.img.src = "img/sticker_sagak.gif" ; }
  }
</script>
              </select>
      <tr>
         <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>사이즈</td>
         <td bgcolor="ffffff" style="padding-left:5px">
							<select name="size_code" onChange="javascript:qty_change();CostChange();cm();">
							    <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function size_change(){													  
														   if(document.product_form.kind_code.value == "주차Sticker(사각형)")
														   {
															    document.product_form.size_code.options[0].value = "50x50";		document.product_form.size_code.options[0].text  = "50x50mm";
															    document.product_form.size_code.options[1].value = "55x55";		document.product_form.size_code.options[1].text  = "55x55mm";
															    document.product_form.size_code.options[2].value = "60x60";		document.product_form.size_code.options[2].text  = "60x60mm";
															    document.product_form.size_code.options[3].value = "65x65";		document.product_form.size_code.options[3].text  = "65x65mm";
															    document.product_form.size_code.options[4].value = "70x70";		document.product_form.size_code.options[4].text  = "70x70mm";
															    document.product_form.size_code.options[5].value = "75x75";		document.product_form.size_code.options[5].text  = "75x75mm";
															    document.product_form.size_code.options[6].value = "80x80";	  document.product_form.size_code.options[6].text  = "80x80mm";
															    document.product_form.size_code.options[7].value = "85x85";	  document.product_form.size_code.options[7].text  = "85x85mm";
															    document.product_form.size_code.options[8].value = "90x90";	  document.product_form.size_code.options[8].text  = "90x90mm";
															    document.product_form.size_code.options[9].value = "95x95";	  document.product_form.size_code.options[9].text  = "95x95mm";
															    document.product_form.size_code.options[10].value = "100x100";	document.product_form.size_code.options[10].text  = "100x100mm";
															    document.product_form.size_code.options[11].value = "105x105";	document.product_form.size_code.options[11].text  = "105x105mm";
															    document.product_form.size_code.options[12].value = "110x110";	document.product_form.size_code.options[12].text  = "110x110mm";
															    document.product_form.size_code.options[13].value = "115x115";	document.product_form.size_code.options[13].text  = "115x115mm";
															    document.product_form.size_code.options[14].value = "120x120";	document.product_form.size_code.options[14].text  = "120x120mm";
															    document.product_form.size_code.value = "50x50"
														   }
														   else if(document.product_form.kind_code.value == "주차Sticker(원형)")
	  													  {
															    document.product_form.size_code.options[0].value = "50x50";		document.product_form.size_code.options[0].text  = "50x50mm";
															    document.product_form.size_code.options[1].value = "55x55";		document.product_form.size_code.options[1].text  = "55x55mm";
															    document.product_form.size_code.options[2].value = "60x60";		document.product_form.size_code.options[2].text  = "60x60mm";
															    document.product_form.size_code.options[3].value = "65x65";		document.product_form.size_code.options[3].text  = "65x65mm";
															    document.product_form.size_code.options[4].value = "70x70";		document.product_form.size_code.options[4].text  = "70x70mm";
															    document.product_form.size_code.options[5].value = "75x75";		document.product_form.size_code.options[5].text  = "75x75mm";
															    document.product_form.size_code.options[6].value = "80x80";	  document.product_form.size_code.options[6].text  = "80x80mm";
															    document.product_form.size_code.options[7].value = "85x85";	  document.product_form.size_code.options[7].text  = "85x85mm";
															    document.product_form.size_code.options[8].value = "90x90";	  document.product_form.size_code.options[8].text  = "90x90mm";
															    document.product_form.size_code.options[9].value = "95x95";	  document.product_form.size_code.options[9].text  = "95x95mm";
															    document.product_form.size_code.options[10].value = "100x100";	document.product_form.size_code.options[10].text  = "100x100mm";
															    document.product_form.size_code.options[11].value = "105x105";	document.product_form.size_code.options[11].text  = "105x105mm";
															    document.product_form.size_code.options[12].value = "110x110";	document.product_form.size_code.options[12].text  = "110x110mm";
															    document.product_form.size_code.options[13].value = "115x115";	document.product_form.size_code.options[13].text  = "115x115mm";
															    document.product_form.size_code.options[14].value = "120x120";	document.product_form.size_code.options[14].text  = "120x120mm";
															    document.product_form.size_code.value = "50x50"
														   }
														   else if(document.product_form.kind_code.value == "주차Sticker(타원형)")
	  													  {
															    document.product_form.size_code.options[0].value = "60x40";		document.product_form.size_code.options[0].text  = "60x40mm";
															    document.product_form.size_code.options[1].value = "70x50";		document.product_form.size_code.options[1].text  = "70x50mm";
															    document.product_form.size_code.options[2].value = "80x60";		document.product_form.size_code.options[2].text  = "80x60mm";
															    document.product_form.size_code.options[3].value = "90x70";		document.product_form.size_code.options[3].text  = "90x70mm";
															    document.product_form.size_code.options[4].value = "100x80";	document.product_form.size_code.options[4].text  = "100x80mm";
															    document.product_form.size_code.options[5].value = "110x90";	document.product_form.size_code.options[5].text  = "110x90mm";
															    document.product_form.size_code.options[6].value = "null";	  document.product_form.size_code.options[6].text  = "-------------";
															    document.product_form.size_code.options[7].value = "null";	  document.product_form.size_code.options[7].text  = "-------------";
															    document.product_form.size_code.options[8].value = "null";	  document.product_form.size_code.options[8].text  = "-------------";
															    document.product_form.size_code.options[9].value = "null";	  document.product_form.size_code.options[9].text  = "-------------";
															    document.product_form.size_code.options[10].value = "null";	  document.product_form.size_code.options[10].text  = "-------------";
															    document.product_form.size_code.options[11].value = "null";	  document.product_form.size_code.options[11].text  = "-------------";
															    document.product_form.size_code.options[12].value = "null";	  document.product_form.size_code.options[12].text  = "-------------";
															    document.product_form.size_code.options[13].value = "null";	  document.product_form.size_code.options[13].text  = "-------------";
															    document.product_form.size_code.options[14].value = "null";	  document.product_form.size_code.options[14].text  = "-------------";
															    document.product_form.size_code.value = "60x40"
														   }
													   }
													  //-->
													  </SCRIPT>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  <option value="0">-------------</option>	  <option value="0">-------------</option>    <option value="0">-------------</option>
													  </select>

        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>재질</td>
           <td bgcolor="ffffff" style="padding-left:5px"> <b>투명데드롱 주차스티커</b>

        <tr> 
           <td width=<?=$width?> height="30" bgcolor="FAFAFA" style="padding-left:10px"><li>제작수량 </td>
           <td bgcolor="ffffff" style="padding-left:5px">
							 <select name="qty_code" onChange="javascript:CostChange();cm();">
													  <SCRIPT LANGUAGE="JavaScript">
													  <!--
													  function qty_change()
													  {
												   if(document.product_form.kind_code.value == "주차Sticker(사각형)")
														 {
															  document.product_form.qty_code.options[0].value	= "1000";			  document.product_form.qty_code.options[0].text	= "1000";
															  document.product_form.qty_code.options[1].value	= "2000";			  document.product_form.qty_code.options[1].text	= "2000";
															  document.product_form.qty_code.options[2].value	= "3000";			  document.product_form.qty_code.options[2].text	= "3000";
															  document.product_form.qty_code.value = "1000"
 													    }
												   else if(document.product_form.kind_code.value == "주차Sticker(원형)")
														 {
															  document.product_form.qty_code.options[0].value	= "1000";			  document.product_form.qty_code.options[0].text	= "1000";
															  document.product_form.qty_code.options[1].value	= "2000";			  document.product_form.qty_code.options[1].text	= "2000";
															  document.product_form.qty_code.options[2].value	= "3000";			  document.product_form.qty_code.options[2].text	= "3000";
															  document.product_form.qty_code.value = "1000"
 													    }
												   else if(document.product_form.kind_code.value == "주차Sticker(타원형)")
														 {
															  document.product_form.qty_code.options[0].value	= "1000";			  document.product_form.qty_code.options[0].text	= "1000";
															  document.product_form.qty_code.options[1].value	= "2000";			  document.product_form.qty_code.options[1].text	= "2000";
															  document.product_form.qty_code.options[2].value	= "3000";			  document.product_form.qty_code.options[2].text	= "3000";
															  document.product_form.qty_code.value = "1000"
 													    }
													   } //
													  //-->
													  </SCRIPT>
														<option value="0">-------------</option>				<option value="0">-------------</option>
														<option value="0">-------------</option>				<option value="0">-------------</option>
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
            <textarea name="memo" rows="5" cols="38"  onChange="CheckStrLen('100',this);" onKeyUp="CheckStrLen('100',this);"></textarea>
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
  kind_code	= document.product_form.kind_code.value;
  size_code	= document.product_form.size_code.value;
  qty_code	= document.product_form.qty_code.value;

  <?if($_SESSION['chu1000'] == "printmong" || $_SESSION['chu1000'] == "hunminprint"){?>
     $add = 7000;
  <?}else{?>
     $add = 0;
  <?}?>

  if(kind_code == "주차Sticker(사각형)" || kind_code == "주차Sticker(원형)"){ 
     if(size_code == "50x50") {
		   if(qty_code == 1000){document.product_form.price.value = 55000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 105000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 150000 + $add}
      }
     else if(size_code == "55x55") {
		   if(qty_code == 1000){document.product_form.price.value = 60000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 115000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 175000 + $add}
      } 
     else if(size_code == "60x60") {
		   if(qty_code == 1000){document.product_form.price.value = 65000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 125000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 180000 + $add}
      } 
     else if(size_code == "65x65") {
		   if(qty_code == 1000){document.product_form.price.value = 70000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 135000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 195000 + $add}
      } 
     else if(size_code == "70x70") {
		   if(qty_code == 1000){document.product_form.price.value = 75000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 145000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 210000 + $add}
      } 
     else if(size_code == "75x75") {
		   if(qty_code == 1000){document.product_form.price.value = 80000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 155000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 225000 + $add}
      }
     else if(size_code == "80x80") {
		   if(qty_code == 1000){document.product_form.price.value = 85000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 165000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 240000 + $add}
      }
     else if(size_code == "85x85") {
		   if(qty_code == 1000){document.product_form.price.value = 90000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 175000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 255000 + $add}
      }
     else if(size_code == "90x90") {
		   if(qty_code == 1000){document.product_form.price.value = 95000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 185000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 270000 + $add}
      }
     else if(size_code == "95x95") {
		   if(qty_code == 1000){document.product_form.price.value = 100000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 195000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 285000 + $add}
      }
     else if(size_code == "100x100") {
		   if(qty_code == 1000){document.product_form.price.value = 105000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 205000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 300000 + $add}
      }
     else if(size_code == "105x105") {
		   if(qty_code == 1000){document.product_form.price.value = 115000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 225000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 330000 + $add}
      }
     else if(size_code == "110x110") {
		   if(qty_code == 1000){document.product_form.price.value = 125000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 245000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 360000 + $add}
      }
     else if(size_code == "115x115") {
		   if(qty_code == 1000){document.product_form.price.value = 132000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 259000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 381000 + $add}
      }
     else if(size_code == "120x120") {
		   if(qty_code == 1000){document.product_form.price.value = 137000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 269000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 396000 + $add}
      }
		} // kind_code

  if(kind_code == "주차Sticker(타원형)"){ 
     if(size_code == "60x40") {
		   if(qty_code == 1000){document.product_form.price.value = 55000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 105000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 150000 + $add}
      }
     else if(size_code == "70x50") {
		   if(qty_code == 1000){document.product_form.price.value = 65000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 125000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 180000 + $add}
      }
     else if(size_code == "80x60") {
		   if(qty_code == 1000){document.product_form.price.value = 75000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 145000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 210000 + $add}
      }
     else if(size_code == "90x70") {
		   if(qty_code == 1000){document.product_form.price.value = 85000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 165000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 240000 + $add}
      }
     else if(size_code == "100x80") {
		   if(qty_code == 1000){document.product_form.price.value = 95000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 185000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 270000 + $add}
      }
     else if(size_code == "110x90") {
		   if(qty_code == 1000){document.product_form.price.value = 105000 + $add}
		   if(qty_code == 2000){document.product_form.price.value = 205000 + $add}
		   if(qty_code == 3000){document.product_form.price.value = 300000 + $add}
      }
		} // kind_code

  } // function

//-->
</SCRIPT>

<? include_once "footer.php";?>
