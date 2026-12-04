#!/bin/bash
# LOCAL DEVELOPMENT ONLY - runs the project with the same PHP version as the server (5.6).
#   App:     http://localhost:8090/
#   Adminer: http://localhost:8091/   (Server: 127.0.0.1:3307  User: bridge  Pass: bridge)
cd "$(dirname "$0")/.." || exit 1
ROOT="$PWD"
PHP56=/opt/homebrew/opt/php@5.6/bin/php
PHP_ADMINER=$(command -v php)

if [ ! -f "$ROOT/local-dev/adminer/index.php" ]; then
  mkdir -p "$ROOT/local-dev/adminer"
  curl -fsSL https://www.adminer.org/latest-mysql-en.php -o "$ROOT/local-dev/adminer/index.php" || echo "Adminer download failed"
fi

"$PHP_ADMINER" -S localhost:8091 -t "$ROOT/local-dev/adminer" >/dev/null 2>&1 &
ADMINER_PID=$!
trap 'kill $ADMINER_PID 2>/dev/null' EXIT

echo "App:     http://localhost:8090/"
echo "Adminer: http://localhost:8091/  (127.0.0.1:3307 / bridge / bridge / bridgekhco_Rented_db)"
echo "Press Ctrl+C to stop."

"$PHP56" -S localhost:8090 -t "$ROOT" \
  -d auto_prepend_file="$ROOT/local-dev/prepend.php" \
  -d short_open_tag=On \
  -d date.timezone=Asia/Phnom_Penh \
  -d memory_limit=256M \
  -d upload_max_filesize=64M \
  -d post_max_size=64M \
  -d max_execution_time=300 \
  -d display_errors=Off \
  -d log_errors=On \
  -d sendmail_path=/usr/bin/true
