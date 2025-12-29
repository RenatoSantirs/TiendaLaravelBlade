FROM php:8.2-apache

# Instala dependencias
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    curl \
    libzip-dev \
    zip \
    libicu-dev \
    && docker-php-ext-install pdo pdo_mysql intl \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Habilita mod_rewrite
RUN a2enmod rewrite

# Instala Node.js
RUN curl -fsSL https://deb.nodesource.com/setup_18.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

# ❗ Copia TODO el proyecto (incluyendo index.html)
COPY . .

# Instala dependencias y build
RUN npm install && npm run build

# Permisos
RUN chown -R www-data:www-data /var/www/html

# Configuración personalizada de Apache
COPY ./docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf
