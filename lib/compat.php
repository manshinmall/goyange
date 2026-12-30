<?php
// PHP 8.4 / MariaDB 호환 파일
//
// 이 사이트는 오래된 PHP 5 시절 함수(mysql_*, session_register, ereg 등)를 씁니다.
// 이 함수들은 PHP 8.4에서 없어졌기 때문에, mysqli 기반 대체 함수를 여기서 제공합니다.
// lib/func.php, admin/lib.php, lotto/lib/func.php 등 DB에 접속하는 파일에서 불러옵니다.

if (!defined('GOPRINT_COMPAT')) {
    define('GOPRINT_COMPAT', 1);

    require_once __DIR__ . '/db_config.php';

    if (!defined('MYSQL_ASSOC')) define('MYSQL_ASSOC', 1);
    if (!defined('MYSQL_NUM')) define('MYSQL_NUM', 2);
    if (!defined('MYSQL_BOTH')) define('MYSQL_BOTH', 3);

    mysqli_report(MYSQLI_REPORT_OFF);

    class GoMysqlConn { public $db; }
    class GoMysqlRes {
        public $res;
        public function __construct($r) { $this->res = $r; }
    }

    $GLOBALS['__go_mysql_last'] = null;
    $GLOBALS['__go_mysql_err'] = '';

    function __go_mysql_conn($c = null) {
        if ($c instanceof GoMysqlConn) return $c;
        return isset($GLOBALS['__go_mysql_last']) ? $GLOBALS['__go_mysql_last'] : null;
    }

    // ---- mysql_* 함수를 mysqli로 대체 ----
    function mysql_connect($host = null, $user = null, $pass = null, $new = false, $flags = 0) {
        if ($host === null || $host === '') $host = GOPRINT_DB_HOST;
        if ($user === null) $user = GOPRINT_DB_USER;
        if ($pass === null) $pass = GOPRINT_DB_PASS;
        $db = @new mysqli($host, $user, $pass, '', GOPRINT_DB_PORT);
        if ($db->connect_errno) {
            $GLOBALS['__go_mysql_err'] = $db->connect_error;
            return false;
        }
        @$db->set_charset('utf8');
        $c = new GoMysqlConn;
        $c->db = $db;
        $GLOBALS['__go_mysql_last'] = $c;
        return $c;
    }

    function mysql_pconnect($host = null, $user = null, $pass = null) {
        return mysql_connect($host, $user, $pass);
    }

    function mysql_select_db($name = null, $c = null) {
        $c = __go_mysql_conn($c);
        if (!$c) return false;
        if ($name === null || $name === '') $name = GOPRINT_DB_NAME;
        $ok = @$c->db->select_db($name);
        if (!$ok) $GLOBALS['__go_mysql_err'] = $c->db->error;
        return $ok;
    }

    function mysql_query($sql = null, $c = null) {
        $c = __go_mysql_conn($c);
        if (!$c || $sql === null || trim($sql) === '') return false;
        $r = @$c->db->query($sql);
        if ($r === false) {
            $GLOBALS['__go_mysql_err'] = $c->db->error;
            return false;
        }
        if ($r === true) return true;
        return new GoMysqlRes($r);
    }

    function mysql_unbuffered_query($sql = null, $c = null) {
        return mysql_query($sql, $c);
    }

    function mysql_fetch_array($r = null, $type = MYSQL_BOTH) {
        if (!($r instanceof GoMysqlRes)) return false;
        if (!is_int($type)) $type = MYSQL_BOTH;
        return $r->res->fetch_array($type);
    }

    function mysql_fetch_assoc($r = null) {
        if (!($r instanceof GoMysqlRes)) return false;
        return $r->res->fetch_assoc();
    }

    function mysql_fetch_row($r = null) {
        if (!($r instanceof GoMysqlRes)) return false;
        return $r->res->fetch_row();
    }

    function mysql_fetch_object($r = null) {
        if (!($r instanceof GoMysqlRes)) return false;
        return $r->res->fetch_object();
    }

    function mysql_num_rows($r = null) {
        return ($r instanceof GoMysqlRes) ? $r->res->num_rows : 0;
    }

    function mysql_num_fields($r = null) {
        return ($r instanceof GoMysqlRes) ? $r->res->field_count : 0;
    }

    function mysql_result($r = null, $i = 0, $f = null) {
        if (!($r instanceof GoMysqlRes)) return false;
        if (!$r->res->data_seek((int)$i)) return false;
        $row = $r->res->fetch_array(MYSQL_BOTH);
        if ($row === null) return false;
        if ($f === null) return $row[0];
        return isset($row[$f]) ? $row[$f] : false;
    }

    function mysql_free_result($r = null) {
        if ($r instanceof GoMysqlRes) $r->res->free();
        return true;
    }

    function mysql_close($c = null) {
        $c = __go_mysql_conn($c);
        if ($c) {
            @$c->db->close();
            if ($GLOBALS['__go_mysql_last'] === $c) $GLOBALS['__go_mysql_last'] = null;
        }
        return true;
    }

    function mysql_error($c = null) {
        $c = __go_mysql_conn($c);
        if ($c && $c->db->errno) return $c->db->error;
        return $GLOBALS['__go_mysql_err'];
    }

    function mysql_errno($c = null) {
        $c = __go_mysql_conn($c);
        return ($c && $c->db->errno) ? $c->db->errno : 0;
    }

    function mysql_affected_rows($c = null) {
        $c = __go_mysql_conn($c);
        return $c ? $c->db->affected_rows : 0;
    }

    function mysql_insert_id($c = null) {
        $c = __go_mysql_conn($c);
        return $c ? $c->db->insert_id : 0;
    }

    function mysql_escape_string($s = '') {
        return addslashes((string)$s);
    }

    function mysql_real_escape_string($s = '', $c = null) {
        $c = __go_mysql_conn($c);
        return $c ? $c->db->real_escape_string((string)$s) : addslashes((string)$s);
    }

    // ---- 없어진 정규식/세션 함수 대체 ----
    if (!function_exists('ereg')) {
        function ereg($p, $s, $m = null) {
            $r = @preg_match('~' . str_replace('~', '\~', $p) . '~', $s, $mm);
            if ($m !== null) $m = $mm;
            return $r;
        }
    }
    if (!function_exists('eregi')) {
        function eregi($p, $s, $m = null) {
            $r = @preg_match('~' . str_replace('~', '\~', $p) . '~i', $s, $mm);
            if ($m !== null) $m = $mm;
            return $r;
        }
    }
    if (!function_exists('ereg_replace')) {
        function ereg_replace($p, $r, $s) {
            return @preg_replace('~' . str_replace('~', '\~', $p) . '~', $r, $s);
        }
    }
    if (!function_exists('split')) {
        function split($p, $s, $l = null) {
            return @preg_split('~' . str_replace('~', '\~', $p) . '~', $s, $l ? $l : -1);
        }
    }
    if (!function_exists('set_magic_quotes_runtime')) {
        function set_magic_quotes_runtime($b) { return true; }
    }
    if (!function_exists('get_magic_quotes_gpc')) {
        function get_magic_quotes_gpc() { return false; }
    }
    if (!function_exists('session_register')) {
        function session_register() {
            foreach (func_get_args() as $n) {
                if (isset($GLOBALS[$n])) $_SESSION[$n] = $GLOBALS[$n];
            }
            return true;
        }
        function session_unregister($n) { unset($_SESSION[$n]); return true; }
        function session_is_registered($n) { return isset($_SESSION[$n]); }
    }

    // ---- 옛 $HTTP_*_VARS 변수 ----
    $GLOBALS['HTTP_SERVER_VARS'] = $_SERVER;
    $GLOBALS['HTTP_GET_VARS'] = $_GET;
    $GLOBALS['HTTP_POST_VARS'] = $_POST;
    $GLOBALS['HTTP_COOKIE_VARS'] = $_COOKIE;
    $GLOBALS['HTTP_ENV_VARS'] = $_ENV;

    // ---- register_globals 시절 쓰던 서버 변수 ($PHP_SELF, $REMOTE_ADDR 등) ----
    foreach ($_SERVER as $k => $v) {
        if (is_string($v) && !isset($GLOBALS[$k])) $GLOBALS[$k] = $v;
    }

    // ---- 관리자 페이지 기본 인증 변수 (PHP 8에서 없어진 $PHP_AUTH_USER/$PHP_AUTH_PW) ----
    if (!isset($GLOBALS['PHP_AUTH_USER']) && isset($_SERVER['PHP_AUTH_USER'])) $GLOBALS['PHP_AUTH_USER'] = $_SERVER['PHP_AUTH_USER'];
    if (!isset($GLOBALS['PHP_AUTH_PW']) && isset($_SERVER['PHP_AUTH_PW'])) $GLOBALS['PHP_AUTH_PW'] = $_SERVER['PHP_AUTH_PW'];
    if (!isset($GLOBALS['PHP_AUTH_USER']) && isset($_SERVER['HTTP_AUTHORIZATION']) && stripos($_SERVER['HTTP_AUTHORIZATION'], 'basic ') === 0) {
        $__go_auth = base64_decode(substr($_SERVER['HTTP_AUTHORIZATION'], 6));
        if ($__go_auth !== false && strpos($__go_auth, ':') !== false) {
            list($GLOBALS['PHP_AUTH_USER'], $GLOBALS['PHP_AUTH_PW']) = explode(':', $__go_auth, 2);
        }
    }

    // ---- register_globals 대체: GET/POST/COOKIE 값을 일반 변수로 사용 ----
    foreach (array('_GET', '_POST', '_COOKIE') as $src) {
        if (!is_array($GLOBALS[$src])) continue;
        foreach ($GLOBALS[$src] as $k => $v) {
            if (!isset($GLOBALS[$k])) $GLOBALS[$k] = $v;
        }
    }
}
