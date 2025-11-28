FROM php:8.2-fpm-alpine3.21

RUN apk add --no-cache linux-headers \
		git \
		gettext \
        freetype \
        libpng \
        freetype-dev \
        libjpeg-turbo-dev \
        libpng-dev \
        libwebp-dev \
        libavif-dev \
        freetype-dev \
        libjpeg-turbo-dev \
        libxslt-dev \
        libssh \
        autoconf \
        build-base \
    ;

RUN set -eux; \
	apk add --no-cache linux-headers --virtual .build-deps \
		$PHPIZE_DEPS \
		icu-dev \
		libpng-dev \
		libzip-dev \
		zlib-dev \
	; \
	\
	docker-php-ext-configure zip


RUN docker-php-ext-install -j$(nproc) \
		intl \
		zip \
		gd \
        exif \
        xsl \
        opcache \
    ;


RUN pecl install \
		apcu \
	; \
	pecl clear-cache; \
	docker-php-ext-enable \
		gd \
		apcu \
		opcache \
	; \
	\
	runDeps="$( \
		scanelf --needed --nobanner --format '%n#p' --recursive /usr/local/lib/php/extensions \
			| tr ',' '\n' \
			| sort -u \
			| awk 'system("[ -e /usr/local/lib/" $1 " ]") == 0 { next } { print "so:" $1 }' \
	)"; \
	apk add --no-cache --virtual .api-phpexts-rundeps $runDeps; \
	\
	apk del .build-deps

RUN docker-php-ext-configure gd --with-jpeg --with-webp --with-avif
RUN docker-php-ext-install -j$(nproc) gd

COPY --from=composer:2.4.2 /usr/bin/composer /usr/bin/composer

# https://getcomposer.org/doc/03-cli.md#composer-allow-superuser
ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /app

COPY composer.* /app/

COPY docker/containers/php/php-conf.d/ $PHP_INI_DIR/

RUN rm -r $PHP_INI_DIR/../php-fpm.d/*
COPY docker/containers/php/fpm-conf.d/ $PHP_INI_DIR/../php-fpm.d/

COPY docker/containers/php/docker-entrypoint.sh /usr/local/bin/docker-entrypoint
RUN chmod +x /usr/local/bin/docker-entrypoint

RUN apk add --no-cache supervisor

RUN mkdir -p /var/log/supervisor
COPY docker/supervisor/supervisord.conf /etc/supervisord.conf
COPY docker/supervisor/conf.d/* /etc/supervisor/conf.d/
COPY ./ /app
ENTRYPOINT ["docker-entrypoint"]
CMD ["/usr/bin/supervisord", "-n"]
