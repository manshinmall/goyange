<?php include_once "header.php"; ?>

<!---------- 아코디언 ------------>
<script type="text/javascript" src="lib/jquery-1.2.2.pack.js"></script>
<script type="text/javascript" src="lib/ddaccordion.js"></script>

<style type="text/css">
.mypets{ /*header of 1st demo*/
cursor: hand;
cursor: pointer;
padding: 2px 5px;
border: 0px solid gray;
background: #E1E1E1;
}

.openpet{ /*class added to contents of 1st demo when they are open*/
background: yellow;
}

.technology{ /*header of 2nd demo*/
cursor: hand;
cursor: pointer;
font: 13px gulim;
margin: 10px 0;
}


.openlanguage{ /*class added to contents of 2nd demo when they are open*/
color: green;
}

.closedlanguage{ /*class added to contents of 2nd demo when they are closed*/
color: red;
}

</style>

<script type="text/javascript">

//Initialize first demo:
ddaccordion.init({
	headerclass: "mypets", //Shared CSS class name of headers group
	contentclass: "thepet", //Shared CSS class name of contents group
	collapseprev: true, //Collapse previous content (so only one open at any time)? true/false 
	defaultexpanded: [0], //index of content(s) open by default [index1, index2, etc]. [] denotes no content.
	animatedefault: false, //Should contents open by default be animated into view?
	persiststate: true, //persist state of opened contents within browser session?
	toggleclass: ["", "openpet"], //Two CSS classes to be applied to the header when it's collapsed and expanded, respectively ["class1", "class2"]
	togglehtml: ["none", "", ""], //Additional HTML added to the header when it's collapsed and expanded, respectively  ["position", "html1", "html2"] (see docs)
	animatespeed: "fast", //speed of animation: "fast", "normal", or "slow"
	oninit:function(expandedindices){ //custom code to run when headers have initalized
		//do nothing
	},
	onopenclose:function(header, index, state, isclicked){ //custom code to run whenever a header is opened or closed
		//do nothing
	}
})

//Initialize 2nd demo:
ddaccordion.init({
	headerclass: "technology", //Shared CSS class name of headers group
	contentclass: "thelanguage", //Shared CSS class name of contents group
	collapseprev: false, //Collapse previous content (so only one open at any time)? true/false 
	defaultexpanded: [], //index of content(s) open by default [index1, index2, etc]. [] denotes no content.
	animatedefault: false, //Should contents open by default be animated into view?
	persiststate: false, //persist state of opened contents within browser session?
	toggleclass: ["closedlanguage", "openlanguage"], //Two CSS classes to be applied to the header when it's collapsed and expanded, respectively ["class1", "class2"]
	togglehtml: ["prefix", "<img src='/img/icon_new.gif' /> ", "<img src='/img/icon_new.gif' /> "], //Additional HTML added to the header when it's collapsed and expanded, respectively  ["position", "html1", "html2"] (see docs)
	animatespeed: "fast", //speed of animation: "fast", "normal", or "slow"
	oninit:function(expandedindices){ //custom code to run when headers have initalized
		//do nothing
	},
	onopenclose:function(header, index, state, isclicked){ //custom code to run whenever a header is opened or closed
		//do nothing
	}
})
</script>

<!----------// 아코디언 ------------>

<?php
  $leftwidth=150; // 좌측여백
  $tablewidth=270; // 테이블 전체넓이
  $width=80; // 테이블 좌측 넓이
?>



   <Td align=center valign=top>

<!--- 내용시작 ------->

<?php
  if(!$start) $start = 1; 

  // 전체 페이지 구하기 
  $query = "select count(*) from Go_gongji where cata != 'relay' and cata != 'lotto' ";
  if($Search_Text){
     		$query .= " and subject like '%$Search_Text%' "; 

  }
  $result = mysql_query($query, $connect); 
  $data = mysql_fetch_array($result);
  $total = $data[0];

  $query = "select * from Go_gongji where cata != 'relay' and cata != 'lotto' " ; 
  $r = mysql_query($query, $connect); 
  $d = mysql_fetch_array($r);



   // 한화면에 표시될 페이지수 
  $pagenum = 8; 

  // 총페이지수 
  $pages = ceil($total / $pagenum);

  // 시작변수 
  $s = $pagenum * ($start-1); 

?>




  <table border=0 bordercolor=red width="660" align="center" cellspacing=0 cellpadding=0> 
    <tr>
       <td align=center><img src="img/mmb-gongji.gif"></td>
    </tr>
    <tr><td height=10></td></tr>
  </table>



              <table border=0 valign=top cellpadding=0 cellspacing=0 width=632>
                 <tr>
                     <td background="img/sms_b_box01.gif" width=632 height=11 valign=top align=center>
                 </tr>
                 <tr>
                     <TD background="img/sms_b_box02.gif" width=632 valign=top align=center>




