<?php
   header("Content-Type: text/html; charset=utf-8");

   include "lib/func.php";
   $connect = dbconn();

   if(!$no[0] || $no[3]) {
?>   
  <script>
     alert("로또번호 3개를 선택해주세요.(3개만 선택)");
     location.replace("javascript:history.go(-1)");
  </script>
<?php exit; }

   if($select3 != $daan3) { 
?>
   <script>
     alert ("1번 정답이 틀렸습니다.") ; 
     location.replace("javascript:history.go(-1)");
   </script>
<?php } else if($select1 != $daan1) { ?>
   <script>
     alert ("2번 정답이 틀렸습니다.") ; 
     location.replace("javascript:history.go(-1)");
   </script>
<?php } else if($select2 != $daan2) { ?>
   <script>
     alert ("3번 정답이 틀렸습니다.") ; 
     location.replace("javascript:history.go(-1)");
   </script>
<?php } ?>

<?php
//  echo $no[0];
//  echo "<br>";
//  echo $no[1];
//  echo "<br>";
//  echo $no[2];

?>

<?php if(!$no[2] && !$no[1]) { ?>
  <script>
    alert("축하합니다! 모두 정답입니다.");
    location.replace("lotto_step02.php?code=<?=$code?>&cishu=<?=$cishu?>&no1=<?=$no[0]?>");
  </script>
<?php } ?>

<?php if(!$no[2] && $no[1]) { ?>
  <script>
    alert("축하합니다! 모두 정답입니다.");
    location.replace("lotto_step02.php?code=<?=$code?>&cishu=<?=$cishu?>&no1=<?=$no[0]?>&no2=<?=$no[1]?>");
  </script>
<?php } ?>

<?php if($no[2]) { ?>
  <script>
    alert("축하합니다! 모두 정답입니다.");
    location.replace("lotto_step02.php?code=<?=$code?>&cishu=<?=$cishu?>&no1=<?=$no[0]?>&no2=<?=$no[1]?>&no3=<?=$no[2]?>");
  </script>
<?php } ?>