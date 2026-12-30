<?php include_once "header.php"; ?>



<link rel="stylesheet" type="text/css" href="tabcontent/tabcontent.css" />
<script type="text/javascript" src="tabcontent/tabcontent.js"></script>




           <Td align=center valign=top>
      <!----- 중간내용  ------>
  


<!----- 중간 상단 배너 ------->        
        <TABLE border=0 bordercolor=black cellspacing="0" cellpadding="0" width="650" border="0">
          <tr><td height=3></td></tr>
          <tr>
            <td background='img/sub_tit_bg.gif' width=600 height=35>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>추천릴레이</b></td>
          </tr>
        </TABLE>
<!-----// 중간 상단 배너 ---->

<br>



<DIV style="border:1px solid powderblue; width:620px; margin-bottom: 1em; padding: 10px">

<div id="country1" class="tabcontent">
Tab content 1 here<br />Tab content 1 here<br />
</div>

<div id="country2" class="tabcontent">
Tab content 2 here<br />Tab content 2 here<br />
</div>


</DIV>

<script type="text/javascript">
var countries=new ddtabcontent("countrytabs")
countries.setpersist(true)
countries.setselectedClassTarget("link") //"link" or "linkparent"
countries.init()
</script>


<!--------------- 삭제 
<p><a href="javascript:countries.cycleit('prev')" style="margin-right: 25px; text-decoration:none">Back</a> <a href="javascript: countries.expandit(3)">Click here to select last tab</a> <a href="javascript:countries.cycleit('next')" style="margin-left: 25px; text-decoration:none">Forward</a></p>
//---------------------->






      <!-----// 중간내용  ------>
           </Td>
         </tr>
       </table>    
    </TD>

<?php include_once "footer.php"; ?>