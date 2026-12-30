<?php
  session_start();   // 제일 먼저 들어와야 함

  include "lib.php"; 
  $connect = dbconn(); 


 session_unregister("pw1");
 $regdate = date("Y-m-d h:i:s");
 $query = "update Go_member set
                addr='$addr',chu1000='$chu2000',
                addr2='$addr2',
                tel='$tel',
                hp='$hp',
                pw1='$pw1',
                pw2='$pw2',
                name='$name',
                email='$email',
                open='$open',
                point='$point',
                memo='$memo'
                where no='$no' ";
  mysql_query($query, $connect); 
?>

<script>
 // alert("정보수정이 정상적으로 처리되었습니다.");
 // location.href="memberview.php?no=$no" ;
 // location.href='javascript:history.go(-1)';
    location.href='memberview.php?no=<?=$no?>'; 
    opener.location.reload(); // 부모창 새로고침
</script>

<?php
mysql_close($connect);
?>