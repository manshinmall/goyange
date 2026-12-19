<? if(!empty($modern_main)){ ?>
  </div>
<? } else { ?>
  </section>
<? } ?>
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
    <div class="m-foot-brand">
<? if($site == "bimchi"){ ?>
      <img class="m-foot-logo" src="img/modern/logo-cat.png" alt="고양이인쇄소">
      <strong class="m-foot-name">고양이인쇄소</strong>
<? } else { ?>
      <img class="m-foot-logo" src="img/<?=$logo?>.gif" alt="<?=$sangho?>">
      <strong class="m-foot-name"><?=$sangho?></strong>
<? } ?>
      <p class="m-foot-desc">명함 · 전단지 · 스티커 · 봉투 · 노트 · 수첩 · 현수막 · 판촉물까지. 디자인 상담부터 인쇄, 출고까지 한곳에서 도와드립니다.</p>
      <p class="m-foot-copy">본 홈페이지에 게재된 모든 사진 및 이미지 저작권은 &quot;<?=$sangho?>&quot;에 있으며 어떠한 경우에도 무단도용을 금지합니다. 위반 적발시 저작권법 제98조에 의해 민,형사상 책임을 지게됩니다.</p>
    </div>
    <div class="m-foot-col m-foot-cs">
      <h4>고객센터</h4>
      <strong class="m-foot-tel">070-8729-4482</strong>
      <p class="m-foot-tel2">010-7588-1808</p>
      <p>평일 09:00 ~ 18:00<br>토 · 일 · 공휴일 휴무</p>
      <p class="m-foot-mail">주문접수 / 문의메일<br><a href="mailto:<?=$site_order_email?>"><?=$site_order_email?></a></p>
    </div>
    <div class="m-foot-col">
      <h4>빠른메뉴</h4>
      <ul class="m-foot-links">
        <li><a href="myorderlist.php<?=$c?>">주문조회</a></li>
        <li><a href="estimate_list.php<?=$c?>">견적문의</a></li>
        <li><a href="sample.php<?=$c?>">샘플보기</a></li>
        <li><a href="gongji_list.php<?=$c?>">공지사항</a></li>
        <li><a href="faq.php<?=$c?>">자주묻는질문</a></li>
        <li><a href="cscenter.php<?=$c?>">고객센터</a></li>
        <li><a href="sitemap.php<?=$c?>">사이트맵</a></li>
        <li><a href="yakguan.php<?=$c?>">이용약관</a></li>
      </ul>
    </div>
  </div>
  <div class="m-footer-info">
    <div class="m-footer-info-in">
      <div class="m-foot-text">
<? if($site == "printmong"){ ?>
        <p><b>대표 전화</b> 010-4147-5796 <b>대표이메일</b> printmong@hanmail.net<br>
        <b>공장1</b> 서울특별시 중구 인현동2가 풍전호텔 맞은편 &nbsp; <b>공장2</b> 대구광역시 동구 동촌로 175 1층<br>
        <b>디자인실</b> <?=$d1['addr']?> <?=$d1['addr2']?> &nbsp; <b>담당자</b> <?=$d1['name']?> (hp:<?=$d1['hp']?>)<br>
        <b>상호</b> 프린트몽 &nbsp; <b>사업자 등록번호</b> 502-28-79609 / 대표 : 김태호 &nbsp; <b>사업장 주소</b> 대구시 동구 동촌로 175 1층<br>
        <b>통신판매업신고</b> 제 2013-대구동구-0015호</p>
<? } else if($site == "hunminprint"){ ?>
        <p><b>대표 전화</b> 010-9782-2378 / 010-9979-6624 <b>대표이메일</b> ahn4462@naver.com<br>
        <b>공장1</b> 서울특별시 중구 인현동2가 풍전호텔 맞은편 &nbsp; <b>공장2</b> 대구광역시 달서구 송현동 131-7<br>
        <b>디자인실</b> <?=$d1['addr']?> <?=$d1['addr2']?> &nbsp; <b>담당자</b> <?=$d1['name']?> (hp:<?=$d1['hp']?>)<br>
        <b>상호</b> 훈민인쇄 &nbsp; <b>대표</b> : 안경미 / 표용주</p>
<? } else { ?>
        <p><b>대표 전화</b> 070-8729-4482 / 010-7588-1808 <b>대표이메일</b> 01075881808@hanmail.net<br>
        <b>공장1</b> 서울특별시 중구 인현동2가 풍전호텔 맞은편 &nbsp; <b>공장2</b> 대구광역시 달서구 송현2동 131-7번지<br>
        <b>디자인실</b> <?=$d1['addr']?> <?=$d1['addr2']?> &nbsp; <b>담당자</b> <?=$d1['name']?> (hp:<?=$d1['hp']?>)<br>
        <b>상호명</b> 고양이기획 &nbsp; <b>사업자 등록번호</b> 514-22-12517 / 대표 : 김정호 &nbsp; <b>사업장 주소</b> 대구시 달서구 송현동 131-7<br>
        <b>통신판매업신고</b> 제2010-달서-0230호</p>
<? } ?>
      </div>
    </div>
  </div>
  <div class="m-foot-bottom">
    <div class="m-foot-bottom-in">
      <p>Copyright &copy; 2001~<?php echo date("Y"); ?> <?=$sangho?>/<?=$site == "bimchi" ? "고양이기획" : $sangho?> All Rights Reserved.</p>
      <div class="m-foot-util">
        <a href="yakguan.php<?=$c?>">이용약관</a>
        <a href="cscenter.php<?=$c?>">고객센터</a>
        <a href="sitemap.php<?=$c?>">사이트맵</a>
        <a href="main.htm<?=$c?>">맨위로 ↑</a>
      </div>
    </div>
  </div>
</footer>
</body>
</html>
