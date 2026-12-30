<?php if($cata == "namecard" || $cata == "jundan"){?>

<?php if($_SESSION['chu1000'] == "printmong"){?>
    <img src="img/proa_estimate_ask_img2_printmong.gif">
<?php } else if($_SESSION['chu1000'] == "hunminprint"){ ?>
    <img src="img/proa_estimate_ask_img2_hunminprint.gif">
<?php }else{?>
    <img src="img/proa_estimate_ask_img2.gif">
<?php }?>

<?php }else{?>

<?php if($_SESSION['chu1000'] == "printmong"){?>
    <img src="img/proa_estimate_ask_img_printmong.gif">
<?php } else if($_SESSION['chu1000'] == "hunminprint"){ ?>
    <img src="img/proa_estimate_ask_img_hunminprint.gif">
<?php }else{?>
    <img src="img/proa_estimate_ask_img.gif">
<?php }?>

<?php }?>
