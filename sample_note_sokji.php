<?php
$sokji_samples = array(
  array('line1', '줄노트_01'),
  array('line2', '줄노트_02'),
  array('alimjang1', '알림장노트_01'),
  array('odap1', '오답노트_01'),
  array('odap2', '오답노트_02'),
  array('english1', '영어노트_01'),
  array('english2', '영어노트_02'),
  array('2dan1', '2단노트_01'),
  array('korean1', '한글(국어)노트_01'),
  array('geunmyungji', '수학풀이노트'),
  array('bookkey', '요점정리노트'),
);
?>
<section class="m-sample-sec" id="sokji">
  <div class="m-sample-head">
    <div>
      <p class="m-sec-kicker">SAMPLE GALLERY</p>
      <h2 class="m-sample-title">노트 속지 샘플보기 <small><?=number_format(count($sokji_samples))?>건</small></h2>
    </div>
  </div>
  <div class="m-samples">
<?php foreach($sokji_samples as $sk){ $src = 'upfile/notesokji/sokji_' . $sk[0] . '_small.gif'; ?>
    <a class="m-sample" href="note_sokji_view.php?no=<?=$sk[0]?>" onclick="window.open('note_sokji_view.php?no=<?=$sk[0]?>','','scrollbars=yes,resizable=yes,width=930,height=660,top=50,left=200'); return false;">
      <span class="m-sample-thumb">
        <img src="<?=$src?>" alt="<?=$sk[1]?>" loading="lazy">
        <span class="m-sample-cat">노트속지</span>
      </span>
      <span class="m-sample-body">
        <strong class="m-sample-name"><?=$sk[1]?></strong>
        <span class="m-sample-more">크게 보기 →</span>
      </span>
    </a>
<?php } ?>
  </div>
</section>
