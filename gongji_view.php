<?php include_once "header.php"; ?>

<?php
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>



   <Td align=center valign=top>

<!--- 내용시작 ------->

<!----- 중간 상단 배너 
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=3></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=600 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>공지사항</b></td>
          </tr>
          <tr><td height=15></td></tr>
          <tr><td align=right><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 공지게시판</td></tr>
        </TABLE>
// 중간 상단 배너 ---->

  <table border=0 bordercolor=red width="660" align="center" bgcolor=#f9f9f9 cellspacing=0 cellpadding=0> 
    <tr>
       <td align=center><img src="img/mmb-gongji.gif"></td>
    </tr>
    <tr><td height=10></td></tr>
    <tr><td align=right colspan=20><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 공지게시판&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
  </table>

              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>

<br>


<?php
  $query = "select * from Go_gongji where no = '$no' " ; 
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result)
?> 

<TABLE border=0 bordercolor=lightgrey align="center" width="620" cellpadding=2 cellspacing=3 bgcolor=white>

     <tr height=30>
        <td width="%" align=center bgcolor='#EEF2FE'><b>제&nbsp;&nbsp;목</b></td>     <td>&nbsp;&nbsp;&nbsp;&nbsp;<?= $data['subject']?></td>	 
     </tr>
   <tr height="1">
     <td colspan="2" height="1" background="img/dotline.gif"></td>
   </tr>
<!--
     <tr height=30>
	      <td width="8%" align=center bgcolor='#EEF2FE'><b>조회수</b></td>              <td>&nbsp;&nbsp;&nbsp;&nbsp;<?= $data['count']?></td>
   </tr>
   <tr height="1">
     <td colspan="2" height="1" background="img/dotline.gif"></td>
   </tr>
--->
     <tr height=30>
	      <td width="15%" align=center bgcolor='#EEF2FE'><b>등록일</b></td>             <td>&nbsp;&nbsp;&nbsp;&nbsp;<?=substr($data['regdate'],0,10)?></td>
   </tr>
   <tr height="1">
     <td colspan="2" height="1" background="img/dotline.gif"></td>
   </tr>
   </tr>
	      <td colspan=2>
	      <table width=90% border=0 align=center>
          <tr>
             <td height="100" valign=top><br><?=nl2br($data['memo'])?><br></td>
          </tr>
          <tr><td height=20></td></tr>
	      </table>
	      </td>
   </tr>
</TABLE>

<table width=620 border=0>
 <tr>
   <td align=right width=320>&nbsp;&nbsp;&nbsp;<a href='gongji_list.php'><img src='img/list.gif' border=0></a></td>
<?php if ($member_id == "bimchi" || $member_id == "chandjs") { ?>
   <td align=right>&nbsp;&nbsp;&nbsp;<a href='gongji_edit.php?no=<?=$no?>'><img src='img/modify.gif' border=0></a>
   &nbsp;<a href='delete_gongji_list.php?no=<?=$no?>'><img src='img/delete.gif' border=0></a>
   &nbsp;<a href='gongji_write.php'><img src='img/write.gif' border=0></a>
<?php } else { echo "&nbsp;"; }?>
   </td>
 </tr>
</table>


<br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>


<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
  // 조회수 올리기
  $cnt = $data['count'];
  $count = $cnt + 5 ;
  $q2 = "update Go_gongji set
            count='$count'
            where no='$no' ";
	mysql_query($q2, $connect); 

    mysql_close($connect);
    include_once "footer.php"; 
?> 