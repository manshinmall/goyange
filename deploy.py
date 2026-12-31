# -*- coding: utf-8 -*-
"""카페24 FTP로 사이트를 배포하는 스크립트.

사용법:
    python deploy.py            # 바뀐 파일만 올림
    python deploy.py --full     # 전체 파일을 다시 올림
    python deploy.py --dry-run  # 올릴 파일만 보여줌

- 비밀번호는 저장소 밖 secrets 파일(D:\\project\\goprint-secrets.txt)에서만 읽는다.
- lib/db_config.php 와 admin/auth_config.php 는 secrets 값으로 서버에서 새로 만든다.
- db/, *.sql, *.md, .git, _preview, 백업 파일은 올리지 않는다.
"""
import argparse
import ftplib
import hashlib
import json
import os
import posixpath
import re
import secrets
import sys
import time

ROOT = os.path.dirname(os.path.abspath(__file__))
DEFAULT_SECRETS = os.path.normpath(os.path.join(ROOT, "..", "..", "goprint-secrets.txt"))
STATE_PATH = os.path.join(ROOT, ".deploy_state.json")
LOG_PATH = os.path.join(os.environ.get("TEMP", ROOT), "goprint-deploy.log")

SKIP_DIRS = {".git", "_preview", "db", ".cloud-attachments", "__pycache__"}
SKIP_FILES = {
    "deploy.py", "AGENTS.md", ".gitignore", ".deploy_state.json",
    "admin/auth_config.php", "lib/db_config.php",
}
SKIP_EXT = (".sql", ".log", ".md")
# 로컬에만 있는 백업/임시 파일(운영에 필요 없음)
# 예: main.htm-원본, namecard.php-1, modern.css.bak, notice.php_old
BACKUP_RE = re.compile(
    r"\.(php|htm|html|css|js|gif|jpg|jpeg|png|swf|sql|bak)[-_].+$", re.I)


def log(msg):
    line = time.strftime("%H:%M:%S ") + msg
    print(line, flush=True)
    try:
        with open(LOG_PATH, "a", encoding="utf-8") as fp:
            fp.write(line + "\n")
    except OSError:
        pass


def read_secrets(path):
    if not os.path.isfile(path):
        sys.exit("secrets 파일이 없습니다: %s" % path)
    if not os.path.isfile(path):
        alt = os.path.normpath(os.path.join(ROOT, "..", "goprint-secrets.txt"))
        if os.path.isfile(alt):
            path = alt
    data = {}
    with open(path, encoding="utf-8-sig") as fp:
        for line in fp:
            line = line.strip()
            if not line or line.startswith("#") or "=" not in line:
                continue
            k, v = line.split("=", 1)
            data[k.strip()] = v.strip()
    # 카페24 값은 고정이므로 secrets 파일에는 비밀번호와 관리자 계정만 적어도 된다.
    defaults = {
        "FTP_HOST": "bimchi71.mycafe24.com", "FTP_PORT": "21", "FTP_ID": "bimchi71",
        "DB_HOST": "localhost", "DB_NAME": "bimchi71", "DB_ID": "bimchi71", "DB_PORT": "3306",
    }
    for k, v in defaults.items():
        if not data.get(k):
            data[k] = v
    for k in ("FTP_HOST", "FTP_ID", "FTP_PASS", "DB_HOST", "DB_ID", "DB_PASS", "DB_NAME"):
        if not data.get(k):
            sys.exit("secrets 파일에 %s 값이 없습니다." % k)
    return data


def is_backup(rel):
    name = posixpath.basename(rel)
    if name.startswith("test.") or name in ("tt.php", "ttt.php"):
        return True
    if ".bak" in name.lower():
        return True
    return bool(BACKUP_RE.search(name))


