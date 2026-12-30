<?php
  header("Content-Type: text/html; charset=utf-8");
?>
<script language="JavaScript"> 
<!-- 
function setCookie( name, value, expiredays )
{
 var todayDate = new Date();
 todayDate.setDate( todayDate.getDate() + expiredays );
 document.cookie = name + "=" + escape( value ) + "; path=/; expires=" + todayDate.toGMTString() + ";"
}

function setNoPop(){
 if(document.popform.nopop.checked == true){
  setCookie("mydomainPopCookie", "no" , 1);    // 사이트에 따라 변경될 부분(사이트명 팝업설정 쿠키변수)
 }else{
  setCookie("mydomainPopCookie", "no" , -1);    // 사이트에 따라 변경될 부분(사이트명 팝업설정 쿠키변수)
 }
}
//-->
</script>


<table width="400" height="620" border="0" cellspacing="0" cellpadding="0" background="img/popup.jpg">
  <form name="popform">
  <tr>
    <td align="center" valign="bottom" style="padding-bottom:4px; ">
      <input type="checkbox" name="nopop" onClick="setNoPop();">&nbsp;<span style="cursor:hand;" onClick="parent.layerHide('layer01');"><b><font color=white size=2>오늘 하루 이창을 열지 않음</font></b></span>
    </td>
  </tr>
  </form>
</table>
