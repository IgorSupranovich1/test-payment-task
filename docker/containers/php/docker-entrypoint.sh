#!/bin/sh
set -e

if [ -z ${APP_ENV+x} ]; then
    echo 'APP_ENV is missing!'
    exit 1
fi
echo "app env is $APP_ENV"

FPM_CONFIG_DIR="$PHP_INI_DIR/../php-fpm.d"
PHP_INI_RECOMMENDED="$PHP_INI_DIR/php.ini.prod"
FPM_POOL_RECOMMENDED="$FPM_CONFIG_DIR/www.conf.prod"

if [ "$APP_ENV" = 'dev' ]; then
	PHP_INI_RECOMMENDED="$PHP_INI_DIR/php.ini.dev"
  FPM_POOL_RECOMMENDED="$FPM_CONFIG_DIR/www.conf.dev"
fi

echo "ln -sf \"$PHP_INI_RECOMMENDED\" \"$PHP_INI_DIR/php.ini\""
ln -sf "$PHP_INI_RECOMMENDED" "$PHP_INI_DIR/php.ini"
echo "ln -sf \"$FPM_POOL_RECOMMENDED\" \"$FPM_CONFIG_DIR/www.conf\""
ln -sf "$FPM_POOL_RECOMMENDED" "$FPM_CONFIG_DIR/www.conf"

XDEBUG_INI_PATH=$PHP_INI_DIR/conf.d/docker-php-ext-xdebug.ini
if [ ! -f "$XDEBUG_INI_PATH" ]; then
    echo 'xdebug config not found'
else
  if [ "$APP_DEBUG" != '1' ]; then
    rm "$XDEBUG_INI_PATH"
    echo 'xdebug disabled'
  else
    echo 'xdebug enabled'
  fi
fi

echo "Dumping env"
#composer install
#composer dump-env "$APP_ENV"
echo "dumping env completed"

echo "assets build completed"
#
#echo "Waiting for db to be ready..."
#until bin/console doctrine:query:sql "SELECT 1" > /dev/null 2>&1; do
#	sleep 1
#done
#echo "db check completed"

ping -c1 -q host.docker.internal 2>&1 | grep "bad address" >/dev/null && echo "$(netstat -nr | grep '^0\.0\.0\.0' | awk '{print $2}') host.docker.internal" >> /etc/hosts && echo "Hosts File Entry Added for Linux!!!!!" || :

exec docker-php-entrypoint "$@"
