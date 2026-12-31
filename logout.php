<?php
if (is_dir('/home/bimchi/www/tmp') && is_writable('/home/bimchi/www/tmp')) @session_save_path('/home/bimchi/www/tmp');
session_cache_limiter('nocache, must_revalidate');
session_cache_expire('180');

session_start();
session_unregister("member_id");
session_unregister("pw");
// session_destroy();
?>

<script>
//  location.replace("javascript:history.back(-1)");
  location.replace("main.htm");
</script>