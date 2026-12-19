  </section>
</main>
<footer class="m-footer">
  <div class="m-footer-in">
<? if($site == "printmong"){
      $sangho = '프린트몽'; $logo = "logo2_printmong";
    } else if($site == "hunminprint"){
      $sangho = '훈민인쇄'; $logo = "logo2_hunminprint";
    } else {
      $sangho = '고양이인쇄'; $logo = "logo2";
    }
   $connect = dbconn();
   $q1 = "select * from Go_member where member_id = '$chu1000' ";
   $r1 = mysql_query($q1, $connect);
   $d1 = mysql_fetch_array($r1);
?>
    <? if($site == "bimchi"){ ?>
    <img class="m-foot-logo" src="img/modern/logo-cat.png" alt="고양이인쇄소">
<? } else { ?>
    <img class="m-foot-logo" src="img/<?=$logo?>.gif" alt="<?=$sangho?>">
<? } ?>
    <div class="m-foot-text">
      <p>본 홈페이지에 게재된 모든 사진 및 이미지 저작권은 &quot;<?=$sangho?>&quot;에 있으며 어떠한 경우에도 무단도용을 금지합니다. 위반 적발시 저작권법 제98조에 의해 민,형사상 책임을 지게됩니다.</p>
<? if($site == "printmong"){ ?>
      <p><b>[대표 전화]</b> 010-4147-5796 <b>[대표이메일]</b> printmong@hanmail.net<br>
      <b>[공장1]</b> 서울특별시 중구 인현동2가 풍전호텔 맞은편 <b>[공장2]</b> 대구광역시 동구 동촌로 175 1층<br>
      <b>[디자인실]</b> <?=$d1['addr']?> <?=$d1['addr2']?> <b>[담당자]</b> <?=$d1['name']?> (hp:<?=$d1['hp']?>)<br>
      <b>[상호]</b> 프린트몽 &nbsp;<b>[사업자 등록번호]</b> 502-28-79609 / 대표 : 김태호 &nbsp;<b>[사업장 주소]</b> 대구시 동구 동촌로 175 1층<br>
      <b>[통신판매업신고]</b> 제 2013-대구동구-0015호&nbsp;&nbsp;Copyright &copy; 2001~<?php echo date("Y"); ?> 프린트몽 All Rights Reserved.</p>
<? } else if($site == "hunminprint"){ ?>
      <p><b>[대표 전화]</b> 010-9782-2378 / 010-9979-6624 <b>[대표이메일]</b> ahn4462@naver.com<br>
      <b>[공장1]</b> 서울특별시 중구 인현동2가 풍전호텔 맞은편 <b>[공장2]</b> 대구광역시 달서구 송현동 131-7<br>
      <b>[디자인실]</b> <?=$d1['addr']?> <?=$d1['addr2']?> <b>[담당자]</b> <?=$d1['name']?> (hp:<?=$d1['hp']?>)<br>
      <b>[상호]</b> 훈민인쇄 &nbsp;<b>[대표]</b> : 안경미 / 표용주&nbsp; Copyright &copy; 2001~<?php echo date("Y"); ?> 훈민인쇄 All Rights Reserved.</p>
<? } else { ?>
      <p><b>[대표 전화]</b> 070-8729-4482 / 010-7588-1808 <b>[대표이메일]</b> 01075881808@hanmail.net<br>
      <b>[공장1]</b> 서울특별시 중구 인현동2가 풍전호텔 맞은편 <b>[공장2]</b> 대구광역시 달서구 송현2동 131-7번지<br>
      <b>[디자인실]</b> <?=$d1['addr']?> <?=$d1['addr2']?> <b>[담당자]</b> <?=$d1['name']?> (hp:<?=$d1['hp']?>)<br>
      <b>[상호명]</b> 고양이기획 &nbsp;<b>[사업자 등록번호]</b> 514-22-12517 / 대표 : 김정호 &nbsp;<b>[사업장 주소]</b> 대구시 달서구 송현동 131-7<br>
      <b>[통신판매업신고]</b> 제2010-달서-0230호&nbsp;&nbsp;Copyright &copy; 2001~<?php echo date("Y"); ?> 고양이기획 All Rights Reserved.</p>
<? } ?>
    </div>
  </div>
</footer>
</body>
</html>
