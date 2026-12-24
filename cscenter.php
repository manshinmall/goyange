<? include_once "header.php"; ?>



<script>
  function kim() {
	if (frm.name.value == ""){ 
	  alert ("이름을 입력하세요.") ;
	  frm.name.focus () ;
	  return false;
  }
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


           <Td align=center valign=top>
      <!----- 중간내용  ------>       






  <table border=0 bordercolor=red width="660" align="center" cellspacing=0 cellpadding=0> 
<!----
    <tr>
       <td align=center><img src="img/proa_join_up_banner.gif" width="654" height="220"></td>
    </tr>
    <tr><td height=10></td></tr>
//---->
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 고객센터&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>




<br>

			<table width="661" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td><table width="661" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="334">&nbsp;&nbsp;&nbsp;&nbsp;<img src="img/tt_top10_1.gif"></td>
              </tr>
              <tr><td align="center"><img src="img/sub_bar_line.gif"></td></tr>
            </table>
          </td>
        </tr>
      </table>


			<table width="660" border="0" cellspacing="0" cellpadding="0">
       <tr><td height="20"></td></tr>
       <tr>
         <td align="center">

<div class="m-panel-box"><h3>간편 견적 문의</h3>
<div style="width:100%; margin:16px auto 18px; display:flex; flex-wrap:wrap; gap:14px; justify-content:center;">
  <a href="tel:01075881808" style="flex:1 1 300px; max-width:420px; text-decoration:none; box-sizing:border-box; padding:20px 22px; border-radius:18px; background:linear-gradient(135deg,#0a3d8f,#1565d8); color:#fff; display:flex; align-items:center; gap:14px; box-shadow:0 10px 24px rgba(21,101,216,.30);">
    <span style="flex:0 0 auto; display:inline-flex; align-items:center; justify-content:center; width:56px; height:56px; border-radius:50%; background:rgba(255,255,255,.18);">
      <svg width="30" height="30" viewBox="0 0 24 24" aria-hidden="true"><path fill="#fff" d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.4 0 .7-.2 1l-2.3 2.2z"/></svg>
    </span>
    <span style="text-align:left; line-height:1.25;">
      <span style="display:block; font-size:15px; font-weight:800; color:rgba(255,255,255,.9); letter-spacing:.02em;">휴대폰 주문·상담</span>
      <strong style="display:block; font-size:32px; font-weight:900; color:#fff; letter-spacing:-.01em;">010-7588-1808</strong>
      <span style="display:block; font-size:13px; color:rgba(255,255,255,.85);">눌러서 바로 전화 상담</span>
    </span>
  </a>
  <div style="flex:1 1 300px; max-width:420px; box-sizing:border-box; padding:20px 22px; border-radius:18px; background:#FFFDE7; border:2px solid #FEE500; color:#3C1E1E; display:flex; align-items:center; gap:14px; box-shadow:0 10px 24px rgba(254,229,0,.28);">
    <span style="flex:0 0 auto; display:inline-flex; align-items:center; justify-content:center; width:56px; height:56px; border-radius:50%; background:#FEE500; box-shadow:0 2px 6px rgba(0,0,0,.10);">
      <svg width="30" height="30" viewBox="0 0 24 24" aria-hidden="true"><path fill="#3C1E1E" d="M12 3C6.9 3 2.8 6.2 2.8 10.1c0 2.5 1.6 4.7 4.1 6l-1 3.7c-.1.4.3.7.7.5l4.3-2.9c.4.05.8.08 1.1.08 5.1 0 9.2-3.2 9.2-7.1S17.1 3 12 3z"/></svg>
    </span>
    <span style="text-align:left; line-height:1.25;">
      <span style="display:block; font-size:15px; font-weight:800; color:#6b4a00; letter-spacing:.02em;">카카오톡 친구추가</span>
      <strong style="display:block; font-size:30px; font-weight:900; color:#000;">ID <span style="background:#FEE500; padding:2px 12px; border-radius:8px;">bimchi</span></strong>
      <span style="display:block; font-size:13px; color:#5b4636;">친구 추가 후 문의하시면 더 빠르게 상담해 드립니다</span>
    </span>
  </div>
</div>

<FORM class="m-est" name=frm action='estimate_post.php?cata=kim' method='post' onsubmit="return kim();">

<p style="margin-left:40px;" align=left><img src="img/estimate-text.gif"></p>
<TABLE border=0 cellpadding=0 cellspacing=0 align="center" width="500" style="margin:0 0 0 0" >
   	  <td width="620" colspan=8 height="6" background="img/pattern_blue.gif"><img src="img/space.gif" width="1" height="6"></td> 
	 </tr> 
 	 <tr class="boardtop_blue"> 
		  <td colspan=2 class="boardtop_blue">※ 견적문의하시면 입력하신 이메일이나 핸드폰문자로 견적을 보내드립니다.</td> 
	 </tr> 
   <tr><td height=5></td></tr>
   <tr height=35>
      <td width=130 class='bluebold'><li>성함 (또는 업체명)
      <td><input class="input_login" type=text name=name size=30 style="height:25px; border:1px solid #c8c8c8;">
   <tr height=35>
      <td width=130 class='bluebold'><li>핸드폰
      <td><input class="input_login" type=text name=hp size=30 style="height:25px; border:1px solid #c8c8c8;">
   <tr height=35>
      <td width=130 class='bluebold'><li>이메일
      <td><input class="input_login" type=text name=email size=30 style="height:25px; border:1px solid #c8c8c8;">
   <tr height=35>
      <td width=130 class='bluebold'><li>문의내용
      <td><textarea class="input_login" name=memo cols=53 rows=8 style="border:1px solid #c8c8c8;"></textarea>
  </TABLE>
<br><center><input type="submit" value='견적문의하기' onclick="return validate();" style="width:110px;height:30px;border:2px solid powderblue;background-color:#ffffff;"></center>
<p align=center><img src="img/estimate23-4.gif"></p>
</FORM></div>
         
         </td>
       </tr>
      </table>

<br>


                 </td>
                 </tr>
              </table>



      <!-----// 중간내용  ------>
           </Td>
         </tr>
       </table>    
    </TD>


<? include_once "footer.php";?>