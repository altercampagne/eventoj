FROM dunglas/frankenphp:1-php8.5

RUN install-php-extensions apcu intl opcache pdo pdo_pgsql xsl zip

COPY custom-config.ini /usr/local/etc/php/conf.d/custom-config.ini

# Allow binding ports 80/443 when the container runs as a non-root user.
RUN setcap CAP_NET_BIND_SERVICE=+ep /usr/local/bin/frankenphp

WORKDIR /var/www

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
