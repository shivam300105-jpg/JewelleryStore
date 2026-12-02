# Stage 1: Build frontend assets with Node.js
FROM node:20-alpine AS assets
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY resources ./resources
COPY vite.config.js ./
COPY tailwind.config.js ./
COPY postcss.config.js ./
RUN npm run build

# Stage 2: PHP application
FROM webdevops/php-nginx:8.4-alpine

ENV WEB_DOCUMENT_ROOT=/app/public
ENV APP_ENV=production
ENV LOG_CHANNEL=stderr
ENV COMPOSER_ALLOW_SUPERUSER=1

COPY . /app
WORKDIR /app

# Built assets ko Node stage se copy karo
COPY --from=assets /app/public/build /app/public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN chmod +x scripts/00-laravel-deploy.sh

RUN mkdir -p storage/app/public storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache \
    && touch storage/logs/laravel.log \
    && php artisan storage:link \
    && php artisan view:cache \
    && chown -R application:application storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

CMD ["sh", "/app/scripts/00-laravel-deploy.sh"]