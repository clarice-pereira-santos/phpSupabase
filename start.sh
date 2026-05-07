#!/bin/bash
set -e

WORKSPACE="/home/runner/workspace"
CONFIG="$WORKSPACE/config"

echo "Iniciando PHP-FPM..."
php-fpm --fpm-config "$CONFIG/php-fpm.conf" &
FPM_PID=$!

sleep 1
echo "PHP-FPM iniciado (PID: $FPM_PID)"

echo "Iniciando Apache..."
httpd -f "$CONFIG/httpd.conf" -DFOREGROUND &
HTTPD_PID=$!

echo "Apache iniciado (PID: $HTTPD_PID)"
echo "Servidor disponível na porta 5000"

trap "kill $FPM_PID $HTTPD_PID 2>/dev/null; exit 0" SIGTERM SIGINT

wait $HTTPD_PID
