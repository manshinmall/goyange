<?php 
//   session_start();
//   include "lib/func.php";
//   $connect = dbconn();
   $wid = 180 ;
?>
<!-- 공지 -->
<table><tr><td width="130">&nbsp;</td><td><a href="gongji_list.php"><font color="gray">>>more</font></a></td></tr></table>
<TABLE border=0 align="center" width="<?=$wid?>" cellpadding="0" cellspacing="0">
<!---- 삭제
   <tr><td height=5></td></tr>
   <tr><td><a href="gongji_list.php"><img src="img/title_gongji.gif" border=0></a></td></tr>
//-------->
   <tr><td height=5></td></tr>
   <tr align="center">
      <td>
<?php
  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_gongji where cata != 'relay' and cata != 'lotto' ";
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

   // 공지사항 한화면에 표시될 페이지수 
  $pagenumber = 5; 

  // 총페이지수 
  $pages = ceil($total / $pagenumber);

  // 시작변수 
  $ss = $pagenumber * ($start-1); 
?>

<?php
  $q = "select * from Go_gongji where cata != 'relay' and cata != 'lotto' order by no desc" ; 
  $q .= " limit $ss, $pagenumber"; 
  $r = mysql_query($q, $connect); 
  while($d = mysql_fetch_array($r)){

 // substr 끝에 물음표 삭제
  $subject = substr($d['subject'],0,32);
  preg_match('/^([\x00-\x7e]|.{2})*/', $subject, $z); 
  $subject = $z[0];
?>    
    
<TABLE border=0 align="center" width="<?=$wid?>" cellpadding="0" cellspacing="0">
   <tr align="center" height="23" valign=middle>
	      <td width="" align=left>
	         &nbsp;&nbsp;<img src="/img/icon_new.gif">
	                     <a href='gongji_view.php?no=<?=$d['no']?>'><font color='gray'><?=$subject?></font></a>
	      </td>
   <tr><td background="img/dot.gif" width=150></td></tr>
   </tr>

  </TABLE>  
  
<?php  }  ?>  

	   </td>
   </tr>
  </TABLE>  
<!--// 공지 -->