def collect_files():
    out = []
    for dp, dn, fn in os.walk(ROOT):
        rel_dir = os.path.relpath(dp, ROOT).replace("\\", "/")
        parts = [] if rel_dir == "." else rel_dir.split("/")
        if any(p in SKIP_DIRS for p in parts):
            dn[:] = []
            continue
        dn[:] = [d for d in dn if d not in SKIP_DIRS]
        for name in fn:
            rel = name if rel_dir == "." else rel_dir + "/" + name
            if rel in SKIP_FILES:
                continue
            if name.lower().endswith(SKIP_EXT):
                continue
            if is_backup(rel):
                continue
            fp = os.path.join(dp, name)
            out.append((rel, fp, os.path.getsize(fp)))
    out.sort(key=lambda x: x[0])
    return out


def php_str(s):
    return s.replace("\\", "\\\\").replace("'", "\\'")


def build_db_config(sec):
    return (
        "<?php\n"
        "// 이 파일은 deploy.py 가 secrets 파일로 서버에서 새로 만든다. (git에 올리지 않음)\n"
        "if (!defined('GOPRINT_DB_HOST')) define('GOPRINT_DB_HOST', '%s');\n"
        "if (!defined('GOPRINT_DB_USER')) define('GOPRINT_DB_USER', '%s');\n"
        "if (!defined('GOPRINT_DB_PASS')) define('GOPRINT_DB_PASS', '%s');\n"
        "if (!defined('GOPRINT_DB_NAME')) define('GOPRINT_DB_NAME', '%s');\n"
        "if (!defined('GOPRINT_DB_PORT')) define('GOPRINT_DB_PORT', %d);\n"
        % (
            php_str(sec.get("DB_HOST", "localhost")),
            php_str(sec["DB_ID"]),
            php_str(sec["DB_PASS"]),
            php_str(sec["DB_NAME"]),
            int(sec.get("DB_PORT", "3306") or 3306),
        )
    ).encode("utf-8")


def build_admin_auth(sec):
    admin_id = sec.get("ADMIN_ID", "")
    admin_pass = sec.get("ADMIN_PASS", "")
    if not admin_id or not admin_pass:
        return None
    salt = secrets.token_hex(16)
    digest = hashlib.sha256((salt + admin_pass).encode("utf-8")).hexdigest()
    return (
        "<?php\n"
        "// 이 파일은 deploy.py 가 secrets 파일로 서버에서 새로 만든다. (git에 올리지 않음)\n"
        "if (!defined('ADMIN_ID')) define('ADMIN_ID', '%s');\n"
        "if (!defined('ADMIN_PASS_SALT')) define('ADMIN_PASS_SALT', '%s');\n"
        "if (!defined('ADMIN_PASS_HASH')) define('ADMIN_PASS_HASH', '%s');\n"
        % (php_str(admin_id), salt, digest)
    ).encode("utf-8")


def sha1_bytes(b):
    return hashlib.sha1(b).hexdigest()


def sha1_file(path):
    h = hashlib.sha1()
    with open(path, "rb") as fp:
        for chunk in iter(lambda: fp.read(1024 * 256), b""):
            h.update(chunk)
    return h.hexdigest()


def connect(sec):
    ftp = ftplib.FTP(sec["FTP_HOST"], timeout=60)
    ftp.login(sec["FTP_ID"], sec["FTP_PASS"])
    ftp.set_pasv(True)
    ftp.voidcmd("TYPE I")
    return ftp, ftp.pwd()


def ensure_dir(ftp, rel_dir, known):
    if not rel_dir or rel_dir in known:
        return
    cur = ""
    for p in rel_dir.split("/"):
        cur = p if not cur else cur + "/" + p
        if cur in known:
            continue
        try:
            ftp.mkd(cur)
        except ftplib.error_perm as e:
            if not str(e).startswith("550"):
                raise
        known.add(cur)


def remote_size(ftp, rel):
    try:
        return ftp.size(rel)
    except Exception:
        return None


