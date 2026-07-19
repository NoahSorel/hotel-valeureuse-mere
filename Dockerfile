FROM php:8.2-apache

# 1. Activer le module de réécriture d'URL d'Apache (indispensable pour les routes CI4)
RUN a2enmod rewrite

# 2. Changer le dossier racine d'Apache pour pointer vers le dossier /public de CodeIgniter
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 3. Copier tous les fichiers du projet dans le conteneur
COPY . /var/www/html/

# 4. Donner les bonnes permissions aux dossiers de cache et de logs de CI4
RUN chown -R www-data:www-data /var/www/html/writable