<? include_once "header.php"; ?>


   <Td align=center valign=top>
      <!----- 중간내용  ------>

<?
	$query = "select * from Go_member ";
	$result = mysql_query($query, $connect);
	$data = mysql_fetch_array($result);

?>

<!----- 중간 상단 배너
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="100%" border="0">
          <TR>
           <TD> 
            <img src="img/cscenter_banner.gif"></td> <==== 상단이미지 부분 
          </TR>
          <TR><TD height=10></TD></TR>
        </TABLE>
// 중간 상단 배너 -------->



        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="610" border="0">
          <TR><TD height=0></TD></TR>
<? 
  if ($_SESSION['member_id'] == "bimchi") {
  echo("        <TR> ");
  echo("            <TD> <p align=center><a href='sample_write.php'>샘플입력</a> | <a href='sample_edit.php?no=$no'>샘플수정</a> | &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href='sample_delete.php?no=$no&member_id=$member_id'><font color=red>삭제하기</font></a></p> </TD> ");
  echo("          </TR> ");
  }
?>
        </TABLE>


<!---------  이미지크기만큼 새창열기 자스 --------->
<script language="javascript">
<!--
function view(what) { 
var imgwin = window.open("",'WIN','scrollbars=no,status=no,toolbar=no,resizable=yes,location=no,menu=no,width=10,height=10'); 
imgwin.focus(); 
imgwin.document.open(); 

imgwin.document.write("<html>\n"); 
imgwin.document.write("<head>\n"); 
imgwin.document.write("<title>이미지확대보기</title>\n"); //오픈창 타이틀 이름 지정하는 부분
imgwin.document.write("<sc"+"ript>\n"); 
imgwin.document.write("function resize() {\n"); 
imgwin.document.write("pic = document.il;\n"); 
//imgwin.document.write("alert(eval(pic).height);\n"); 
imgwin.document.write("if (eval(pic).height) { var name = navigator.appName\n"); 
imgwin.document.write(" if (name == 'Microsoft Internet Explorer') { myHeight = eval(pic).height + 36; myWidth = eval(pic).width + 10;\n"); 
imgwin.document.write(" } else { myHeight = eval(pic).height + 36; myWidth = eval(pic).width + 10; }\n"); 
imgwin.document.write(" clearTimeout();\n"); 
imgwin.document.write(" var height = screen.height;\n"); 
imgwin.document.write(" var width = screen.width;\n"); 
imgwin.document.write(" var leftpos = width / 2 - myWidth / 2;\n"); 
imgwin.document.write(" var toppos = height / 2 - myHeight / 2; \n"); 
imgwin.document.write(" self.moveTo(leftpos, toppos);\n"); 
imgwin.document.write(" self.resizeTo(myWidth, myHeight+60);\n"); 
imgwin.document.write("}else setTimeOut(resize(), 100);}\n"); 
imgwin.document.write("</sc"+"ript>\n");
imgwin.document.write("</head>\n"); 

imgwin.document.write('<body topmargin="0" leftmargin="0" marginheight="0" marginwidth="0" bgcolor="#FFFFFF">\n');
imgwin.document.write("<img border=0 align=center src="+what+" xwidth=100 xheight=9 name=il onload='resize();'>\n"); 
imgwin.document.write("</body>\n");

imgwin.document.write("</html>\n"); 
imgwin.document.close(); 
}
//-->
</script>
<!---------//  이미지크기만큼 새창열기 자스 --------->

<?
  $query = "select * from Go_sample where no=$no " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
?>

<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b><?=$data['cata']?> 샘플보기</b></td>
          </tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->


              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>


<? if($data['cata'] == "명함") { ?>

<TABLE border=0 bordercolor=lightgrey align="center" width="610" bgcolor="" cellpadding=0 cellspacing=0>
     <tr>
        <td colspan=2 bgcolor="#ffffff">
           <TABLE border=0 bordercolor=lightgrey align="center" width="550" bgcolor="#ffffff">
              <tr height=35>
                 <td align=center valign=bottom><b>[ <?=$data['pum']?> ]</b></td>
              </tr>
              <TR>
         <? $data['memo'] = str_replace(" ", "&nbsp;", $data['memo']); ?>
                 <td valign=top><br><?=nl2br($data['memo'])?></td>
              </TR>
           </TABLE>
           <TABLE border=0 bordercolor=lightgrey align="center">
              <tr>
  <? $__up = trim($data['upfile']); $__lk = trim($data['link']); $__local = '';
      if($__up !== '' && is_file(__DIR__ . '/upfile/' . $__up)) $__local = 'upfile/' . $__up;
      elseif($__lk !== '' && preg_match('#^(?:https?://)?bimchi\.woweb\.net/goprint/(.+)$#i', $__lk, $__m) && is_file(__DIR__ . '/' . trim($__m[1]))) $__local = trim($__m[1]);
  ?>
  <? if($__local !== '') { ?> <td align=center><img src="<?= $__local ?>"></td>
  <? } else { ?> <td align=center><div style="width:450px;height:150px;line-height:150px;background:#f2f2f2;color:#888;font-size:13px;border:1px solid #ddd;">샘플 이미지 준비중</div></td> <? } ?>
              </tr>
              <tr><td height=20></td></tr>
           </TABLE>
        </td>
     </tr>
</TABLE>

<? } else { ?>

<TABLE border=0 bordercolor=lightgrey align="center" width="610" bgcolor="" cellpadding=0 cellspacing=0>
     <tr>
        <td colspan=2 bgcolor="#ffffff">
           <TABLE border=0 bordercolor=lightgrey align="center" width="550" bgcolor="#ffffff">
              <tr height=35>
                 <td align=center valign=bottom><b>[ <?=$data['pum']?> ]</b></td>
              </tr>
              <TR>
         <? $data['memo'] = str_replace(" ", "&nbsp;", $data['memo']); ?>
                 <td valign=top><br><?=nl2br($data['memo'])?></td>
              </TR>
           </TABLE>
           <TABLE border=0 bordercolor=lightgrey align="center" width="550">
              <tr>
  <? $__up = trim($data['upfile']); $__lk = trim($data['link']); $__local = '';
      if($__up !== '' && is_file(__DIR__ . '/upfile/' . $__up)) $__local = 'upfile/' . $__up;
      elseif($__lk !== '' && preg_match('#^(?:https?://)?bimchi\.woweb\.net/goprint/(.+)$#i', $__lk, $__m) && is_file(__DIR__ . '/' . trim($__m[1]))) $__local = trim($__m[1]);
  ?>
  <? if($__local !== '') { ?> <td align=center><img src="<?= $__local ?>"></td>
  <? } else { ?> <td align=center><div style="width:450px;height:150px;line-height:150px;background:#f2f2f2;color:#888;font-size:13px;border:1px solid #ddd;">샘플 이미지 준비중</div></td> <? } ?>
              </tr>
              <tr><td height=20></td></tr>
           </TABLE>
        </td>
     </tr>
</TABLE>

<? } ?>

<p align=center><a href="javascript:history.back(3);"><img src="img/list.gif" border=0></a></p>


<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>


      <!-----// 중간내용  ------>
           </Td>
         </tr>
       </table>    
    </TD>

<?
   include_once "footer.php";
?> 