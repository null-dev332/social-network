FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends libjpeg-turbo-progs optipng gifsicle imagemagick libheif-plugin-libde265 \
    && docker-php-ext-install pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

COPY uploads.ini /usr/local/etc/php/conf.d/uploads.ini
WORKDIR /app