<TABLE border=0 bordercolor=blue align="center" width="600" cellpadding=0 cellspacing=0>
<?php if ($_SESSION['member_id'] == "bimchi") { ?>
     <tr>
        <td align=right colspan=5 height=30><a href="gongji_write.php">글쓰기</a></td>
     </tr>
<?php } else { echo "&nbsp;" ; } ?>

    <tr><td align=right colspan=20><img src="img/contents_img01.gif" align=absmiddle> <a href="main.htm">HOME</a> > 공지게시판&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td height=10></td></tr>
		<tr> 
				<td width="600" colspan=8 height="6" background="img/pattern_green.gif"><img src="img/space.gif" width="1" height="6"></td> 
		</tr> 
 		 <tr class="boardtop_green"> 
				<td width="8%" class="boardtop_green">No.</td> 
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
				<td width="" class="boardtop_green">공 지 내 용</td> 
				<td width="5" class="boardtop_green"><img src="img/bar_line_green.gif" width="5" height="30"></td> 
				<td width="15%" class="boardtop_green">등록인</td> 
	 </tr> 
  </TABLE>

<?php
  $query = "select * from Go_gongji where cata != 'relay' and cata != 'lotto' " ; 
	if($Search_Text){ 
     		$query .= " and subject like '%$Search_Text%' "; 
     		$href = "&Search_Text=$Search_Text"; 
  } 
  $query .= " order by no desc";  // 여기에 넣는게 맞음
  $query .= " limit $s, $pagenum"; 
//  echo $query; 
  $result = mysql_query($query, $connect); 
  $cnt = 0;
  while($data = mysql_fetch_array($result)){
?> 

<div>
  <table border=0 bordercolor=red width="600" align="center"> 
    <tr height=25 onMouseOver=this.style.backgroundColor='#dcebff' onMouseOut=this.style.backgroundColor='#ffffff'>
	      <td width="8%" align=center><?=$total - $cnt - (($start-1)*$pagenum) ?>	</td>
        <td width="%"><div class="technology" style="margin:0px;"><a href="gongji_view.php?no=<?= $data['no']?>" onfocus='this.blur()'>&nbsp;&nbsp;&nbsp;<font color=gray><?= $data['subject']?></font></a></div></td>
<!--	      <td width="8%" align=center><?= $data['count']?></td>  -->
<!--	      <td width="15%" align=center><?=substr($data['regdate'],0,10)?></td>  -->
	      <td width="15%" align=center>관리자</td>
<?php
   if ($_SESSION['member_id'] == "bimchi") {
         echo " <td width='3%' align='center'><a href='delete_gongji_list.php?no={$data['no']}'>D</td> ";
         echo " <td width='3%' align='center'><a href='gongji_edit.php?no={$data['no']}'>E</td> ";
       }
?>
   </tr>
   <tr height="1">
     <td colspan="4" height="1" background="img/dot.gif" width=550></td>
   </tr>
 </table>


<div class="thelanguage">
  <table border=0 bordercolor=red width="580" align="center" bgcolor=#f9f9f9> 
   <tr><td>
  <table border=0 bordercolor=red width="500" align="center" bgcolor=#f9f9f9> 
    <tr height=25>
       <?php // $data['memo'] = str_replace(" ", "&nbsp;", $data['memo']); ?>
       <td><br><font color=gray><?=nl2br($data['memo'])?></font><br><br></td>
    </tr>
   <tr height="1">
     <td colspan="4" height="1" background="img/dot.gif" width=550></td>
   </tr>
  </table>
   </td>
    </tr>
     </table>
</div>

<?php $cnt++ ;  }   ?>
   <table>
     <tr align="center">
          <td width=650 height=5 bgcolor="#ffffff"></td>
     </tr>
     <tr align="center">
          <td width=650 height=1 bgcolor="lightgrey"></td>
     </tr>
   </table>


<br> 


<div align="center">
<?php 
    $a = $start - 5; 
    $b = $start + 5; 

    if($a<1) $a = 1; 
    if($b>$pages) $b = $pages; 

    $prev = $start - 10; 
    $next = $start + 10; 

    if($prev<=1) $prev = 1; 
    if($next>=$pages) $next = $pages; 
?> 

<?php if($prev!=1){ ?> 
<a href=<?=$PHP_SELF?>?start=1<?=$href?>>맨처음</a> 
<?php } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$prev?><?=$href?>>[이전]</a> 

<?php 
   for($i=$a; $i<=$b; $i++){ 

     if($start==$i) {?> 
        <b><?=$i?></b> 
     <?php } else {  ?> 
       <a href=<?=$PHP_SELF?>?start=<?=$i?><?=$href?>>[<?=$i?>]</a> 
   <?php } ?> 

<?php } ?> 

<?php if($next!=$pages){ ?> 
<a href=<?=$PHP_SELF?>?start=<?=$next?><?=$href?>>[다음]</a> 
<?php } ?> 

<a href=<?=$PHP_SELF?>?start=<?=$pages?><?=$href?>>마지막</a> 

<form action=<?=$PHP_SELF?> > 
  <input class="input_login" type="text" name="Search_Text"> 
  <input class="input_login" type="submit" value=' 검색 ' > 
</form> 
</div>



<br><br>
                     </TD>
                 </tr>
                 <tr>
                     <td background="img/sms_b_box03.gif" width=632 height=12 valign=top align=center>
                 </tr>
              </table>

<br>

<p align=center><a href="http://dallant.woweb.net" target="_blank" onfocus='this.blur()'><img src="img/ad_dallantmall.gif" border=0></a></p>

<!---// 내용시작끝 ------->

           </Td>
         </tr>
       </table>    
    </TD>

<?php
    mysql_close($connect);  
    include_once "footer.php"; 
?> 