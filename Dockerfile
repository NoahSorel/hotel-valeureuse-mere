FROM php:8.2-apache

# 1. Installer les outils nécessaires et l'extension zip (requise par Composer)
RUN apt-get update && apt-get install -y \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    libxml2-dev \
    libcurl4-openssl-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-configure intl \
    && docker-php-ext-install zip intl mbstring xml curl mysqli pdo_mysql

# 2. Installer Composer globalement dans le conteneur
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 3. Activer le module rewrite d'Apache
RUN a2enmod rewrite

# 4. Configurer le DocumentRoot sur /public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 5. Copier les fichiers du projet
COPY . /var/www/html/

# 6. Exécuter Composer pour installer le dossier 'vendor' directement sur Render
# 6. Exécuter Composer en ignorant les restrictions de plateforme
RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs

# 7. Donner les bonnes permissions au dossier de cache
RUN chown -R www-data:www-data /var/www/html/writable