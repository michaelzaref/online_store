FROM webdevops/php-nginx:8.3

ENV WEB_DOCUMENT_ROOT=/app/public
ENV WEB_DOCUMENT_INDEX=index.php
ENV PHP_DISPLAY_ERRORS=0
ENV PHP_MEMORY_LIMIT=512M

WORKDIR /app

COPY --chown=application:application . /app

RUN mkdir -p storage/framework/{cache/data,sessions,views} storage/logs bootstrap/cache storage/app/public \
    && rm -f public/storage \
    && ln -s /app/storage/app/public public/storage \
    && chown -R application:application storage bootstrap/cache public/storage \
    && chmod -R ug+rwx storage bootstrap/cache \
    && composer install --no-dev --optimize-autoloader --no-interaction
