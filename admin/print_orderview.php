<?php
  session_start();   // 제일 먼저 들어와야 함
   
  include "lib.php"; 
  $connect = dbconn(); 
?>

<html>
<head>
<title>:::주문상세내역:::</title>
<meta http-equiv="Content-Type" content="text/html; charset=euc-kr">
<link rel='stylesheet' href='../css.css' type='text/css'>
</head>

<body>
<?php
  include "chuli.php";

  $query = "select * from Go_order_list where no='$no'  " ; 
  $r = mysql_query($query, $connect); 
  $d = mysql_fetch_array($r);
?>
<p><font size=2><b>※ 주문상세내역</b></font></p>
<form name="haha" action="print_orderview_edit_post.php?no=<?= $d['no']?>" method="post">
  <TABLE align="center" cellSpacing=0 cellPadding=6 width="98%" border="1" bordercolor="white" bgcolor="f7f7f7">
     <tr>
        <td width=100><li>주문자ID</td>           <td><input type=text size=10 name=member_id value='<?=$d['member_id']?>'><br>
                                                      추천인 : <input type=text size=10 name=chu1000 value='<?=$d['chu1000']?>'></td>
        <td width=100><li>주문자</td>           <td><input type=text name=name value='<?=$d['name']?>'></td>
     </tr>
     <tr>
        <td width=150><li>배송지 tel</td>           <td><input type=text name=tel maxlength=13 value='<?=$d['tel']?>'></td>
        <td width=100><li>배송지 hp</td>           <td><input type=text name=hp maxlength=13 value='<?=$d['hp']?>'></td>
     </tr>
     <tr>
        <td width=100><li>이메일</td>           <td colspan=3><input type=text name=email size=35 value='<?=$d['email']?>'></td>
     </tr>
     <tr>
        <td width=100><li>배송주소</td>           <td colspan=3><input type=text name=addr size=65 value='<?=$d['addr']?>'></td>
     </tr>
     <tr>
        <td width=100><li>메모</td>               <td colspan=3><textarea name=memo rows=5 cols=64><?=$d['memo']?></textarea></td>
     </tr>
     <tr>
        <td width=100><li>남기실말씀</td>               <td colspan=3><textarea name=memo2 rows=5 cols=64><?=$d['memo2']?></textarea></td>
     </tr>
     <tr>
        <td width=100><li>첨부파일</td>           <td colspan=3><a href="download.php?filename=<?= $d['upfile2']?>"><?= $d['upfile']?></a></td>
     </tr>
     <tr>
        <td width=100><li>주문일</td>           <td><?=$d['regdate']?></td>
        <td width=100><li>처리</td>           <td><?=$l[$d['chuli']]?></td>
     </tr>
     <tr>
        <td width=100><li>내역1</td>
        <td colspan=4>
               품명:<input type=text name=kind_code size=10 value='<?=$d['kind_code']?>'> &nbsp;&nbsp;
               재질:<input type=text name=paper_code size=10 value='<?=$d['paper_code']?>'> &nbsp;&nbsp;
               크기:<input type=text name=size_code size=5 value='<?=$d['size_code']?>'> &nbsp;&nbsp;
               면수:<input type=text name=color_code size=5 value='<?=$d['color_code']?>'>
        </td>
     </tr>
     <tr>
        <td width=100><li>내역2</td>
        <td colspan=4>
               수량:<input type=text name=qty_code size=5 value='<?=$d['qty_code']?>'> &nbsp;&nbsp;
               가격:<input type=text name=price size=10 value='<?=$d['price']?>'>
        </td>
     </tr>
  </TABLE><br>
<center><input type="submit" value="수정하기">&nbsp;&nbsp;
        <input type="button" value='창닫기' onclick="window.close();"></p></center>
</form>

</body>
</html>

<?php
    mysql_close($connect);  
?> 