FROM php:8.3-fpm-alpine

# Variables d'environnement
ARG APP_ENV=prod

# Installation des dépendances système (autoconf requis pour compiler les extensions PECL)
RUN apk add --no-cache \
    bash \
    git \
    curl \
    zip \
    unzip \
    icu-dev \
    libzip-dev \
    oniguruma-dev \
    openssl \
    openssl-dev \
    libxml2-dev \
    linux-headers \
    autoconf \
    g++ \
    make

# Installation des extensions PHP
RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    mbstring \
    zip \
    intl \
    xml \
    opcache

# Installation de l'extension APCu (cache utilisateur)
RUN pecl install apcu && docker-php-ext-enable apcu

# Copie de la configuration PHP optimisée
COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini
COPY docker/php/php-fpm.conf /usr/local/etc/php-fpm.d/www.conf

# Installation de Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Répertoire de travail
WORKDIR /var/www/html

# Copie des fichiers de dépendances en premier (optimisation cache Docker)
COPY composer.json composer.lock* ./

# Installation des dépendances Composer (sans scripts pour le moment)
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist 2>/dev/null || true

# Copie du reste des sources
COPY . .

# Génération de l'autoloader optimisé
RUN composer dump-autoload --optimize --no-dev 2>/dev/null || true

# Permissions sur le répertoire var/
RUN chown -R www-data:www-data /var/www/html/var 2>/dev/null || true

EXPOSE 9000

CMD ["php-fpm"]
