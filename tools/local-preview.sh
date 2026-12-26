#!/usr/bin/env bash
# Build a throwaway local WordPress to look at the Phoenix Electric theme.
# Nothing here touches the live site. Needs: php (8.x, with sqlite3), git, curl, unzip.
#
#   tools/local-preview.sh            build (first run) and serve at http://localhost:8872
#   PREVIEW_DIR=/some/dir tools/local-preview.sh
#
# Admin login for the throwaway site: preview / preview-local-only
set -euo pipefail

REPO="$(cd "$(dirname "$0")/.." && pwd)"
DIR="${PREVIEW_DIR:-$REPO/.preview}"
PORT="${PREVIEW_PORT:-8872}"
WP_TAG="${WP_TAG:-7.2}"
URL="http://localhost:$PORT"

mkdir -p "$DIR"
if [ ! -f "$DIR/wp/wp-load.php" ]; then
	echo "Fetching WordPress $WP_TAG..."
	git clone -q --depth 1 --branch "$WP_TAG" https://github.com/WordPress/WordPress.git "$DIR/wp"
fi
if [ ! -f "$DIR/wp-cli.phar" ]; then
	curl -sSL -o "$DIR/wp-cli.phar" https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
fi
WP="$DIR/wp"
PLUG="$WP/wp-content/plugins/sqlite-database-integration"
if [ ! -d "$PLUG" ]; then
	echo "Fetching the SQLite database plugin (so no MySQL is needed)..."
	curl -sSL -o "$DIR/sqlite.zip" https://codeload.github.com/WordPress/sqlite-database-integration/zip/refs/heads/main
	unzip -q -o "$DIR/sqlite.zip" -d "$DIR"
	mv "$DIR/sqlite-database-integration-main" "$PLUG"
	sed -e "s#{SQLITE_IMPLEMENTATION_FOLDER_PATH}#$PLUG#" -e "s#{SQLITE_PLUGIN}#sqlite-database-integration/load.php#" "$PLUG/db.copy" > "$WP/wp-content/db.php"
fi
mkdir -p "$WP/wp-content/database"
ln -sfn "$REPO/themes/phoenix-electric" "$WP/wp-content/themes/phoenix-electric"
ln -sfn "$REPO/plugins/phoenix-electric-estimate-form" "$WP/wp-content/plugins/phoenix-electric-estimate-form"

if [ ! -f "$WP/wp-config.php" ]; then
	cat > "$WP/wp-config.php" <<PHP
<?php
define( 'DB_NAME', 'wp' ); define( 'DB_USER', '' ); define( 'DB_PASSWORD', '' ); define( 'DB_HOST', '' );
define( 'DB_CHARSET', 'utf8' ); define( 'DB_COLLATE', '' );
define( 'DB_DIR', __DIR__ . '/wp-content/database/' ); define( 'DB_FILE', 'preview.sqlite' );
foreach ( array( 'AUTH_KEY', 'SECURE_AUTH_KEY', 'LOGGED_IN_KEY', 'NONCE_KEY', 'AUTH_SALT', 'SECURE_AUTH_SALT', 'LOGGED_IN_SALT', 'NONCE_SALT' ) as \$k ) { define( \$k, 'local-preview-only-' . \$k ); }
\$table_prefix = 'wp_';
define( 'WP_DEBUG', true ); define( 'WP_DEBUG_LOG', true ); define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_HTTP_BLOCK_EXTERNAL', true ); define( 'AUTOMATIC_UPDATER_DISABLED', true ); define( 'DISABLE_WP_CRON', true );
define( 'WP_HOME', '$URL' ); define( 'WP_SITEURL', '$URL' );
if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', __DIR__ . '/' ); }
require_once ABSPATH . 'wp-settings.php';
PHP
fi

cli() { php "$DIR/wp-cli.phar" --path="$WP" --allow-root "$@"; }
if ! cli core is-installed >/dev/null 2>&1; then
	cli core install --url="$URL" --title="Phoenix Electric" --admin_user=preview --admin_password=preview-local-only --admin_email=preview@example.test --skip-email
	cli plugin activate phoenix-electric-estimate-form
fi
cli eval-file "$REPO/tools/preview-seed.php"

echo
echo "Preview: $URL   (Ctrl+C to stop)"
echo "Admin:   $URL/wp-admin/   preview / preview-local-only"
cd "$WP" && exec php -S "localhost:$PORT" -t .
