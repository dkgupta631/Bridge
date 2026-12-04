# Bridge – Local setup & cPanel Git deployment

Plain PHP + MySQL project (no framework). Live server runs **PHP 5.x** (code uses `mysql_*` functions) and **MariaDB 11.4**.
Do not change the PHP version on the server.

## What is NOT in Git (stays only on the server / your machine)

| Path | Why |
|---|---|
| `config.php`, `configlive.php`, `configp.php`, `configpfdf.php`, `app_api/config/database.php` | contain DB passwords; server keeps its own copy |
| `uploads/**`, `img/upload/*` | files uploaded by users (live data) |
| `*.sql`, `*.zip`, `error_log` | DB dumps, backups, logs |
| `public_html/` | old nested copy of the site |

Because these are ignored, `git pull` on the server never touches them.

---

## 1. Run locally (macOS, no Docker)

Requirements (Homebrew): `php@5.6` (shivammathur/php tap), `mariadb@11.4`, and any newer `php` for Adminer.

### Import the database (first time / refresh)

```bash
M=/opt/homebrew/opt/mariadb@11.4/bin/mariadb
$M -e "DROP DATABASE IF EXISTS bridgekhco_Rented_db; CREATE DATABASE bridgekhco_Rented_db;
CREATE USER IF NOT EXISTS 'bridge'@'localhost' IDENTIFIED BY 'bridge';
CREATE USER IF NOT EXISTS 'bridge'@'127.0.0.1' IDENTIFIED BY 'bridge';
GRANT ALL ON bridgekhco_Rented_db.* TO 'bridge'@'localhost';
GRANT ALL ON bridgekhco_Rented_db.* TO 'bridge'@'127.0.0.1';"

# FOREIGN_KEY_CHECKS=0 is required: live data has old rows that break the FK on receipt_details
( echo "SET FOREIGN_KEY_CHECKS=0;"; cat bridgekhco_Rented_db_4DEC2026.sql ) \
  | $M --max-allowed-packet=512M bridgekhco_Rented_db
```

### Start

```bash
./local-dev/start.sh
```

- App: http://localhost:8090/
- Adminer (DB tool): http://localhost:8091/ → Server `127.0.0.1:3307`, user `bridge`, password `bridge`, DB `bridgekhco_Rented_db`

**How it works without editing `config.php`:** `local-dev/prepend.php` is loaded before every page (PHP `auto_prepend_file`)
and defines the local DB/URL constants first, so the values in `config.php` are ignored locally. It does nothing on
the real server (only runs under `php -S`). Emails are not sent locally.

If you don't have a `config.php` (fresh clone), ask for a copy or create one with the same structure as the server's
(`define('DB_HOSTNAME', ...)` etc. followed by `mysql_connect(...)`).

---

## 2. Push to GitHub (first time)

1. Create a **private** empty repository on GitHub (no README / .gitignore).
2. From the project folder:

```bash
git remote add origin git@github.com:<OWNER>/<REPO>.git
git push -u origin main
```

---

## 3. Connect the cPanel server folder to the repo (one time)

Done in **cPanel → Terminal** (or SSH). Server path: `/home/bridgekhco/public_html/Bridge`.

### 3.1 Backup first
cPanel → File Manager → right-click `public_html/Bridge` → Compress (zip). Keep the zip outside `public_html`.

### 3.2 Give the server read-only access to the GitHub repo (deploy key)

```bash
ssh-keygen -t ed25519 -f ~/.ssh/github_bridge -N "" -C "cpanel-bridge"
cat >> ~/.ssh/config <<'EOF'
Host github.com
  HostName github.com
  User git
  IdentityFile ~/.ssh/github_bridge
  IdentitiesOnly yes
EOF
chmod 600 ~/.ssh/config
cat ~/.ssh/github_bridge.pub
```

GitHub → repo → **Settings → Deploy keys → Add deploy key** → paste the key, leave "Allow write access" **unchecked**.

```bash
ssh -T git@github.com     # type "yes" once; should say "successfully authenticated"
```

### 3.3 Turn the existing live folder into a Git working copy (does NOT change any file)

The Git database is stored **outside `public_html`** so it can never be downloaded from the website.

```bash
cd ~/public_html/Bridge
git init --separate-git-dir="$HOME/repos/Bridge.git"
git config core.fileMode false
git config core.autocrlf false
git remote add origin git@github.com:<OWNER>/<REPO>.git
git fetch origin
git symbolic-ref HEAD refs/heads/main
git update-ref refs/heads/main origin/main
git reset                       # only builds the index, working files untouched
git branch --set-upstream-to=origin/main main
git status
```

`git status` should say **"nothing to commit, working tree clean"**.
If it lists modified files, the live server has changes that are not in GitHub – stop and compare them
(`git diff <file>`) before pulling. Do **not** run `git checkout .` or `git reset --hard` on the server.

---

## 4. Daily workflow

Local machine:
```bash
git add -A
git commit -m "Describe the change"
git push
```

Server (cPanel Terminal):
```bash
cd ~/public_html/Bridge && git pull
```

`git pull` only updates files that changed in Git. If someone edited a file directly on the server, the pull stops
with an error instead of overwriting it – nothing is lost.

### Rules
- Don't edit code directly on the server; change it locally → push → pull on server.
- Never commit `config.php` or other config files with passwords.
- **Database changes are not deployed by Git.** Apply SQL changes on the live DB manually with phpMyAdmin
  (and take a DB export first).
