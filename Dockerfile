FROM webdevops/php-nginx:8.4-alpine

ENV WEB_DOCUMENT_ROOT=/app/public
ENV APP_ENV=production
ENV COMPOSER_ALLOW_SUPERUSER=1

COPY . /app
WORKDIR /app

RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN chmod +x scripts/00-laravel-deploy.sh

RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache \
    && chown -R application:application storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

CMD ["sh", "-c", "/app/scripts/00-laravel-deploy.sh && /entrypoint supervisord"]