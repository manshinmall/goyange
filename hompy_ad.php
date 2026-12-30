<?php include "header.php"; ?>

<?php
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>


   <Td align=center valign=top>

<!--- 내용시작 ------->


<!----- 중간 상단 배너 
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=2></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=650 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>받은 쪽지보기</b></td>
          </tr>
          <tr><td height=10></td></tr>
          <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 홈페이지 제작서비스</td></tr>
        </TABLE>
// 중간 상단 배너 ---->


  <table border=0 bordercolor=red width="660" align="center" bgcolor=#ffffff cellspacing=0 cellpadding=0> 
    <tr>
       <td align=center><img src="img/proa_hompy_banner.gif"></td>
    </tr>
    <tr><td height=10></td></tr>
    <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 홈페이지 제작서비스&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>
  

              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>

              <table border=0 valign=top cellpadding=0 cellspacing=0 width=600 align=center>
                 <tr>
                   <TD>
                                <table border=0 valign=top cellpadding=0 cellspacing=0 width=100% align=center>
                                   <tr><td align=center><a href="http://educlub.woweb.net/school/index.php" target='_blank'><img src="img/proa_hompy_littlebanner_hak.gif" border=0></a></td></tr>
                                </table>
                      <table border=1 bordercolor=lightgrey valign=top cellpadding=0 cellspacing=0 width=220 align=center>
                         <tr>
                           <td align=center valign=top>
                                <table border=0 valign=top cellpadding=0 cellspacing=0 width=100% align=center>
                                   <tr><td align=center height=20><a href="http://educlub.woweb.net/school/index.php" target='_blank'><b>[ 학원/교회용 홈페이지 ]</a></b></td></tr>
                                   <tr><td align=center height=20><font color=gray>달란트기능/일정관리/포인트기능 등</font></td></tr>
                                </table>
                           </td>
                         </tr>
                      </table>
                   </TD>
                   <TD>
                                <table border=0 valign=top cellpadding=0 cellspacing=0 width=100% align=center>
                                   <tr><td align=center><a href="http://bimchi.woweb.net/g411/index.php" target='_blank'><img src="img/proa_hompy_littlebanner_com.gif" border=0></a></td></tr>
                                </table>
                      <table border=1 bordercolor=lightgrey valign=top cellpadding=0 cellspacing=0 width=220 align=center>
                         <tr>
                           <td align=center valign=top>
                                <table border=0 valign=top cellpadding=0 cellspacing=0 width=100% align=center>
                                   <tr><td align=center height=20><a href="http://bimchi.woweb.net/g411/index.php" target='_blank'><b>[ 회사용홈페이지 ]</a></b></td></tr>
                                   <tr><td align=center height=20><font color=gray>회사소개/제품소개/갤러리/상담게시판</font></td></tr>
                                </table>
                           </td>
                         </tr>
                      </table>
                   </TD>
                 </tr>
                 <tr><td height=20></td></tr>
                 <tr>
                   <TD>
                                <table border=0 valign=top cellpadding=0 cellspacing=0 width=100% align=center>
                                   <tr><td align=center><a href="http://dallant.woweb.net/sample01/index.php" target='_blank'><img src="img/proa_homepy_sample01.gif" border=0></a></td></tr>
                                </table>
                      <table border=1 bordercolor=lightgrey valign=top cellpadding=0 cellspacing=0 width=220 align=center>
                         <tr>
                           <td align=center valign=top>
                                <table border=0 valign=top cellpadding=0 cellspacing=0 width=100% align=center>
                                   <tr><td align=center height=20><a href="http://santacall.woweb.net/school/" target='_blank'><b>[회사용] 홈페이지샘플01</a></b></td></tr>
                                   <tr><td align=center height=20><font color=gray>회사홍보용에 적합한 포맷</font></td></tr>
                                </table>
                           </td>
                         </tr>
                      </table>
                   </TD>
                   <TD>
                                
                   </TD>
                 </tr>
              </table>
<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>

<br>

<!--<p align=center><a href="http://www.dallant.co.cc" target="_blank"><img src="img/ad_dallantmall.gif" border=0></a></p>-->

<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
    mysql_close($connect);  
    include_once "footer.php"; 
?> 