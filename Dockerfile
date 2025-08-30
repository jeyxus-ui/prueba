# Imagen base con PHP y Apache
FROM php:8.2-apache

# Instalar extensiones necesarias (pdo_mysql o pdo_pgsql según tu DB)
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Copiar el código al contenedor
COPY . /var/www/html/

# Dar permisos
RUN chown -R www-data:www-data /var/www/html

# Exponer el puerto que usa Apache
EXPOSE 80

# Inicia Apache
CMD ["apache2-foreground"]
