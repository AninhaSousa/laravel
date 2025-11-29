FROM php:8.2-fpm

WORKDIR /app

# Instalar dependências
RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    libzip-dev \
    && docker-php-ext-install pdo pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copiar arquivos
COPY ./laravel /app

# Instalar dependências do Laravel
RUN composer install --no-interaction --optimize-autoloader || true

# Permissões
RUN chown -R www-data:www-data /app

EXPOSE 9000
CMD ["php-fpm"]
