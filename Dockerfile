FROM webdevops/php-nginx:8.3-alpine

ENV WEB_DOCUMENT_ROOT=/app/public
ENV APP_ENV=production
ENV COMPOSER_ALLOW_SUPERUSER=1

COPY . /app
WORKDIR /app

RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN chmod +x scripts/00-laravel-deploy.sh

CMD ["sh", "-c", "/app/scripts/00-laravel-deploy.sh && /entrypoint supervisord"]