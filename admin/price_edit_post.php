<?php
  session_start();   // 제일 먼저 들어와야 함

  include "lib.php"; 
  $connect = dbconn(); 

  // 컴마삭제
  $yuanjia = str_replace(",","",$yuanjia); 


 $query = "update Go_price set
                bunru='$bunru',size='$size',page='$page',
                paper='$paper',paper2='$paper2',
                yangdan='$yangdan',
                shuliang='$shuliang',coting='$coting',
                price='$price',yuanjia='$yuanjia',margin='$margin',designprice='$designprice',
                memo='$memo'
                where no='$no' ";
  mysql_query($query, $connect); 
?>

<script>
 // alert("정보수정이 정상적으로 처리되었습니다.");
 // location.href="memberview.php?no=$no" ;
 // location.href='javascript:history.go(-1)';
    location.href="price_phamplet.php?Search_Text=<?=$Search_Text?>&start=<?=$start?>" ;
//    opener.location.reload(); // 부모창 새로고침
</script>

<?php
mysql_close($connect);
?>