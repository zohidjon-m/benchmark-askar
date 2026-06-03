#!/bin/sh
set -eu

. /usr/local/bin/busybox-helper.sh
run_busybox ip route del default 2>/dev/null || true

if [ -d /logs ]; then
  chown node:node /logs 2>/dev/null || true
fi

run_busybox su node -s /bin/sh -c 'exec "$@"' sh "$@"
