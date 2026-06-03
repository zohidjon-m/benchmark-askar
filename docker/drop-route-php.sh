#!/bin/sh
set -eu

. /usr/local/bin/busybox-helper.sh
run_busybox ip route del default 2>/dev/null || true
exec docker-php-entrypoint "$@"
