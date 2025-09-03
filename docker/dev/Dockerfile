
FROM dunglas/frankenphp:latest

RUN install-php-extensions \
    pcntl \
    pdo_mysql \
    pdo_sqlite \
    redis \
    intl \
    bcmath \
    opcache \
    sockets

WORKDIR /var/www/html

COPY . .

RUN mkdir -p storage bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R ug+rw storage bootstrap/cache

RUN mkdir -p database && touch database/database.sqlite

ENV APP_ENV=local \
    APP_DEBUG=1 \
    CACHE_DRIVER=file \
    QUEUE_CONNECTION=sync \
    SESSION_DRIVER=array \
    OCTANE_SERVER=frankenphp \
    OCTANE_HTTP_HOST=0.0.0.0 \
    OCTANE_HTTP_PORT=8000

EXPOSE 8000

CMD ["php", "artisan", "octane:start", "--server=frankenphp", "--host=0.0.0.0", "--port=8000", "--watch"]