def store(ftp, rel, data):
    import io
    ftp.storbinary("STOR " + rel, io.BytesIO(data), blocksize=256 * 1024)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--full", action="store_true", help="전체 파일 다시 올림")
    ap.add_argument("--prune", action="store_true", help="서버에만 남은 백업·임시 파일 삭제")
    ap.add_argument("--dry-run", action="store_true", help="올릴 파일만 표시")
    ap.add_argument("--secrets", default=DEFAULT_SECRETS)
    args = ap.parse_args()

    sec = read_secrets(args.secrets)
    state = {}
    if os.path.isfile(STATE_PATH) and not args.full:
        try:
            with open(STATE_PATH, encoding="utf-8") as fp:
                state = json.load(fp)
        except Exception:
            state = {}
    files = collect_files()
    generated = [("lib/db_config.php", build_db_config(sec))]
    admin_auth = build_admin_auth(sec)
    if admin_auth is not None:
        generated.append(("admin/auth_config.php", admin_auth))
    total = len(files) + len(generated)
    log("대상 파일 %d개 (일반 %d + 생성 %d)" % (total, len(files), len(generated)))

    if args.dry_run:
        for rel, fp, sz in files:
            h = sha1_file(fp)
            if state.get(rel) != h:
                print("UP  %-70s %8d" % (rel, sz))
        for rel, data in generated:
            print("GEN %s" % rel)
        return

    ftp, pwd = connect(sec)
    log("FTP 접속: %s (%s)" % (sec["FTP_HOST"], pwd))
    known = set()
    uploaded = 0
    skipped = 0
    failed = []
    try:
        for rel, data in generated:
            ensure_dir(ftp, posixpath.dirname(rel), known)
            store(ftp, rel, data)
            state[rel] = sha1_bytes(data)
            uploaded += 1
            log("GEN %s" % rel)
        for rel, fp, sz in files:
            h = sha1_file(fp)
            if state.get(rel) == h:
                skipped += 1
                continue
            if not args.full:
                rs = remote_size(ftp, rel)
                if rs is not None and rs == sz:
                    state[rel] = h
                    skipped += 1
                    continue
            ensure_dir(ftp, posixpath.dirname(rel), known)
            try:
                with open(fp, "rb") as fh:
                    ftp.storbinary("STOR " + rel, fh, blocksize=256 * 1024)
                state[rel] = h
                uploaded += 1
                log("UP  %-70s %7.1fKB" % (rel, sz / 1024.0))
            except Exception as e:
                failed.append((rel, repr(e)))
                log("ERR %s: %r" % (rel, e))
                try:
                    ftp.close()
                except Exception:
                    pass
                time.sleep(3)
                try:
                    ftp, _ = connect(sec)
                    known = set()
                except Exception as e2:
                    log("재접속 실패: %r" % (e2,))
                    time.sleep(8)
        if args.prune:
            removed = 0
            # 로컬에 있는 백업/임시 파일 중 서버에도 올라가 있는 것을 지운다
            for dp, dn, fn in os.walk(ROOT):
                rel_dir = os.path.relpath(dp, ROOT).replace("\\", "/")
                parts = [] if rel_dir == "." else rel_dir.split("/")
                if any(p in SKIP_DIRS for p in parts):
                    dn[:] = []
                    continue
                dn[:] = [d for d in dn if d not in SKIP_DIRS]
                for name in fn:
                    rel = name if rel_dir == "." else rel_dir + "/" + name
                    if not is_backup(rel) or name.lower().endswith(SKIP_EXT):
                        continue
                    if remote_size(ftp, rel) is None:
                        continue
                    try:
                        ftp.delete(rel)
                        removed += 1
                        log("DEL %s" % rel)
                    except Exception as e:
                        log("DEL ERR %s: %r" % (rel, e))
            log("백업·임시 파일 삭제: %d" % removed)
    finally:
        try:
            ftp.quit()
        except Exception:
            pass
        with open(STATE_PATH, "w", encoding="utf-8") as fp:
            json.dump(state, fp, ensure_ascii=False, indent=0, sort_keys=True)
    log("완료: 올림 %d, 건너뜀 %d, 실패 %d" % (uploaded, skipped, len(failed)))
    if failed:
        for rel, err in failed:
            log("FAILED %s %s" % (rel, err))
        sys.exit(1)


if __name__ == "__main__":
    main()
