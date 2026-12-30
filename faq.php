<?php include "header.php"; ?>

<?php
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

			<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="334">&nbsp;&nbsp;&nbsp;&nbsp;<img src="img/tt_top100.gif"></td>
              </tr>
              <tr><td align="center"><img src="img/sub_bar_line.gif"></td></tr>
            </table>
          </td>
        </tr>
        <tr>
<?php if($_SESSION['chu1000'] == "printmong"){ ?>
          <td align="center"><img src="img/cscenter_banner_printmong.gif"></td>
<?php }else{?>
          <td align="center">
            <div style="border:1px solid #dbe3ef; border-radius:12px; background:#fff; padding:28px 24px; display:flex; width:100%; box-sizing:border-box; align-items:center; justify-content:space-evenly; gap:16px; box-shadow:0 4px 12px rgba(10,31,78,.05);">
              <div style="display:flex; align-items:center; gap:14px; flex:1; justify-content:center;">
                <span style="font-size:36px;">📞</span>
                <div>
                  <div style="font-size:28px; font-weight:800; color:#0a2f6a; letter-spacing:0.5px;">010-7588-1808</div>
                  <div style="font-size:14px; color:#6b7280; margin-top:4px;">궁금하신 내용은 문의주시기 바랍니다.</div>
                </div>
              </div>
              <div style="width:1px; height:64px; background:#e5eaf2; flex:0 0 1px;"></div>
              <div style="display:flex; align-items:center; gap:14px; flex:1; justify-content:center;">
                <span style="font-size:36px;">✉️</span>
                <div>
                  <div style="font-size:24px; font-weight:800; color:#0a3a8a;">smoney@paran.com</div>
                  <div style="font-size:14px; color:#6b7280; margin-top:4px;">이메일로 보내주시면 실시간 확인하여 더욱 편리합니다.</div>
                </div>
              </div>
            </div>
          </td>
<?php }?>
        </tr>
      </table>

			<table width="660" border="0" cellspacing="0" cellpadding="0">
       <tr><td height="20"></td></tr>
       <tr>
         <td align="center">

<?php
         $fconnect = dbconn();
         $fres = mysql_query("SELECT wr_id, wr_subject, wr_content, wr_name, wr_datetime FROM g4_write_goprint_faq ORDER BY wr_id", $fconnect);
         if ($fres) {
           while ($frow = mysql_fetch_assoc($fres)) {
             echo '<div style="border:1px solid #dbe3ef; border-radius:12px; background:#fff; padding:18px 20px; margin-bottom:14px; box-shadow:0 4px 12px rgba(10,31,78,.05);">';
             echo '<h3 style="margin:0 0 10px; font-size:16px; font-weight:800; color:#0a2f6a;">' . htmlspecialchars($frow['wr_subject'], ENT_QUOTES, 'UTF-8') . '</h3>';
             echo '<div style="font-size:14px; line-height:1.75; color:#1f2937; white-space:pre-wrap;">' . htmlspecialchars($frow['wr_content'], ENT_QUOTES, 'UTF-8') . '</div>';
             echo '</div>';
           }
         }
         mysql_close($fconnect);
        ?>

         </td>
       </tr>
      </table>





<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
    include_once "footer.php"; 
?> 