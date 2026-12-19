<? include "header.php"; ?>

<?
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>


   <Td align=center valign=top>

<!--- 내용시작 ------->



  <table border=0 bordercolor=red width="660" align="center" cellspacing=0 cellpadding=0> 
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 자주묻는질문&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>
  
<br>

			<table width="661" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td><table width="661" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="334">&nbsp;&nbsp;&nbsp;&nbsp;<img src="img/tt_top100.gif"></td>
              </tr>
              <tr><td align="center"><img src="img/sub_bar_line.gif"></td></tr>
            </table>
          </td>
        </tr>
        <tr>
<? if($_SESSION['chu1000'] == "printmong"){ ?>
          <td align="center"><img src="img/cscenter_banner_printmong.gif"></td>
<?}else{?>
          <td align="center"><img src="img/cscenter_banner.gif"></td>
<?}?>
        </tr>
      </table>

			<table width="660" border="0" cellspacing="0" cellpadding="0">
       <tr><td height="20"></td></tr>
       <tr>
         <td align="center">

<iframe src='http://bimchi.woweb.net/printmall/bbs/board.php?bo_table=goprint_faq'
                  border='0'
                  frameBorder='0'
                  scrolling='auto'
                  width='650'
                  height='900'
                  align='center'
                  marginheight='0'
                  marginWidth='0'>
              </iframe>

         </td>
       </tr>
      </table>





<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?
    include_once "footer.php"; 
?> 