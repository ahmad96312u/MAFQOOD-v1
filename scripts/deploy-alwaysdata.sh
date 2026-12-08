#!/usr/bin/env bash
set -Eeuo pipefail
umask 077

deploy_id="${1:?Deployment ID required}"
[[ "$deploy_id" =~ ^[0-9]+-[0-9]+$ ]] || exit 1
live=/home/ahmad101/luqya
[[ "$(realpath "$live")" == /home/ahmad101/luqya ]] || exit 1
test -f "$live/.env"
command -v rsync >/dev/null
command -v flock >/dev/null
exec 9>/home/ahmad101/.luqya-deploy.lock
flock -n 9 || { echo 'Another deployment is running.'; exit 1; }

stage="/home/ahmad101/luqya-deploy-$deploy_id"
backup="/home/ahmad101/luqya-backups/deploy-$deploy_id"
archive="/home/ahmad101/luqya-upload-$deploy_id.tar.gz"
test -f "$archive"
test ! -e "$stage"
mkdir -p "$stage" "$backup"
chmod 700 /home/ahmad101/luqya-backups "$backup" "$stage"
tar -xzf "$archive" -C "$stage"
test -f "$stage/artisan"
test -f "$stage/vendor/autoload.php"
test -f "$stage/public/build/manifest.json"

# These are server-owned data, not deployable application files.
excludes=(--exclude='/.env*' --exclude='/storage/' --exclude='/public/storage' \
    --exclude='/database/*.sqlite*' --exclude='/lang/*.json' \
    --exclude='/bootstrap/cache/' --exclude='/.git/' --exclude='/node_modules/' \
    --exclude='*.tar.gz')
rsync -a "${excludes[@]}" "$live/" "$backup/"

started=0
finish() {
    result=$?
    trap - EXIT
    if (( result != 0 && started == 1 )); then
        echo 'Deployment failed; restoring the previous application files.'
        rsync -a --delete "${excludes[@]}" "$backup/" "$live/" || true
        rm -f "$live/bootstrap/cache/packages.php" "$live/bootstrap/cache/services.php"
        (cd "$live" && php artisan config:clear && php artisan view:clear && php artisan up) || true
    fi
    exit "$result"
}
trap finish EXIT

cd "$live"
started=1
php artisan down --retry=60
rsync -a --delete "${excludes[@]}" "$stage/" "$live/"
mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
rm -f bootstrap/cache/packages.php bootstrap/cache/services.php
php artisan package:discover
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan view:cache
test -L public/storage || php artisan storage:link
php artisan up
curl --fail --location --max-redirs 5 --silent --show-error --max-time 30 https://ahmad101.alwaysdata.net/ar > /dev/null
echo "Deployed $deploy_id. Previous code: $backup"

# Schema migrations and seeders are deliberately not run by automatic deployments.
# Keep the stage/archive and backup for diagnosis; clean older copies after review.
